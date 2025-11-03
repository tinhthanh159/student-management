<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Grade;
use App\Models\Student;
use App\Models\Course;
use Illuminate\Support\Facades\DB;

class GradeSeeder extends Seeder
{
    public function run(): void
    {
        $students = Student::pluck('id')->all();
        $courses  = Course::pluck('id')->all();

        if (empty($students) || empty($courses)) {
            $this->command->warn('⚠️ Cần seed bảng students và courses trước!');
            return;
        }

        DB::transaction(function () use ($students, $courses) {
            foreach ($students as $studentId) {
                // Mỗi sinh viên học 3–5 môn
                $selectedCourses = array_rand(array_flip($courses), rand(3, 5));
                if (!is_array($selectedCourses)) $selectedCourses = [$selectedCourses];

                foreach ($selectedCourses as $courseId) {
                    $midterm = rand(40, 100) / 10; // 4.0–10.0
                    $final   = rand(40, 100) / 10;
                    $total   = round(($midterm * 0.4 + $final * 0.6), 2);

                    // Xếp loại thang chữ
                    if ($total >= 8.5) $grade = 'A';
                    elseif ($total >= 7.0) $grade = 'B';
                    elseif ($total >= 5.5) $grade = 'C';
                    elseif ($total >= 4.0) $grade = 'D';
                    else $grade = 'F';

                    // Quy đổi sang thang 4
                    $gpa4 = match ($grade) {
                        'A' => 4.00,
                        'B' => 3.00,
                        'C' => 2.00,
                        'D' => 1.00,
                        default => 0.00,
                    };

                    // Trạng thái đậu/rớt
                    $status = $grade === 'F' ? 'failed' : 'passed';

                    Grade::updateOrCreate(
                        ['student_id' => $studentId, 'course_id' => $courseId],
                        [
                            'midterm_score' => $midterm,
                            'final_score'   => $final,
                            'total_score'   => $total,
                            'grade'         => $grade,
                            'gpa_4'         => $gpa4,
                            'status'        => $status,
                            'notes'         => $status === 'failed'
                                ? 'Cần học lại môn này'
                                : 'Đạt yêu cầu'
                        ]
                    );
                }
            }
        });

        $this->command->info('✅ Đã seed bảng grades (có gpa_4).');
    }
}
