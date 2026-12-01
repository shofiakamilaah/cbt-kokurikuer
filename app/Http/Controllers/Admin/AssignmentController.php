<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\DutySchedule;
use App\Models\Semester;
use App\Models\User;
use App\Services\DutyAssignmentSyncService;
use App\Services\XlsxSpreadsheet;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AssignmentController extends Controller
{
    public function index(Request $request): View
    {
        $semesterId = $request->integer('semester_id') ?: Semester::current()?->id;
        $currentSemester = $semesterId ? Semester::find($semesterId) : null;

        $scheduledClassroomIds = $currentSemester
            ? DutySchedule::where('semester_id', $currentSemester->id)->distinct()->pluck('classroom_id')
            : collect();

        $assignedClassroomIds = $currentSemester
            ? Assignment::where('semester_id', $currentSemester->id)
                ->join('users', 'assignments.student_id', '=', 'users.id')
                ->distinct()
                ->pluck('users.classroom_id')
            : collect();

        $activeClassroomIds = $scheduledClassroomIds->merge($assignedClassroomIds)->unique();

        $classroomCards = Classroom::query()
            ->where('grade_level', 10)
            ->whereIn('id', $activeClassroomIds)
            ->with(['users' => function (HasMany $query) use ($currentSemester): void {
                $query->where('role', 'student')
                    ->orderBy('name')
                    ->with(['semesterAssignments' => function (HasMany $assignments) use ($currentSemester): void {
                        if ($currentSemester) {
                            $assignments->where('semester_id', $currentSemester->id);
                        }
                    }]);
            }])
            ->orderBy('name')
            ->get();

        return view('admin.assignments.index', [
            'semesters' => Semester::orderByDesc('start_date')->get(),
            'currentSemester' => $currentSemester,
            'taskLabels' => Assignment::TYPES,
            'gradeTenClassrooms' => Classroom::where('grade_level', 10)->withCount('users')->orderBy('name')->get(),
            'classroomCards' => $classroomCards,
        ]);
    }

    public function exportStudents(Request $request, XlsxSpreadsheet $spreadsheet): StreamedResponse
    {
        $validated = $request->validate([
            'classroom_id' => ['required', 'integer', 'exists:classrooms,id'],
            'semester_id' => ['required', 'integer', 'exists:semesters,id'],
        ]);
        $classroom = Classroom::query()
            ->whereKey($validated['classroom_id'])
            ->where('grade_level', 10)
            ->firstOrFail();
        $semester = Semester::findOrFail($validated['semester_id']);
        $students = User::query()
            ->where('role', 'student')
            ->where('classroom_id', $classroom->id)
            ->with(['semesterAssignments' => function (HasMany $query) use ($semester): void {
                $query->where('semester_id', $semester->id);
            }])
            ->orderBy('id');

        $rows = (function () use ($students, $classroom): \Generator {
            foreach ($students->lazy(500) as $student) {
                yield [
                    $student->nis ?? '',
                    $student->name,
                    $classroom->name,
                    $student->rayon ?? '',
                    $student->semesterAssignments->first()?->type_label ?? 'Belum ditentukan',
                ];
            }
        })();

        return $spreadsheet->download(
            ['NIS', 'Nama', 'Rombel', 'Rayon', 'Tugas'],
            $rows,
            'DataSiswa',
            "siswa-rombel-{$classroom->id}-semester-{$semester->id}.xlsx",
        );
    }

    public function destroy(Assignment $assignment): RedirectResponse
    {
        $assignment->delete();

        return back()->with('success', 'Penugasan berhasil dihapus.');
    }

    public function generateSchedule(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'classroom_id' => ['required', 'exists:classrooms,id'],
            'semester_id' => ['required', 'exists:semesters,id'],
            'first_date' => ['required', 'date'],
            'schedule_mode' => ['nullable', 'in:recurring,single'],
        ]);

        $classroom = Classroom::findOrFail($validated['classroom_id']);
        if ((int) $classroom->grade_level !== 10) {
            return back()->withErrors(['classroom_id' => 'Jadwal hanya dapat dibuat untuk rombel kelas 10.']);
        }

        $semester = Semester::findOrFail($validated['semester_id']);
        $date = Carbon::parse($validated['first_date']);

        if ($date->lt($semester->start_date) || $date->gt($semester->end_date)) {
            return back()->withErrors(['first_date' => 'Tanggal harus berada di rentang semester ('.$semester->start_date->format('d/m/Y').' - '.$semester->end_date->format('d/m/Y').').']);
        }

        $created = 0;
        $isRecurring = ($validated['schedule_mode'] ?? 'recurring') === 'recurring';

        if (! $isRecurring && $date->isWeekend()) {
            return back()->withErrors(['first_date' => 'Penugasan tidak dapat dijadwalkan pada hari Sabtu atau Minggu.']);
        }

        // Jika mode rutin dan tanggal jatuh di akhir pekan, geser ke hari kerja pertama (Senin)
        if ($isRecurring && $date->isWeekend()) {
            $date = $date->next(Carbon::MONDAY);
        }

        do {
            if (! $date->isWeekend()) {
                $hasDuplicate = DutySchedule::where('classroom_id', $classroom->id)
                    ->whereDate('duty_date', $date)
                    ->exists();

                if (! $hasDuplicate) {
                    $dutySchedule = DutySchedule::create([
                        'classroom_id' => $classroom->id,
                        'semester_id' => $semester->id,
                        'duty_date' => $date->toDateString(),
                    ]);
                    DutyAssignmentSyncService::syncForClassroomSchedule($classroom, $dutySchedule);
                    $created++;
                }
            }

            if (! $isRecurring) {
                break;
            }

            $date->addDays(14);
        } while ($date->lte($semester->end_date));

        return back()->with('success', "Rombel {$classroom->name} berhasil ditugaskan ({$created} jadwal jadwal terbentuk).");
    }
}
