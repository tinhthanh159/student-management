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
            // Thêm cột class_id (tạm thời cho phép null để tránh lỗi khi có dữ liệu cũ)
            if (!Schema::hasColumn('students', 'class_id')) {
                $table->unsignedBigInteger('class_id')->nullable()->after('student_code');
            }
            // Tạo khóa ngoại liên kết tới bảng classes
            $table->foreign('class_id')
                ->references('id')->on('classes')
                ->nullOnDelete(); // Khi lớp bị xóa, set null cho student
        });

        // Nếu bạn từng có cột `class` dạng text (ví dụ CNTT01),
        // có thể backfill dữ liệu để map theo tên lớp:
        if (Schema::hasColumn('students', 'class')) {
            DB::statement("
                UPDATE students s
                JOIN classes c ON c.name = s.class
                SET s.class_id = c.id
            ");
        }

        // (Tùy chọn) Xóa cột cũ 'class' nếu đã di chuyển dữ liệu thành công:
        Schema::table('students', function (Blueprint $table) {
            if (Schema::hasColumn('students', 'class')) {
                $table->dropColumn('class');
            }
        });
    }

    public function down(): void
    {
        // Khôi phục cột class text nếu cần
        Schema::table('students', function (Blueprint $table) {
            $table->string('class')->nullable()->after('student_code');
        });

        // Gỡ khóa ngoại và cột class_id
        Schema::table('students', function (Blueprint $table) {
            $table->dropForeign(['class_id']);
            $table->dropColumn('class_id');
        });
    }
};
