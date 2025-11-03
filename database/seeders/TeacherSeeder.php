<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TeacherSeeder extends Seeder
{
    public function run(): void
    {
        // Tìm id theo code/name để set FK an toàn
        $deptCntt = DB::table('departments')->where('code', 'CNTT')->value('id')
                   ?? DB::table('departments')->where('name', 'like', '%Công nghệ%')->value('id');

        $deptKinhTe = DB::table('departments')->where('code', 'KT')->value('id')
                      ?? DB::table('departments')->where('name', 'like', '%Kinh tế%')->value('id');

        $classCntt01 = DB::table('classes')->where('code', 'CNTT01')->value('id')
                       ?? DB::table('classes')->where('name', 'CNTT01')->value('id');

        $classKt01 = DB::table('classes')->where('code', 'KT01')->value('id')
                     ?? DB::table('classes')->where('name', 'KT01')->value('id');

        $now = now();

        DB::table('teachers')->insert([
            [
                'name'          => 'Nguyễn Văn T',
                'teacher_code'  => 'GV001',
                'email'         => 'nguyenvant@example.com',
                'phone'         => '0901000111',
                'qualification' => 'ThS. Khoa học máy tính',
                'nationality'   => 'Vietnamese',
                'department_id' => $deptCntt,
                'class_id'      => $classCntt01,
                'status'        => 'active',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'name'          => 'Trần Thị M',
                'teacher_code'  => 'GV002',
                'email'         => 'tranthim@example.com',
                'phone'         => '0902000222',
                'qualification' => 'ThS. Kinh tế',
                'nationality'   => 'Vietnamese',
                'department_id' => $deptKinhTe,
                'class_id'      => $classKt01,
                'status'        => 'active',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ]);
    }
}
