<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            [
                'name' => 'Khoa Công nghệ Thông tin',
                'code' => 'CNTT',
                'description' => 'Phụ trách đào tạo các chuyên ngành thuộc lĩnh vực công nghệ thông tin như: Lập trình, Mạng máy tính, An toàn thông tin, Trí tuệ nhân tạo, Khoa học dữ liệu.',
                'dean' => 'Nguyễn Văn A',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Khoa Kinh tế',
                'code' => 'KT',
                'description' => 'Đào tạo các chuyên ngành Tài chính, Kế toán, Quản trị kinh doanh, Marketing và Kinh tế quốc tế.',
                'dean' => 'Trần Thị B',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Khoa Sư phạm',
                'code' => 'SP',
                'description' => 'Đào tạo giáo viên các môn học trung học phổ thông, trung học cơ sở và tiểu học với chương trình chuẩn quốc gia.',
                'dean' => 'Lê Văn C',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Khoa Ngôn ngữ Anh',
                'code' => 'NNA',
                'description' => 'Đào tạo chuyên sâu về Ngôn ngữ học, Biên – Phiên dịch, và Giảng dạy tiếng Anh ứng dụng trong môi trường quốc tế.',
                'dean' => 'Phạm Thị D',
                'status' => 'inactive',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Khoa Luật',
                'code' => 'L',
                'description' => 'Đào tạo sinh viên nắm vững kiến thức pháp luật, hành chính, tố tụng và kỹ năng tư vấn pháp lý.',
                'dean' => 'Đỗ Văn E',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('departments')->upsert(
            $rows,
            ['code'], // cột unique để tránh trùng
            ['name', 'description', 'dean', 'status', 'updated_at']
        );
    }
}
