<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\Major;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        // Lấy danh sách major sẵn có (nếu có)
        $majors = Major::all();

        // Danh sách các môn học mẫu
        $courses = [
            [
                'name' => 'Lập trình Web',
                'code' => 'WEB101',
                'description' => 'Học về HTML, CSS, JavaScript và các framework PHP cơ bản.',
                'credits' => 3,
                'status' => 'active',
            ],
            [
                'name' => 'Cơ sở dữ liệu',
                'code' => 'DB201',
                'description' => 'Giới thiệu về SQL, MySQL, thiết kế cơ sở dữ liệu quan hệ.',
                'credits' => 3,
                'status' => 'active',
            ],
            [
                'name' => 'Cấu trúc dữ liệu và Giải thuật',
                'code' => 'DSA202',
                'description' => 'Học về mảng, danh sách, cây, đồ thị và các thuật toán tìm kiếm.',
                'credits' => 4,
                'status' => 'active',
            ],
            [
                'name' => 'Lập trình hướng đối tượng',
                'code' => 'OOP203',
                'description' => 'Khái niệm class, object, kế thừa, đa hình, và đóng gói trong Java hoặc PHP.',
                'credits' => 3,
                'status' => 'active',
            ],
            [
                'name' => 'Mạng máy tính',
                'code' => 'NET204',
                'description' => 'Cung cấp kiến thức về TCP/IP, mô hình OSI, router và cấu hình mạng.',
                'credits' => 3,
                'status' => 'active',
            ],
        ];

        foreach ($courses as $data) {
            // Nếu có major, gán ngẫu nhiên
            if ($majors->count() > 0) {
                $data['major_id'] = $majors->random()->id;
            }

            Course::updateOrCreate(
                ['code' => $data['code']],
                $data
            );
        }
    }
}
