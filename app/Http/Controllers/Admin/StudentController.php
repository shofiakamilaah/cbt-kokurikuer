<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\DutyAssignment;
use App\Models\DutySchedule;
use App\Models\Semester;
use App\Models\User;
use App\Services\DeleteStudent;
use App\Services\DutyAssignmentSyncService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nis' => ['required', 'string', 'max:20', 'unique:users,nis'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'password' => ['nullable', 'string', 'min:6'],
            'classroom_id' => ['required', 'exists:classrooms,id'],
            'rayon' => ['nullable', 'string', 'max:50'],
            'semester_id' => ['nullable', 'exists:semesters,id'],
            'assignment_type' => ['nullable', 'string', Rule::in(['cleaning', 'canteen'])],
        ]);

        // Jika email kosong, buat email otomatis berdasarkan NIS
        $email = ! empty($validated['email'])
            ? $validated['email']
            : strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $validated['nis'])).'@smkwikrama.sch.id';

        // Jika password kosong, gunakan password default 'password123'
        $password = ! empty($validated['password'])
            ? Hash::make($validated['password'])
            : Hash::make('password123');

        DB::transaction(function () use ($validated, $email, $password, $request): void {
            $student = User::create([
                'name' => $validated['name'],
                'email' => $email,
                'password' => $password,
                'role' => 'student',
                'nis' => $validated['nis'],
                'classroom_id' => $validated['classroom_id'],
                'rayon' => $validated['rayon'] ?? null,
            ]);

            // Jika guru langsung menetapkan tugas kebersihan / kantin
            if (! empty($validated['assignment_type']) && ! empty($validated['semester_id'])) {
                Assignment::updateOrCreate(
                    [
                        'student_id' => $student->id,
                        'semester_id' => $validated['semester_id'],
                    ],
                    [
                        'assignment_type' => $validated['assignment_type'],
                        'created_by' => $request->user()->id,
                    ]
                );

                DutyAssignmentSyncService::syncForStudent($student);
            }
        });

        return back()->with('success', "Data siswa {$validated['name']} (NIS: {$validated['nis']}) berhasil ditambahkan.");
    }

    public function update(Request $request, User $student): RedirectResponse
    {
        if (! $student->isStudent()) {
            return back()->with('error', 'Hanya data siswa yang dapat diperbarui.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nis' => ['required', 'string', 'max:20', Rule::unique('users', 'nis')->ignore($student->id)],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($student->id)],
            'rayon' => ['nullable', 'string', 'max:50'],
            'semester_id' => ['nullable', 'integer', 'exists:semesters,id'],
            'assignment_type' => ['nullable', 'string', Rule::in(['cleaning', 'canteen'])],
        ]);

        $email = ! empty($validated['email'])
            ? $validated['email']
            : strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $validated['nis'])).'@smkwikrama.sch.id';

        DB::transaction(function () use ($validated, $email, $request, $student): void {
            $student->update([
                'name' => $validated['name'],
                'nis' => $validated['nis'],
                'email' => $email,
                'rayon' => $validated['rayon'] ?? null,
            ]);

            $semesterId = $validated['semester_id'] ?? Semester::current()?->id;
            if (! $semesterId) {
                return;
            }

            $assignmentType = $validated['assignment_type'] ?? null;
            if ($assignmentType) {
                Assignment::updateOrCreate(
                    [
                        'student_id' => $student->id,
                        'semester_id' => $semesterId,
                    ],
                    [
                        'assignment_type' => $assignmentType,
                        'created_by' => $request->user()->id,
                    ]
                );
            } else {
                Assignment::where('student_id', $student->id)
                    ->where('semester_id', $semesterId)
                    ->delete();
            }

            $scheduleDates = DutySchedule::where('classroom_id', $student->classroom_id)
                ->where('semester_id', $semesterId)
                ->pluck('duty_date')
                ->map(fn ($date) => $date->toDateString());

            if ($scheduleDates->isNotEmpty()) {
                DutyAssignment::where('user_id', $student->id)
                    ->whereIn('assignment_date', $scheduleDates)
                    ->whereIn('task_type', ['cleaning', 'toilet_officer', 'canteen'])
                    ->delete();
            }

            DutyAssignmentSyncService::syncForStudent($student);
        });

        return back()->with('success', "Data siswa {$validated['name']} berhasil diperbarui.");
    }

    public function destroy(User $student, DeleteStudent $deleteStudent): RedirectResponse
    {
        // Pastikan hanya akun siswa yang dapat dihapus, bukan akun guru
        if (! $student->isStudent()) {
            return back()->with('error', 'Hanya akun siswa yang dapat dihapus.');
        }

        if ($student->id === auth()->id()) {
            return back()->with('error', 'Tidak dapat menghapus akun sendiri.');
        }

        $name = $student->name;
        $nis = $student->nis ? " ({$student->nis})" : '';
        $deleteStudent->handle($student, (int) auth()->id());

        return back()->with('success', "Data siswa {$name}{$nis} berhasil dihapus.");
    }
}
