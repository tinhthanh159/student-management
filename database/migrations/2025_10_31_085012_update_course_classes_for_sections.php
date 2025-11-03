<?php

// database/migrations/2025_10_xx_xxxxxx_update_course_classes_for_sections.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('course_classes', function (Blueprint $table) {
            // Thêm mã/tên lớp học phần
            $table->string('section_code')->unique()->after('id');
            $table->string('section_name')->nullable()->after('section_code');

            // Nếu hiện tại đang có FK tới classes -> drop FK + cột
            if (Schema::hasColumn('course_classes', 'class_id')) {
                // Tên ràng buộc có thể khác nhau tùy DB, an toàn là `dropForeign` theo cột
                $table->dropForeign(['class_id']);
                $table->dropColumn('class_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('course_classes', function (Blueprint $table) {
            // Rollback
            if (Schema::hasColumn('course_classes', 'section_name')) {
                $table->dropColumn('section_name');
            }
            if (Schema::hasColumn('course_classes', 'section_code')) {
                $table->dropUnique(['section_code']);
                $table->dropColumn('section_code');
            }

            // (Tuỳ chọn) khôi phục lại class_id nếu cần
            // $table->unsignedBigInteger('class_id')->nullable();
            // $table->foreign('class_id')->references('id')->on('classes')->nullOnDelete();
        });
    }
};
