<?php

namespace App\Services;

use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\Semester;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AssignmentImportService
{
    public function __construct(private XlsxSpreadsheet $spreadsheet) {}

    public function parseStoredFile(
        string $path,
        int $classroomId,
        int $semesterId,
        string $assignmentType,
    ): array {
        $absolutePath = Storage::disk('local')->path($path);
        $contents = file_get_contents($absolutePath);

        if ($contents === false) {
            return [[
                'nis' => '',
                'nama' => '',
                'rombel' => '',
                'rayon' => '',
                'tugas' => '',
                'status' => 'error',
                'message' => 'Berkas tidak dapat dibaca',
            ]];
        }

        if (str_starts_with($contents, "PK\x03\x04")) {
            $rows = $this->parseWorksheetRows($this->spreadsheet->readFirstWorksheet($absolutePath));

            return $this->validateRows($rows, $classroomId, $semesterId, $assignmentType);
        }

        if (str_starts_with($contents, "\xFF\xFE")) {
            $contents = mb_convert_encoding(substr($contents, 2), 'UTF-8', 'UTF-16LE');
        } elseif (str_starts_with($contents, "\xFE\xFF")) {
            $contents = mb_convert_encoding(substr($contents, 2), 'UTF-8', 'UTF-16BE');
        }

        $contents = str_replace("\xEF\xBB\xBF", '', $contents);
        $lines = preg_split('/\r\n|\r|\n/', $contents) ?: [];

        while ($lines !== [] && trim($lines[0]) === '') {
            array_shift($lines);
        }

        if ($lines === []) {
            return [];
        }

        $delimiter = $this->detectDelimiter($lines);
        if (preg_match('/^sep=(.)$/i', trim($lines[0]), $separatorMatch) === 1) {
            $delimiter = $separatorMatch[1];
            array_shift($lines);
        }

        if ($lines === []) {
            return [];
        }

        $headerLine = $lines[0];
        $rawHeaders = $this->parseCells(trim($headerLine), $delimiter);
        $header = array_map(fn (string $cell): string => mb_strtolower(trim($cell)), $rawHeaders);

        // Cek apakah baris pertama adalah header atau langsung data baris pertama
        $isHeader = in_array('nis', $header, true);

        $rows = [];
        $rowNumber = 0;

        if (! $isHeader) {
            // Baris pertama ternyata langsung data
            $cells = $rawHeaders;
            $rows[] = $this->mapCellsToRow($cells);
        }

        foreach (array_slice($lines, 1) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }

            $rowNumber++;
            if ($rowNumber > 2000) {
                break;
            }

            $cells = $this->parseCells($line, $delimiter);
            if ($isHeader) {
                if ($header === ['nis'] && count($cells) > 1) {
                    $rows[] = $this->mapCellsToRow($cells);
                } else {
                    $rowAssoc = [];
                    foreach ($header as $index => $column) {
                        $rowAssoc[$column] = $cells[$index] ?? '';
                    }

                    $rows[] = [
                        'nis' => trim((string) ($rowAssoc['nis'] ?? '')),
                        'nama' => trim((string) ($rowAssoc['nama'] ?? ($rowAssoc['nama siswa'] ?? ''))),
                        'rombel' => trim((string) ($rowAssoc['rombel'] ?? ($rowAssoc['kelas'] ?? ''))),
                        'rayon' => trim((string) ($rowAssoc['rayon'] ?? '')),
                        'tugas' => trim((string) ($rowAssoc['tugas'] ?? ($rowAssoc['jenis tugas'] ?? ''))),
                    ];
                }
            } else {
                $rows[] = $this->mapCellsToRow($cells);
            }
        }

        return $this->validateRows($rows, $classroomId, $semesterId, $assignmentType);
    }

    /**
     * @param  array<int, string>  $lines
     */
    private function detectDelimiter(array $lines): string
    {
        $scores = [',' => 0, ';' => 0, "\t" => 0];
        $sampleCount = 0;

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }

            if (preg_match('/^sep=(.)$/i', $line, $separatorMatch) === 1) {
                return $separatorMatch[1];
            }

            foreach (array_keys($scores) as $delimiter) {
                $scores[$delimiter] = max(
                    $scores[$delimiter],
                    count(str_getcsv($line, $delimiter, '"', '\\')) - 1,
                );
            }

            $sampleCount++;
            if ($sampleCount >= 10) {
                break;
            }
        }

        $delimiter = ',';
        foreach ([';', "\t"] as $candidate) {
            if ($scores[$candidate] > $scores[$delimiter]) {
                $delimiter = $candidate;
            }
        }

        return $delimiter;
    }

    private function mapCellsToRow(array $cells): array
    {
        return [
            'nis' => trim((string) ($cells[0] ?? '')),
            'nama' => trim((string) ($cells[1] ?? '')),
            'rombel' => trim((string) ($cells[2] ?? '')),
            'rayon' => trim((string) ($cells[3] ?? '')),
            'tugas' => trim((string) ($cells[4] ?? '')),
        ];
    }

    private function parseCells(string $line, string $delimiter): array
    {
        $cells = str_getcsv($line, $delimiter, '"', '\\');

        if ($delimiter !== ';' && count($cells) === 1 && str_contains($line, ';')) {
            $semicolonCells = str_getcsv($line, ';', '"', '\\');
            if (count($semicolonCells) > 1) {
                return $semicolonCells;
            }
        }

        return $cells;
    }

    private function parseWorksheetRows(array $worksheetRows): array
    {
        if ($worksheetRows === []) {
            return [];
        }

        $header = array_map(
            fn (string $cell): string => mb_strtolower(trim($cell)),
            array_map('strval', $worksheetRows[0]),
        );
        $isHeader = in_array('nis', $header, true);
        $dataRows = $isHeader ? array_slice($worksheetRows, 1) : $worksheetRows;
        $rows = [];

        foreach ($dataRows as $cells) {
            if ($isHeader && $header === ['nis'] && count($cells) > 1) {
                $rows[] = $this->mapCellsToRow($cells);

                continue;
            }

            if (! $isHeader) {
                $rows[] = $this->mapCellsToRow($cells);

                continue;
            }

            $row = [];
            foreach ($header as $index => $column) {
                $row[$column] = $cells[$index] ?? '';
            }

            $rows[] = [
                'nis' => trim((string) ($row['nis'] ?? '')),
                'nama' => trim((string) ($row['nama'] ?? ($row['nama siswa'] ?? ''))),
                'rombel' => trim((string) ($row['rombel'] ?? ($row['kelas'] ?? ''))),
                'rayon' => trim((string) ($row['rayon'] ?? '')),
                'tugas' => trim((string) ($row['tugas'] ?? ($row['jenis tugas'] ?? ''))),
            ];
        }

        return $rows;
    }

    public function validateRows(
        array $rows,
        int $classroomId,
        int $semesterId,
        string $assignmentType,
    ): array {
        $semester = Semester::find($semesterId);
        $classroom = Classroom::find($classroomId);
        $seenNis = [];
        $parsedRows = [];

        foreach ($rows as $row) {
            $nis = trim((string) ($row['nis'] ?? ''));
            if (str_contains($nis, ';')) {
                $cells = $this->parseCells($nis, ';');
                if (count($cells) > 1) {
                    $row = array_replace($row, $this->mapCellsToRow($cells));
                    $nis = trim((string) ($row['nis'] ?? ''));
                }
            }
            $message = null;

            if ($nis === '') {
                $message = 'NIS wajib diisi';
            } elseif (mb_strlen($nis) > 20) {
                $message = 'NIS maksimal 20 karakter';
            } elseif (isset($seenNis[$nis])) {
                $message = 'NIS dobel dalam file';
            } elseif (! $semester) {
                $message = 'Semester tidak ditemukan';
            }

            $seenNis[$nis] = true;

            $resolvedType = $assignmentType;
            $rawTugas = mb_strtolower(trim((string) ($row['tugas'] ?? '')));
            if (str_contains($rawTugas, 'kantin') || str_contains($rawTugas, 'canteen')) {
                $resolvedType = 'canteen';
            } elseif (str_contains($rawTugas, 'kebersihan') || str_contains($rawTugas, 'cleaning')) {
                $resolvedType = 'cleaning';
            }

            $student = null;

            if ($message === null) {
                $student = User::where('nis', $nis)->first();

                if ($student && ! $student->isStudent()) {
                    $message = 'NIS bukan milik akun siswa';
                } elseif ($student && (int) $student->classroom_id !== $classroomId) {
                    $message = 'NIS tidak terdaftar di rombel ini';
                } elseif (! $student && ! empty($row['rombel'])) {
                    $targetClassroom = Classroom::where('name', trim($row['rombel']))->first();

                    if (! $targetClassroom || (int) $targetClassroom->id !== $classroomId) {
                        $message = 'Rombel pada file tidak sesuai dengan rombel yang dipilih';
                    }
                }
            }

            if ($message === null && ! $student) {
                $name = trim((string) ($row['nama'] ?? ''));
                $rayon = trim((string) ($row['rayon'] ?? ''));

                if (mb_strlen($name) > 255) {
                    $message = 'Nama maksimal 255 karakter';
                } elseif (mb_strlen($rayon) > 255) {
                    $message = 'Rayon maksimal 255 karakter';
                } else {
                    $student = User::create([
                        'name' => ! empty($row['nama']) ? trim($row['nama']) : ('Siswa '.$nis),
                        'nis' => $nis,
                        'role' => 'student',
                        'classroom_id' => $classroom?->id ?? $classroomId,
                        'rayon' => ! empty($row['rayon']) ? trim($row['rayon']) : null,
                        'email' => $nis.'@wikrama.test',
                        'password' => Hash::make($nis),
                    ]);
                }
            } elseif ($message === null && $student) {
                // Update profil jika disediakan di Excel
                $updates = [];
                if (! empty($row['nama']) && $student->name !== trim($row['nama'])) {
                    $updates['name'] = trim($row['nama']);
                }
                if (! empty($row['rayon']) && $student->rayon !== trim($row['rayon'])) {
                    $updates['rayon'] = trim($row['rayon']);
                }
                if (! empty($row['rombel'])) {
                    $targetClassroom = Classroom::where('name', trim($row['rombel']))->first();
                    if ($targetClassroom && $student->classroom_id !== $targetClassroom->id) {
                        $updates['classroom_id'] = $targetClassroom->id;
                    }
                }
                if (! empty($updates)) {
                    $student->update($updates);
                }
            }

            $parsedRows[] = [
                'nis' => $nis,
                'nama' => $student?->name ?? ($row['nama'] ?: '-'),
                'rombel' => $student?->classroom?->name ?? ($row['rombel'] ?: ($classroom?->name ?? '-')),
                'rayon' => $student?->rayon ?? ($row['rayon'] ?: '-'),
                'tugas' => ! empty($row['tugas']) ? $row['tugas'] : (Assignment::TYPES[$resolvedType] ?? $resolvedType),
                'status' => $message === null ? 'new' : 'error',
                'message' => $message,
                'user_id' => $student?->id,
                'semester_id' => $semester?->id,
                'assignment_type' => $resolvedType,
            ];
        }

        if ($semester) {
            foreach ($parsedRows as $index => $row) {
                if ($row['status'] === 'error') {
                    continue;
                }

                $existing = Assignment::where('student_id', $row['user_id'])
                    ->where('semester_id', $semester->id)
                    ->first();

                $parsedRows[$index]['status'] = $existing
                    ? ($existing->assignment_type === $row['assignment_type'] ? 'unchanged' : 'updated')
                    : 'new';
            }
        }

        return $parsedRows;
    }
}
