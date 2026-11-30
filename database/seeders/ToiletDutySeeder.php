<?php

namespace Database\Seeders;

use App\Models\Classroom;
use App\Models\DutyAssignment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ToiletDutySeeder extends Seeder
{
    public function run(): void
    {
        $teacher = User::where('role', 'teacher')->first() ?? User::first();
        $classroom = Classroom::where('name', 'DKV XI-3')->first() ?? Classroom::first();

        // Buat siswa Abdul sesuai contoh permintaan:
        // 12511074;abdul;DKV XI-3;Ciawi-5;toilet mewah no 3; tugas a
        $abdul = User::updateOrCreate(
            ['nis' => '12511074'],
            [
                'name' => 'abdul',
                'role' => 'student',
                'classroom_id' => $classroom?->id,
                'rayon' => 'Ciawi-5',
                'email' => '12511074@wikrama.test',
                'password' => Hash::make('12511074'),
            ]
        );

        // Tugaskan piket toilet hari ini
        DutyAssignment::updateOrCreate(
            [
                'user_id' => $abdul->id,
                'assignment_date' => today()->toDateString(),
                'task_type' => 'toilet_duty',
            ],
            [
                'toilet_location' => 'toilet mewah no 3',
                'task_detail' => 'tugas a',
                'created_by' => $teacher?->id ?? 1,
            ]
        );
    }
}
