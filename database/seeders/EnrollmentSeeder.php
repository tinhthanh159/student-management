<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Enrollment;

class EnrollmentSeeder extends Seeder
{
    public function run(): void
    {
        // Ghi danh ngẫu nhiên vài sinh viên vào các lớp học phần
        $enrollments = [
            ['student_id' => 1, 'course_class_id' => 1, 'status' => 'enrolled', 'enrolled_at' => now()],
            ['student_id' => 2, 'course_class_id' => 1, 'status' => 'enrolled', 'enrolled_at' => now()],
            ['student_id' => 3, 'course_class_id' => 2, 'status' => 'enrolled', 'enrolled_at' => now()],
            ['student_id' => 4, 'course_class_id' => 2, 'status' => 'completed', 'enrolled_at' => now()],
            ['student_id' => 4, 'course_class_id' => 3, 'status' => 'enrolled', 'enrolled_at' => now()],
        ];

        foreach ($enrollments as $data) {
            Enrollment::create($data);
        }
    }
}
