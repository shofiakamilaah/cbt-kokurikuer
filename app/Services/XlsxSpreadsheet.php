<?php

namespace App\Services;

use DOMDocument;
use DOMElement;
use DOMXPath;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use ZipArchive;

class XlsxSpreadsheet
{
    private const MAIN_NAMESPACE = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';

    private const RELATIONSHIP_NAMESPACE = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';

    private const WORKSHEET_TABLE_RELATIONSHIP = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships/table';

    /**
     * @param  list<string>  $headers
     * @param  iterable<array<int, scalar|null>>  $rows
     */
    public function download(array $headers, iterable $rows, string $tableName, string $filename): StreamedResponse
    {
        $path = $this->createTemporaryFile($headers, $rows, $tableName);

        return response()->streamDownload(function () use ($path): void {
            $handle = fopen($path, 'rb');
            try {
                if ($handle === false) {
                    throw new RuntimeException('Berkas Excel tidak dapat dibuka untuk diunduh.');
                }

                if (fpassthru($handle) === false) {
                    throw new RuntimeException('Berkas Excel tidak dapat dikirim.');
                }
            } finally {
                if (is_resource($handle) && ! fclose($handle)) {
                    throw new RuntimeException('Berkas Excel tidak dapat ditutup setelah diunduh.');
                }
                if (file_exists($path) && ! unlink($path)) {
                    throw new RuntimeException('Berkas sementara Excel tidak dapat dihapus.');
                }
            }
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * @param  list<string>  $headers
     * @param  iterable<array<int, scalar|null>>  $rows
     */
    public function write(array $headers, iterable $rows, string $tableName): string
    {
        $path = $this->createTemporaryFile($headers, $rows, $tableName);

        try {
            $contents = file_get_contents($path);
            if ($contents === false) {
                throw new RuntimeException('Berkas Excel tidak dapat dibaca.');
            }

            return $contents;
        } finally {
            if (! unlink($path)) {
                throw new RuntimeException('Berkas sementara Excel tidak dapat dihapus.');
            }
        }
    }

    /**
     * @return list<list<string>>
     */
    public function readFirstWorksheet(string $path): array
    {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('Ekstensi ZIP PHP diperlukan untuk membaca berkas Excel.');
        }

        $archive = new ZipArchive;
        if ($archive->open($path) !== true) {
            $this->invalidExcel();
        }

        try {
            $this->validateArchiveSize($archive);
            $workbook = $this->parseXml($this->readEntry($archive, 'xl/workbook.xml'));
            $workbookRelationships = $this->parseXml($this->readEntry($archive, 'xl/_rels/workbook.xml.rels'));
            $workbookXPath = new DOMXPath($workbook);
            $sheet = $workbookXPath->query('//*[local-name()="sheets"]/*[local-name()="sheet"]')?->item(0);

            if (! $sheet instanceof DOMElement) {
                $this->invalidExcel();
            }

            $relationshipId = $sheet->getAttributeNS(self::RELATIONSHIP_NAMESPACE, 'id');
            $relationshipsXPath = new DOMXPath($workbookRelationships);
            $worksheetPath = null;

            foreach ($relationshipsXPath->query('//*[local-name()="Relationship"]') ?: [] as $relationship) {
                if ($relationship instanceof DOMElement && $relationship->getAttribute('Id') === $relationshipId) {
                    $target = ltrim($relationship->getAttribute('Target'), '/');
                    $worksheetPath = str_starts_with($target, 'xl/') ? $target : 'xl/'.$target;
                    break;
                }
            }

            if (! is_string($worksheetPath)
                || ! str_starts_with($worksheetPath, 'xl/worksheets/')
                || str_contains($worksheetPath, '..')) {
                $this->invalidExcel();
            }

            $sharedStrings = $this->readSharedStrings($archive);
            $worksheet = $this->parseXml($this->readEntry($archive, $worksheetPath));
            $worksheetXPath = new DOMXPath($worksheet);
            $rowNodes = $worksheetXPath->query('//*[local-name()="sheetData"]/*[local-name()="row"]');

            if ($rowNodes === false) {
                $this->invalidExcel();
            }

            if ($rowNodes->length > 2001) {
                throw ValidationException::withMessages([
                    'file' => 'Berkas Excel maksimal berisi 2000 baris data.',
                ]);
            }

            $rows = [];
            foreach ($rowNodes as $rowNode) {
                if (! $rowNode instanceof DOMElement) {
                    continue;
                }

                $cells = [];
                foreach ($worksheetXPath->query('./*[local-name()="c"]', $rowNode) ?: [] as $cell) {
                    if (! $cell instanceof DOMElement) {
                        continue;
                    }

                    $reference = $cell->getAttribute('r');
                    if (preg_match('/^([A-Z]+)\d+$/i', $reference, $matches) !== 1) {
                        $this->invalidExcel();
                    }

                    $column = $this->columnIndex(strtoupper($matches[1]));
                    if ($column > 20) {
                        throw ValidationException::withMessages([
                            'file' => 'Berkas Excel tidak boleh memiliki lebih dari 20 kolom.',
                        ]);
                    }

                    $cells[$column - 1] = $this->readCellValue($worksheetXPath, $cell, $sharedStrings);
                }

                if ($cells === []) {
                    continue;
                }

                ksort($cells);
                $row = array_fill(0, max(array_keys($cells)) + 1, '');
                foreach ($cells as $column => $value) {
                    $row[$column] = $value;
                }

                if (collect($row)->contains(fn (string $value): bool => trim($value) !== '')) {
                    $rows[] = $row;
                }
            }

            return $rows;
        } finally {
            $archive->close();
        }
    }

    /**
     * @param  list<string>  $headers
     * @param  iterable<array<int, scalar|null>>  $rows
     */
    private function createTemporaryFile(array $headers, iterable $rows, string $tableName): string
    {
        $this->validateHeaders($headers, $tableName);

        $worksheetPath = tempnam(sys_get_temp_dir(), 'xlsx-sheet-');
        $outputPath = tempnam(sys_get_temp_dir(), 'xlsx-file-');

        if ($worksheetPath === false || $outputPath === false) {
            if (is_string($worksheetPath) && file_exists($worksheetPath)) {
                unlink($worksheetPath);
            }
            if (is_string($outputPath) && file_exists($outputPath)) {
                unlink($outputPath);
            }

            throw new RuntimeException('Berkas sementara Excel tidak dapat dibuat.');
        }

        try {
            $rowCount = $this->writeWorksheet($worksheetPath, $headers, $rows);
            $this->writeArchive($outputPath, $worksheetPath, $headers, $tableName, $rowCount);

            return $outputPath;
        } catch (\Throwable $exception) {
            if (file_exists($outputPath)) {
                unlink($outputPath);
            }

            throw $exception;
        } finally {
            if (file_exists($worksheetPath) && ! unlink($worksheetPath)) {
                throw new RuntimeException('Berkas sementara lembar Excel tidak dapat dihapus.');
            }
        }
    }

    /**
     * @param  list<string>  $headers
     */
    private function validateHeaders(array $headers, string $tableName): void
    {
        if ($headers === [] || preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/D', $tableName) !== 1) {
            throw new RuntimeException('Kolom atau nama tabel Excel tidak valid.');
        }

        if (count($headers) > 20) {
            throw new RuntimeException('Berkas Excel tidak boleh memiliki lebih dari 20 kolom.');
        }

        $normalizedHeaders = array_map(fn (string $header): string => mb_strtolower(trim($header)), $headers);
        if (in_array('', $normalizedHeaders, true) || count(array_unique($normalizedHeaders)) !== count($headers)) {
            throw new RuntimeException('Nama kolom Excel harus terisi dan tidak boleh berulang.');
        }
    }

    /**
     * @param  list<string>  $headers
     * @param  iterable<array<int, scalar|null>>  $rows
     */
    private function writeWorksheet(string $path, array $headers, iterable $rows): int
    {
        $handle = fopen($path, 'wb');
        if ($handle === false) {
            throw new RuntimeException('Lembar Excel tidak dapat dibuat.');
        }

        try {
            $this->writeAll($handle, '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                .'<worksheet xmlns="'.self::MAIN_NAMESPACE.'" xmlns:r="'.self::RELATIONSHIP_NAMESPACE.'">'
                .'<sheetViews><sheetView workbookViewId="0"/></sheetViews>'
                .'<sheetFormatPr defaultRowHeight="15"/><sheetData>');

            $this->writeAll($handle, $this->worksheetRow(1, $headers));
            $rowNumber = 1;

            foreach ($rows as $row) {
                if (! is_array($row) || count($row) !== count($headers)) {
                    throw new RuntimeException('Jumlah nilai pada baris Excel tidak sesuai dengan kolomnya.');
                }

                $rowNumber++;
                $values = array_map(
                    fn (mixed $value): string => $value === null ? '' : (is_scalar($value) ? (string) $value : ''),
                    array_values($row),
                );
                $this->writeAll($handle, $this->worksheetRow($rowNumber, $values));
            }

            if ($rowNumber === 1) {
                $rowNumber = 2;
                $this->writeAll($handle, $this->worksheetRow($rowNumber, array_fill(0, count($headers), '')));
            }

            $this->writeAll(
                $handle,
                '</sheetData><tableParts count="1"><tablePart r:id="rId1"/></tableParts></worksheet>',
            );

            return $rowNumber;
        } finally {
            if (! fclose($handle)) {
                throw new RuntimeException('Lembar Excel tidak dapat ditutup dengan benar.');
            }
        }
    }

    /**
     * @param  list<string>  $values
     */
    private function worksheetRow(int $rowNumber, array $values): string
    {
        $xml = '<row r="'.$rowNumber.'">';
        foreach ($values as $index => $value) {
            $coordinate = $this->columnName($index + 1).$rowNumber;
            $xml .= '<c r="'.$coordinate.'" t="inlineStr"><is><t xml:space="preserve">'
                .$this->escapeXml($value).'</t></is></c>';
        }

        return $xml.'</row>';
    }

    private function writeAll(mixed $handle, string $contents): void
    {
        $offset = 0;
        $length = strlen($contents);

        while ($offset < $length) {
            $written = fwrite($handle, substr($contents, $offset));
            if ($written === false || $written === 0) {
                throw new RuntimeException('Data Excel tidak dapat ditulis.');
            }
            $offset += $written;
        }
    }

    /**
     * @param  list<string>  $headers
     */
    private function writeArchive(
        string $outputPath,
        string $worksheetPath,
        array $headers,
        string $tableName,
        int $lastRow,
    ): void {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('Ekstensi ZIP PHP diperlukan untuk membuat berkas Excel.');
        }

        $lastColumn = $this->columnName(count($headers));
        $range = 'A1:'.$lastColumn.$lastRow;
        $archive = new ZipArchive;
        if ($archive->open($outputPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Berkas Excel tidak dapat dikemas.');
        }
        $isOpen = true;

        try {
            $parts = [
                '[Content_Types].xml' => $this->contentTypesXml(),
                '_rels/.rels' => $this->rootRelationshipsXml(),
                'xl/workbook.xml' => $this->workbookXml(),
                'xl/_rels/workbook.xml.rels' => $this->workbookRelationshipsXml(),
                'xl/styles.xml' => $this->stylesXml(),
                'xl/worksheets/_rels/sheet1.xml.rels' => $this->worksheetRelationshipsXml(),
                'xl/tables/table1.xml' => $this->tableXml($headers, $tableName, $range),
            ];

            foreach ($parts as $name => $contents) {
                if (! $archive->addFromString($name, $contents)) {
                    throw new RuntimeException("Bagian {$name} tidak dapat ditulis ke berkas Excel.");
                }
            }
            if (! $archive->addFile($worksheetPath, 'xl/worksheets/sheet1.xml')) {
                throw new RuntimeException('Data lembar tidak dapat ditulis ke berkas Excel.');
            }
            if (! $archive->close()) {
                throw new RuntimeException('Berkas Excel tidak dapat diselesaikan.');
            }
            $isOpen = false;
        } finally {
            if ($isOpen) {
                $archive->close();
            }
        }
    }

    /**
     * @param  list<string>  $headers
     */
    private function tableXml(array $headers, string $tableName, string $range): string
    {
        $columns = '';
        foreach ($headers as $index => $header) {
            $columns .= '<tableColumn id="'.($index + 1).'" name="'.$this->escapeXml($header).'"/>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<table xmlns="'.self::MAIN_NAMESPACE.'" id="1" name="'.$tableName.'" displayName="'.$tableName
            .'" ref="'.$range.'" totalsRowShown="0"><autoFilter ref="'.$range.'"/>'
            .'<tableColumns count="'.count($headers).'">'.$columns.'</tableColumns>'
            .'<tableStyleInfo name="TableStyleMedium2" showFirstColumn="0" showLastColumn="0" '
            .'showRowStripes="1" showColumnStripes="0"/></table>';
    }

    private function contentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            .'<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            .'<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            .'<Override PartName="/xl/tables/table1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.table+xml"/>'
            .'</Types>';
    }

    private function rootRelationshipsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            .'</Relationships>';
    }

    private function workbookXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<workbook xmlns="'.self::MAIN_NAMESPACE.'" xmlns:r="'.self::RELATIONSHIP_NAMESPACE.'">'
            .'<sheets><sheet name="Data" sheetId="1" r:id="rId1"/></sheets></workbook>';
    }

