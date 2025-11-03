<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CourseClass;

class CourseClassSeeder extends Seeder
{
    public function run(): void
    {
        // Tạo vài lớp học phần mẫu
        CourseClass::insert([
            [
                'course_id'      => 1,
                'teacher_id'     => 1,
                'section_code'       => 'HP001',
                'section_name'       => '63HP001',
                'semester'       => 'HK1',
                'academic_year'  => '2025-2026',
                'schedule'       => 'Thứ 2 (1-3) - P101',
                'max_students'   => 50,
                'status'         => 'active',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'course_id'      => 2,
                'teacher_id'     => 2,
               'section_code'       => 'HP002',
                'section_name'       => '63HP002',
                'semester'       => 'HK1',
                'academic_year'  => '2025-2026',
                'schedule'       => 'Thứ 3 (4-6) - P202',
                'max_students'   => 45,
                'status'         => 'active',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'course_id'      => 3,
                'teacher_id'     => 2,
                'section_code'       => 'HP003',
                'section_name'       => '63HP003',
                'semester'       => 'HK1',
                'academic_year'  => '2025-2026',
                'schedule'       => 'Thứ 5 (7-9) - P103',
                'max_students'   => 60,
                'status'         => 'active',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
        ]);
    }
}
