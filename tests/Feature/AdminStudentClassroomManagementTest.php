<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\DutyAssignment;
use App\Models\DutySchedule;
use App\Models\Semester;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminStudentClassroomManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $teacher;

    private Classroom $classroom;

    private User $student;

    protected function setUp(): void
    {
        parent::setUp();

        $this->teacher = User::factory()->create(['role' => 'teacher']);
        $this->classroom = Classroom::create([
            'name' => 'PPLG X-1',
            'grade_level' => 10,
        ]);
        $this->student = User::factory()->create([
            'role' => 'student',
            'classroom_id' => $this->classroom->id,
            'nis' => '12699999',
        ]);
    }

    public function test_teacher_can_view_classrooms_on_assignments_page(): void
    {
        $response = $this->actingAs($this->teacher)->get(route('admin.assignments.index'));

        $response->assertOk();
        $response->assertSee('Penugasan Siswa');
        $response->assertSee($this->classroom->name);
    }

    public function test_teacher_can_edit_student_from_assignments_classroom_list(): void
    {
        $semester = Semester::create([
            'academic_year' => '2026/2027',
            'semester_number' => 1,
            'start_date' => '2026-07-13',
            'end_date' => '2026-12-19',
        ]);
        DutySchedule::create([
            'classroom_id' => $this->classroom->id,
            'semester_id' => $semester->id,
            'duty_date' => $semester->start_date,
        ]);

        $response = $this->actingAs($this->teacher)
            ->get(route('admin.assignments.index', ['semester_id' => $semester->id]));

        $response->assertOk()
            ->assertSee($this->student->name)
            ->assertSee('Edit Siswa')
            ->assertSee(route('admin.students.update', $this->student), false);
    }

    public function test_teacher_can_update_student_details(): void
    {
        $response = $this->actingAs($this->teacher)
            ->put(route('admin.students.update', $this->student), [
                'name' => 'Nama Siswa Baru',
                'nis' => '12690001',
                'email' => 'siswa.baru@example.test',
                'rayon' => 'Ciawi 1',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Data siswa Nama Siswa Baru berhasil diperbarui.');
        $this->assertDatabaseHas('users', [
            'id' => $this->student->id,
            'name' => 'Nama Siswa Baru',
            'nis' => '12690001',
            'email' => 'siswa.baru@example.test',
            'rayon' => 'Ciawi 1',
        ]);
    }

    public function test_teacher_can_change_student_assignment_from_edit_modal(): void
    {
        $semester = Semester::create([
            'academic_year' => '2026/2027',
            'semester_number' => 1,
            'start_date' => '2026-07-13',
            'end_date' => '2026-12-19',
        ]);
        DutySchedule::create([
            'classroom_id' => $this->classroom->id,
            'semester_id' => $semester->id,
            'duty_date' => '2026-12-01',
        ]);
        Assignment::create([
            'student_id' => $this->student->id,
            'semester_id' => $semester->id,
            'assignment_type' => 'cleaning',
            'created_by' => $this->teacher->id,
        ]);

        $response = $this->actingAs($this->teacher)
            ->put(route('admin.students.update', $this->student), [
                'name' => $this->student->name,
                'nis' => $this->student->nis,
                'email' => $this->student->email,
                'rayon' => $this->student->rayon,
                'semester_id' => $semester->id,
                'assignment_type' => 'canteen',
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('assignments', [
            'student_id' => $this->student->id,
            'semester_id' => $semester->id,
            'assignment_type' => 'canteen',
        ]);
        $this->assertDatabaseHas('duty_assignments', [
            'user_id' => $this->student->id,
            'assignment_date' => '2026-12-01 00:00:00',
            'task_type' => 'canteen',
        ]);
    }

    public function test_teacher_can_remove_student_assignment_from_edit_modal(): void
    {
        $semester = Semester::create([
            'academic_year' => '2026/2027',
            'semester_number' => 1,
            'start_date' => '2026-07-13',
            'end_date' => '2026-12-19',
        ]);
        DutySchedule::create([
            'classroom_id' => $this->classroom->id,
            'semester_id' => $semester->id,
            'duty_date' => '2026-12-01',
        ]);
        Assignment::create([
            'student_id' => $this->student->id,
            'semester_id' => $semester->id,
            'assignment_type' => 'cleaning',
            'created_by' => $this->teacher->id,
        ]);
        DutyAssignment::create([
            'user_id' => $this->student->id,
            'assignment_date' => '2026-12-01',
            'task_type' => 'cleaning',
            'created_by' => $this->teacher->id,
        ]);

        $response = $this->actingAs($this->teacher)
            ->put(route('admin.students.update', $this->student), [
                'name' => $this->student->name,
                'nis' => $this->student->nis,
                'email' => $this->student->email,
                'rayon' => $this->student->rayon,
                'semester_id' => $semester->id,
                'assignment_type' => '',
            ]);

        $response->assertRedirect();
        $this->assertDatabaseMissing('assignments', [
            'student_id' => $this->student->id,
            'semester_id' => $semester->id,
        ]);
        $this->assertDatabaseMissing('duty_assignments', [
            'user_id' => $this->student->id,
            'assignment_date' => '2026-12-01',
            'task_type' => 'cleaning',
        ]);
    }

    public function test_teacher_cannot_update_another_teacher_as_a_student(): void
    {
        $otherTeacher = User::factory()->create(['role' => 'teacher']);

        $response = $this->actingAs($this->teacher)
            ->put(route('admin.students.update', $otherTeacher), [
                'name' => 'Nama Baru',
                'nis' => '12690002',
                'email' => 'guru.baru@example.test',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Hanya data siswa yang dapat diperbarui.');
        $this->assertDatabaseHas('users', [
            'id' => $otherTeacher->id,
            'name' => $otherTeacher->name,
            'role' => 'teacher',
        ]);
    }

    public function test_student_update_rejects_a_nis_already_used_by_another_user(): void
    {
        $otherStudent = User::factory()->create([
            'role' => 'student',
            'nis' => '12690003',
        ]);

        $response = $this->actingAs($this->teacher)
            ->put(route('admin.students.update', $this->student), [
                'name' => 'Nama Tidak Disimpan',
                'nis' => $otherStudent->nis,
                'email' => $this->student->email,
            ]);

        $response->assertSessionHasErrors('nis');
        $this->assertDatabaseHas('users', [
            'id' => $this->student->id,
            'name' => $this->student->name,
            'nis' => $this->student->nis,
        ]);
    }

    public function test_teacher_can_delete_student(): void
    {
        $response = $this->actingAs($this->teacher)
            ->delete(route('admin.students.destroy', $this->student));

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('users', ['id' => $this->student->id]);
    }

    public function test_teacher_cannot_delete_another_teacher(): void
    {
        $otherTeacher = User::factory()->create(['role' => 'teacher']);

        $response = $this->actingAs($this->teacher)
            ->delete(route('admin.students.destroy', $otherTeacher));

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $otherTeacher->id]);
    }

    public function test_teacher_can_delete_classroom(): void
    {
        $response = $this->actingAs($this->teacher)
            ->delete(route('admin.classrooms.destroy', $this->classroom));

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('classrooms', ['id' => $this->classroom->id]);

        $this->assertDatabaseHas('users', [
            'id' => $this->student->id,
            'classroom_id' => null,
        ]);
    }

    public function test_student_cannot_delete_students_or_classrooms(): void
    {
        $responseStudent = $this->actingAs($this->student)
            ->delete(route('admin.students.destroy', $this->student));
        $responseStudent->assertForbidden();

        $responseClassroom = $this->actingAs($this->student)
            ->delete(route('admin.classrooms.destroy', $this->classroom));
        $responseClassroom->assertForbidden();
    }
}
