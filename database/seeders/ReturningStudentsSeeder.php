<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Tuition;


class ReturningStudentsSeeder extends Seeder
{
    public function run()
    {
        // Fully paid returning students
        $fullyPaidStudents = [
            ['name' => 'Alice Reyes', 'student_id' => 'RS1001'],
            ['name' => 'Mark Santos', 'student_id' => 'RS1002'],
        ];

        foreach ($fullyPaidStudents as $data) {
            $student = Student::create([
                'name' => $data['name'],
                'student_id' => $data['student_id'],
                'status' => 'returning',
            ]);

            Tuition::create([
                'student_id' => $student->id,
                'school_year' => '2024-2025',
                'amount_due' => 50000,
                'amount_paid' => 50000, // fully paid
            ]);
        }

        // Returning students with balance
        $studentsWithBalance = [
            ['name' => 'Juan Dela Cruz', 'student_id' => 'RS1003'],
            ['name' => 'Maria Lopez', 'student_id' => 'RS1004'],
        ];

        foreach ($studentsWithBalance as $data) {
            $student = Student::create([
                'name' => $data['name'],
                'student_id' => $data['student_id'],
                'status' => 'returning',
            ]);

            Tuition::create([
                'student_id' => $student->id,
                'school_year' => '2024-2025',
                'amount_due' => 50000,
                'amount_paid' => 30000, // has remaining balance
            ]);
        }
    }
}
