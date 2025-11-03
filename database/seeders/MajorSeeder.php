<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MajorSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('majors')->insert([
            [
                'name' => 'Công nghệ phần mềm',
                'code' => 'CNPM',
                'description' => 'Ngành chuyên về phát triển phần mềm và hệ thống.',
                'department_id' => 1,
                'head_of_major' => 'Nguyễn Văn A',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Hệ thống thông tin',
                'code' => 'HTTT',
                'description' => 'Ngành chuyên về phân tích và thiết kế hệ thống thông tin.',
                'department_id' => 1,
                'head_of_major' => 'Trần Thị B',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Ngôn ngữ Anh',
                'code' => 'NNA',
                'description' => 'Ngành đào tạo kỹ năng ngôn ngữ Anh.',
                'department_id' => 5, // Ví dụ Khoa Ngôn ngữ Anh
                'head_of_major' => 'Phạm Thị D',
                'status' => 'inactive',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
        
    }
}
