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
    public function parseStoredFile(
        string $path,
        int $classroomId,
        int $semesterId,
        string $assignmentType,
    ): array
    {
        $absolutePath = Storage::disk('local')->path($path);
        $handle = fopen($absolutePath, 'rb');

        if (! is_resource($handle)) {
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

        $headerLine = fgets($handle);
        if ($headerLine === false) {
            fclose($handle);

            return [];
        }

        $headerLine = str_replace("\xEF\xBB\xBF", '', $headerLine);
        $delimiter = str_contains($headerLine, ';') ? ';' : ',';
        $rawHeaders = str_getcsv(trim($headerLine), $delimiter, '"', '\\');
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

        while (($line = fgets($handle)) !== false) {
            $line = trim(str_replace("\xEF\xBB\xBF", '', $line));
            if ($line === '') {
                continue;
            }

            $rowNumber++;
            if ($rowNumber > 2000) {
                break;
            }

            $cells = str_getcsv($line, $delimiter, '"', '\\');
            if ($isHeader) {
                $rowAssoc = array_combine($header, array_pad($cells, count($header), ''));
                $rows[] = [
                    'nis' => trim((string) ($rowAssoc['nis'] ?? '')),
                    'nama' => trim((string) ($rowAssoc['nama'] ?? ($rowAssoc['nama siswa'] ?? ''))),
                    'rombel' => trim((string) ($rowAssoc['rombel'] ?? ($rowAssoc['kelas'] ?? ''))),
                    'rayon' => trim((string) ($rowAssoc['rayon'] ?? '')),
                    'tugas' => trim((string) ($rowAssoc['tugas'] ?? ($rowAssoc['jenis tugas'] ?? ''))),
                ];
            } else {
                $rows[] = $this->mapCellsToRow($cells);
            }
        }
        fclose($handle);

        return $this->validateRows($rows, $classroomId, $semesterId, $assignmentType);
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

    public function validateRows(
        array $rows,
        int $classroomId,
        int $semesterId,
        string $assignmentType,
    ): array
    {
        $semester = Semester::find($semesterId);
        $classroom = Classroom::find($classroomId);
        $seenNis = [];
        $parsedRows = [];

        foreach ($rows as $row) {
            $nis = trim((string) ($row['nis'] ?? ''));
            $message = null;

            if ($nis === '') {
                $message = 'NIS wajib diisi';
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

            // Cari atau buat siswa jika belum terdaftar di database
            $student = $nis !== '' ? User::where('nis', $nis)->first() : null;

            if (! $student && $nis !== '') {
                $targetClassroom = ! empty($row['rombel'])
                    ? Classroom::where('name', trim($row['rombel']))->first()
                    : $classroom;

                $student = User::create([
                    'name' => ! empty($row['nama']) ? trim($row['nama']) : ('Siswa ' . $nis),
                    'nis' => $nis,
                    'role' => 'student',
                    'classroom_id' => $targetClassroom?->id ?? $classroomId,
                    'rayon' => ! empty($row['rayon']) ? trim($row['rayon']) : null,
                    'email' => $nis . '@wikrama.test',
                    'password' => Hash::make($nis),
                ]);
            } elseif ($student) {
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
