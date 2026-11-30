<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\DutyAssignment;
use App\Models\Floor;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ToiletAssignmentController extends Controller
{
    public function index(Request $request): View
    {
        $date = $request->input('date', today()->toDateString());
        $classrooms = Classroom::orderBy('name')->get();
        $floors = Floor::orderBy('level')->get();

        $query = DutyAssignment::with(['user.classroom', 'floor', 'attendance.recorder'])
            ->where('task_type', 'toilet_duty')
            ->whereDate('assignment_date', $date);

        if ($request->filled('classroom_id')) {
            $query->whereHas('user', fn ($q) => $q->where('classroom_id', $request->integer('classroom_id')));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($uq) use ($search) {
                    $uq->where('name', 'like', "%{$search}%")
                        ->orWhere('nis', 'like', "%{$search}%");
                })->orWhere('toilet_location', 'like', "%{$search}%")
                  ->orWhere('task_detail', 'like', "%{$search}%");
            });
        }

        $assignments = $query->orderBy('id', 'desc')->get();

        $completedCount = $assignments->filter(fn ($a) => $a->attendance?->status === 'present')->count();
        $pendingCount = $assignments->count() - $completedCount;

        return view('admin.toilet-assignments.index', [
            'date' => $date,
            'assignments' => $assignments,
            'classrooms' => $classrooms,
            'floors' => $floors,
            'completedCount' => $completedCount,
            'pendingCount' => $pendingCount,
        ]);
    }

    public function template(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'wb');
            if ($handle === false) {
                throw new RuntimeException('Template CSV tidak dapat dibuat.');
            }

            fwrite($handle, "\xEF\xBB\xBF");
            // Header sesuai format permintaan pengguna
            fputcsv($handle, ['NIS', 'Nama', 'Rombel', 'Rayon', 'Toilet Mana', 'Tugas'], ';', '"', '\\');
            // Contoh data seeder pengguna
            fputcsv($handle, ['12511074', 'abdul', 'DKV XI-3', 'Ciawi-5', 'toilet mewah no 3', 'tugas a'], ';', '"', '\\');
            fclose($handle);
        }, 'template-penugasan-piket-toilet.csv');
    }

    public function import(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'file' => ['required', 'file', 'max:2048', 'mimes:csv,txt'],
            'assignment_date' => ['nullable', 'date'],
        ]);

        $file = $validated['file'];
        $assignmentDate = $validated['assignment_date'] ?? $request->input('date') ?? today()->toDateString();

        $content = file_get_contents($file->getRealPath());
        if ($content === false || trim($content) === '') {
            return back()->withErrors(['file' => 'Berkas kosong atau tidak dapat dibaca.']);
        }

        // Bersihkan BOM UTF-8, UTF-16, dan normalisasi baris baru
        $content = preg_replace('/^(\xEF\xBB\xBF|\xFF\xFE|\xFE\xFF)/', '', $content);
        $content = str_replace(["\r\n", "\r"], "\n", $content);
        $lines = explode("\n", $content);

        $rows = [];
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }

            // Deteksi pemisah (titik koma, tab, atau koma)
            $delimiter = str_contains($line, ';') ? ';' : (str_contains($line, "\t") ? "\t" : ',');
            $cells = str_getcsv($line, $delimiter, '"', '\\');
            $cells = array_map(fn ($c) => trim((string) $c), $cells);

            // Abaikan jika baris ini adalah baris header (misal: "NIS", "Nama", dll)
            $firstCell = mb_strtolower($cells[0] ?? '');
            $cleanFirst = preg_replace('/[^a-z0-9]/', '', $firstCell);
            if ($cleanFirst === 'nis' || str_contains($firstCell, 'nis') || str_contains($firstCell, 'nama') || str_contains($cells[0] ?? '', ';')) {
                continue;
            }

            // Validasi NIS: panjang maksimal 20 karakter
            $nis = $cells[0] ?? '';
            if ($nis === '' || mb_strlen($nis) > 20 || str_contains($nis, ';')) {
                continue;
            }

            $rows[] = $cells;
        }

        if (empty($rows)) {
            return back()->withErrors(['file' => 'Tidak ditemukan data siswa yang valid pada berkas. Pastikan menggunakan format: NIS;Nama;Rombel;Rayon;Toilet Mana;Tugas']);
        }

        $successCount = 0;

        DB::transaction(function () use ($rows, $assignmentDate, $request, &$successCount): void {
            foreach ($rows as $cells) {
                $nis = trim((string) ($cells[0] ?? ''));
                if ($nis === '' || mb_strlen($nis) > 20) {
                    continue;
                }

                $nama = trim((string) ($cells[1] ?? ''));
                $rombel = trim((string) ($cells[2] ?? ''));
                $rayon = trim((string) ($cells[3] ?? ''));
                $toiletLocation = trim((string) ($cells[4] ?? ''));
                $taskDetail = trim((string) ($cells[5] ?? ''));

                // Cari atau buat siswa jika belum ada
                $student = User::where('nis', $nis)->first();

                if (! $student) {
                    $classroom = $rombel !== '' ? Classroom::where('name', $rombel)->first() : null;
                    $student = User::create([
                        'name' => $nama ?: ('Siswa ' . $nis),
                        'nis' => $nis,
                        'role' => 'student',
                        'classroom_id' => $classroom?->id,
                        'rayon' => $rayon ?: null,
                        'email' => $nis . '@wikrama.test',
                        'password' => Hash::make($nis),
                    ]);
                } else {
                    $updates = [];
                    if ($nama !== '' && $student->name !== $nama) {
                        $updates['name'] = $nama;
                    }
                    if ($rayon !== '' && $student->rayon !== $rayon) {
                        $updates['rayon'] = $rayon;
                    }
                    if ($rombel !== '') {
                        $classroom = Classroom::where('name', $rombel)->first();
                        if ($classroom && $student->classroom_id !== $classroom->id) {
                            $updates['classroom_id'] = $classroom->id;
                        }
                    }
                    if (! empty($updates)) {
                        $student->update($updates);
                    }
                }

                // Buat atau perbarui DutyAssignment untuk siswa di tanggal ini
                DutyAssignment::updateOrCreate(
                    [
                        'user_id' => $student->id,
                        'assignment_date' => $assignmentDate,
                        'task_type' => 'toilet_duty',
                    ],
                    [
                        'toilet_location' => $toiletLocation ?: 'Toilet Sekolah',
                        'task_detail' => $taskDetail ?: 'Membersihkan toilet',
                        'created_by' => $request->user()->id,
                    ]
                );

                $successCount++;
            }
        });

        return redirect()->route('admin.toilet-assignments.index', ['date' => $assignmentDate])
            ->with('success', "Berhasil mengimpor {$successCount} siswa untuk penugasan piket toilet tanggal {$assignmentDate}.");
    }

    public function storeManual(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nis' => ['required', 'string', 'max:20'],
            'assignment_date' => ['required', 'date'],
            'toilet_location' => ['required', 'string', 'max:150'],
            'task_detail' => ['nullable', 'string', 'max:150'],
            'nama' => ['nullable', 'string', 'max:150'],
            'classroom_id' => ['nullable', 'exists:classrooms,id'],
            'rayon' => ['nullable', 'string', 'max:50'],
        ]);

        $student = User::where('nis', $validated['nis'])->first();

        if (! $student) {
            $student = User::create([
                'name' => $validated['nama'] ?: ('Siswa ' . $validated['nis']),
                'nis' => $validated['nis'],
                'role' => 'student',
                'classroom_id' => $validated['classroom_id'] ?? null,
                'rayon' => $validated['rayon'] ?? null,
                'email' => $validated['nis'] . '@wikrama.test',
                'password' => Hash::make($validated['nis']),
            ]);
        }

        DutyAssignment::updateOrCreate(
            [
                'user_id' => $student->id,
                'assignment_date' => $validated['assignment_date'],
                'task_type' => 'toilet_duty',
            ],
            [
                'toilet_location' => $validated['toilet_location'],
                'task_detail' => $validated['task_detail'] ?: 'Membersihkan toilet',
                'created_by' => $request->user()->id,
            ]
        );

        return redirect()->route('admin.toilet-assignments.index', ['date' => $validated['assignment_date']])
            ->with('success', "Siswa {$student->name} (NIS: {$student->nis}) berhasil ditugaskan piket toilet di {$validated['toilet_location']}.");
    }

    public function destroy(DutyAssignment $dutyAssignment): RedirectResponse
    {
        $date = $dutyAssignment->assignment_date->toDateString();
        $studentName = $dutyAssignment->user?->name ?? 'Siswa';
        $location = $dutyAssignment->toilet_location ?: 'toilet';

        $dutyAssignment->delete();

        return redirect()->route('admin.toilet-assignments.index', ['date' => $date])
            ->with('success', "Penugasan piket toilet untuk {$studentName} di {$location} berhasil dihapus.");
    }
}
