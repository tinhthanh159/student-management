<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_classes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('course_id');   // Học phần
            $table->unsignedBigInteger('teacher_id')->nullable(); // Giảng viên
            $table->unsignedBigInteger('class_id')->nullable();   // Lớp sinh viên

            $table->string('semester')->nullable(); // Học kỳ
            $table->string('academic_year')->nullable(); // Năm học
            $table->text('schedule')->nullable(); // Lịch học (thứ/tiết/phòng)

            $table->integer('max_students')->default(50);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();

            // 🔗 Khóa ngoại
            $table->foreign('course_id')->references('id')->on('courses')->onDelete('cascade');
            $table->foreign('teacher_id')->references('id')->on('teachers')->onDelete('set null');
            $table->foreign('class_id')->references('id')->on('classes')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_classes');
    }
};
