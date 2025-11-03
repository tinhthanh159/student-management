<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('majors', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Tên ngành
            $table->string('code')->unique(); // Mã ngành
            $table->text('description')->nullable(); // Mô tả ngành
            $table->unsignedBigInteger('department_id'); // Khóa ngoại: Khoa
            $table->string('head_of_major')->nullable(); // Trưởng ngành
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();

            // Ràng buộc khóa ngoại
            $table->foreign('department_id')
                  ->references('id')
                  ->on('departments')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('majors');
    }
};