    private function workbookRelationshipsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            .'<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            .'</Relationships>';
    }

    private function worksheetRelationshipsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="'.self::WORKSHEET_TABLE_RELATIONSHIP.'" Target="../tables/table1.xml"/>'
            .'</Relationships>';
    }

    private function stylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<styleSheet xmlns="'.self::MAIN_NAMESPACE.'">'
            .'<fonts count="1"><font><sz val="11"/><name val="Calibri"/></font></fonts>'
            .'<fills count="2"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill></fills>'
            .'<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            .'<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            .'<cellXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/></cellXfs>'
            .'<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            .'</styleSheet>';
    }

    private function validateArchiveSize(ZipArchive $archive): void
    {
        if ($archive->numFiles > 512) {
            $this->invalidExcel();
        }

        $totalSize = 0;
        for ($index = 0; $index < $archive->numFiles; $index++) {
            $stat = $archive->statIndex($index);
            if ($stat === false) {
                $this->invalidExcel();
            }

            $totalSize += $stat['size'];
            if ($totalSize > 20 * 1024 * 1024) {
                throw ValidationException::withMessages([
                    'file' => 'Berkas Excel terlalu besar untuk diproses.',
                ]);
            }
        }
    }

    private function readEntry(ZipArchive $archive, string $name): string
    {
        $contents = $archive->getFromName($name);
        if ($contents === false) {
            $this->invalidExcel();
        }

        return $contents;
    }

    /**
     * @return list<string>
     */
    private function readSharedStrings(ZipArchive $archive): array
    {
        if ($archive->locateName('xl/sharedStrings.xml') === false) {
            return [];
        }

        $document = $this->parseXml($this->readEntry($archive, 'xl/sharedStrings.xml'));
        $xpath = new DOMXPath($document);
        $items = $xpath->query('//*[local-name()="sst"]/*[local-name()="si"]');
        if ($items === false) {
            $this->invalidExcel();
        }

        $strings = [];
        foreach ($items as $item) {
            $textNodes = $xpath->query('./*[local-name()="t"] | ./*[local-name()="r"]/*[local-name()="t"]', $item);
            $value = '';
            foreach ($textNodes ?: [] as $textNode) {
                $value .= $textNode->textContent;
            }
            $strings[] = $value;
        }

        return $strings;
    }

    /**
     * @param  list<string>  $sharedStrings
     */
    private function readCellValue(DOMXPath $xpath, DOMElement $cell, array $sharedStrings): string
    {
        $type = $cell->getAttribute('t');
        if ($type === 'inlineStr') {
            $textNodes = $xpath->query('.//*[local-name()="is"]//*[local-name()="t"]', $cell);
            $value = '';
            foreach ($textNodes ?: [] as $textNode) {
                $value .= $textNode->textContent;
            }

            return $value;
        }

        $valueNode = $xpath->query('./*[local-name()="v"]', $cell)?->item(0);
        $value = $valueNode?->textContent ?? '';

        if ($type === 's') {
            if (! ctype_digit($value) || ! array_key_exists((int) $value, $sharedStrings)) {
                $this->invalidExcel();
            }

            return $sharedStrings[(int) $value];
        }

        if ($type === 'b') {
            return $value === '1' ? 'TRUE' : 'FALSE';
        }

        return $value;
    }

    private function parseXml(string $contents): DOMDocument
    {
        if (stripos($contents, '<!DOCTYPE') !== false || stripos($contents, '<!ENTITY') !== false) {
            $this->invalidExcel();
        }

        $document = new DOMDocument;
        $previousErrorMode = libxml_use_internal_errors(true);
        try {
            $loaded = $document->loadXML($contents, LIBXML_NONET | LIBXML_COMPACT);
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previousErrorMode);
        }

        if (! $loaded) {
            $this->invalidExcel();
        }

        return $document;
    }

    private function invalidExcel(): never
    {
        throw ValidationException::withMessages([
            'file' => 'Berkas Excel tidak valid atau tidak dapat dibaca.',
        ]);
    }

    private function escapeXml(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_XML1 | ENT_SUBSTITUTE, 'UTF-8');
    }

    private function columnName(int $index): string
    {
        $name = '';
        while ($index > 0) {
            $index--;
            $name = chr(($index % 26) + 65).$name;
            $index = intdiv($index, 26);
        }

        return $name;
    }

    private function columnIndex(string $name): int
    {
        $index = 0;
        foreach (str_split($name) as $letter) {
            $index = ($index * 26) + ord($letter) - 64;
        }

        return $index;
    }
}
