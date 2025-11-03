<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('classes', function (Blueprint $table) {
            $table->unsignedBigInteger('major_id')->nullable()->after('department_id');
            $table->foreign('major_id', 'fk_classes_major')
                ->references('id')->on('majors')
                ->nullOnDelete(); // tương đương onDelete('set null')
        });
    }

    public function down(): void
    {
        Schema::table('classes', function (Blueprint $table) {
            $table->dropForeign('fk_classes_major');
            $table->dropColumn('major_id');
        });
    }
};
