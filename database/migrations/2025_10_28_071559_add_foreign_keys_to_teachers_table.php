<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            // Thêm cột FK (nullable để backfill dữ liệu cũ)
            $table->unsignedBigInteger('department_id')->nullable()->after('nationality');
            $table->unsignedBigInteger('class_id')->nullable()->after('department_id');

            // Tạo khóa ngoại
            $table->foreign('department_id', 'fk_teachers_department')
                ->references('id')->on('departments')
                ->nullOnDelete();

            $table->foreign('class_id', 'fk_teachers_class')
                ->references('id')->on('classes')
                ->nullOnDelete();
        });

        // Backfill: map từ cột text cũ sang id nếu trùng tên
        // teachers.department  -> departments.name
        // teachers.class_assigned -> classes.name
        DB::statement("
            UPDATE teachers t
            LEFT JOIN departments d ON d.name = t.department
            SET t.department_id = d.id
        ");

        DB::statement("
            UPDATE teachers t
            LEFT JOIN classes c ON c.name = t.class_assigned
            SET t.class_id = c.id
        ");

        // (Khuyến nghị) Xóa cột text cũ để tránh nhập nhằng
        Schema::table('teachers', function (Blueprint $table) {
            if (Schema::hasColumn('teachers', 'department')) {
                $table->dropColumn('department');
            }
            if (Schema::hasColumn('teachers', 'class_assigned')) {
                $table->dropColumn('class_assigned');
            }
        });
    }

    public function down(): void
    {
        // Khôi phục 2 cột text cũ
        Schema::table('teachers', function (Blueprint $table) {
            $table->string('department')->nullable()->after('nationality');
            $table->string('class_assigned')->nullable()->after('department');
        });

        // Backfill ngược (id -> name) nếu cần
        DB::statement("
            UPDATE teachers t
            LEFT JOIN departments d ON d.id = t.department_id
            SET t.department = d.name
        ");
        DB::statement("
            UPDATE teachers t
            LEFT JOIN classes c ON c.id = t.class_id
            SET t.class_assigned = c.name
        ");

        // Bỏ khóa ngoại & cột id
        Schema::table('teachers', function (Blueprint $table) {
            $table->dropForeign('fk_teachers_department');
            $table->dropForeign('fk_teachers_class');

            $table->dropColumn(['department_id', 'class_id']);
        });
    }
};
