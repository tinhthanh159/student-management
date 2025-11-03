<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            // 1) Thêm cột class_id (tạm thời nullable để backfill dữ liệu cũ)
            $table->unsignedBigInteger('class_id')->nullable()->after('student_code');

            // 2) Tạo FK tới classes.id (xóa lớp -> set null cho student)
            $table->foreign('class_id', 'fk_students_class')
                  ->references('id')->on('classes')
                  ->nullOnDelete();
        });

        // 3) Backfill: nếu bạn đang lưu tên lớp ở cột "class", ánh xạ qua classes.name
        //    (chỉ chạy nếu có cột 'class' và có dữ liệu khớp tên lớp)
        DB::statement("
            UPDATE students s
            JOIN classes c ON c.name = s.class
            SET s.class_id = c.id
        ");

        // 4) (Tùy chọn) Nếu đã backfill xong và không cần giữ cột 'class' string nữa, drop nó:
        Schema::table('students', function (Blueprint $table) {
            if (Schema::hasColumn('students', 'class')) {
                $table->dropColumn('class');
            }
        });

        // 5) (Tùy chọn) Nếu muốn ràng buộc chặt hơn, có thể set NOT NULL sau khi chắc chắn class_id đã có đủ:
        // Schema::table('students', function (Blueprint $table) {
        //     $table->unsignedBigInteger('class_id')->nullable(false)->change();
        // });
    }

    public function down(): void
    {
        // Khôi phục cột 'class' text (nếu bạn đã drop ở up)
        Schema::table('students', function (Blueprint $table) {
            $table->string('class')->nullable()->after('student_code');
        });

        // Tháo FK + drop class_id
        Schema::table('students', function (Blueprint $table) {
            $table->dropForeign('fk_students_class');
            $table->dropColumn('class_id');
        });
    }
};
