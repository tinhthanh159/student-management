<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('course_class_id');

            $table->enum('status', ['enrolled', 'dropped', 'completed'])
                  ->default('enrolled');
            $table->timestamp('enrolled_at')->nullable();
            $table->timestamps();

            // 🔗 Khóa ngoại
            $table->foreign('student_id')->references('id')->on('students')->cascadeOnDelete();
            $table->foreign('course_class_id')->references('id')->on('course_classes')->cascadeOnDelete();

            // 🔒 Không cho ghi danh trùng
            $table->unique(['student_id', 'course_class_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
