<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            // Thêm khóa ngoại tới bảng majors
            $table->unsignedBigInteger('major_id')->nullable()->after('credits');

            $table->foreign('major_id')
                ->references('id')->on('majors')
                ->nullOnDelete(); // Nếu xóa ngành -> set null cho course
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            // Xóa ràng buộc và cột khi rollback
            $table->dropForeign(['major_id']);
            $table->dropColumn('major_id');
        });
    }
};
