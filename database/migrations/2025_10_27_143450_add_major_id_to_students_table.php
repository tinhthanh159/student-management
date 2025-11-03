<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1) Thêm cột major_id (nullable để tránh lỗi khi backfill)
        Schema::table('students', function (Blueprint $table) {
            if (!Schema::hasColumn('students', 'major_id')) {
                $table->unsignedBigInteger('major_id')->nullable()->after('class_id');
            }
        });

        // 2) Backfill dữ liệu nếu đang có cột text 'major'
        if (Schema::hasColumn('students', 'major')) {
            // Ưu tiên khớp theo code (VD: CNPM)
            DB::statement("
                UPDATE students s
                JOIN majors m ON m.code = s.major
                SET s.major_id = m.id
                WHERE s.major IS NOT NULL AND s.major <> '' AND s.major_id IS NULL
            ");

            // Fallback khớp theo tên
            DB::statement("
                UPDATE students s
                JOIN majors m ON m.name = s.major
                SET s.major_id = m.id
                WHERE s.major IS NOT NULL AND s.major <> '' AND s.major_id IS NULL
            ");
        }

        // 3) Tạo khóa ngoại liên kết tới bảng majors
        Schema::table('students', function (Blueprint $table) {
            $table->foreign('major_id', 'fk_students_major')
                  ->references('id')
                  ->on('majors')
                  ->nullOnDelete(); // Nếu xóa ngành → major_id = NULL
        });

        // 4) (Tuỳ chọn) Xoá cột text 'major' nếu đã có major_id hoạt động ổn định
        // Schema::table('students', function (Blueprint $table) {
        //     if (Schema::hasColumn('students', 'major')) {
        //         $table->dropColumn('major');
        //     }
        // });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            // Thêm lại cột major text nếu cần
            if (!Schema::hasColumn('students', 'major')) {
                $table->string('major')->nullable()->after('class_id');
            }

            // Gỡ FK và xoá cột major_id
            $table->dropForeign('fk_students_major');
            $table->dropColumn('major_id');
        });
    }
};
