<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('grades', function (Blueprint $table) {
            // thêm cột điểm hệ 4 (4.00, 3.75,...)
            if (!Schema::hasColumn('grades', 'gpa_4')) {
                $table->decimal('gpa_4', 3, 2)->nullable()->after('total_score')
                      ->comment('Điểm quy đổi theo thang 4');
            }
        });
    }

    public function down(): void
    {
        Schema::table('grades', function (Blueprint $table) {
            if (Schema::hasColumn('grades', 'gpa_4')) {
                $table->dropColumn('gpa_4');
            }
        });
    }
};
