<?php

namespace Tests\Feature\Admin;

use App\Models\Classroom;
use App\Models\User;
use App\Services\XlsxSpreadsheet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ToiletAssignmentControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_downloads_toilet_assignment_template_as_xlsx(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);

        $response = $this->actingAs($teacher)
            ->get(route('admin.toilet-assignments.template'));

        $response->assertOk()
            ->assertDownload('template-penugasan-piket-toilet.xlsx');

        $rows = $this->readXlsxRows($response->streamedContent());

        $this->assertSame(
            ['NIS', 'Nama', 'Rombel', 'Rayon', 'Toilet Mana', 'Tugas'],
            $rows[0],
        );
    }

    public function test_teacher_can_import_toilet_assignments_from_xlsx_columns(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $classroom = Classroom::create([
            'name' => 'PPLG XI-3',
            'grade_level' => 11,
        ]);
        $workbook = app(XlsxSpreadsheet::class)->write(
            ['NIS', 'Nama', 'Rombel', 'Rayon', 'Toilet Mana', 'Tugas'],
            [['12611001', 'Siswa Excel', 'PPLG XI-3', 'Ciawi-5', 'Toilet lantai 2', 'Mengepel']],
            'PenugasanPiketToilet',
        );

        $this->actingAs($teacher)
            ->post(route('admin.toilet-assignments.import'), [
                'assignment_date' => '2026-12-01',
                'file' => UploadedFile::fake()->createWithContent('penugasan.xlsx', $workbook),
            ])
            ->assertRedirect(route('admin.toilet-assignments.index', ['date' => '2026-12-01']));

        $student = User::where('nis', '12611001')->firstOrFail();
        $this->assertSame($classroom->id, $student->classroom_id);
        $this->assertDatabaseHas('duty_assignments', [
            'user_id' => $student->id,
            'assignment_date' => '2026-12-01 00:00:00',
            'task_type' => 'toilet_duty',
            'toilet_location' => 'Toilet lantai 2',
            'task_detail' => 'Mengepel',
            'created_by' => $teacher->id,
        ]);
    }

    private function readXlsxRows(string $workbook): array
    {
        $path = tempnam(sys_get_temp_dir(), 'toilet-assignment-xlsx-test-');
        $this->assertNotFalse($path);
        $this->assertNotFalse(file_put_contents($path, $workbook));

        try {
            return app(XlsxSpreadsheet::class)->readFirstWorksheet($path);
        } finally {
            unlink($path);
        }
    }
}
