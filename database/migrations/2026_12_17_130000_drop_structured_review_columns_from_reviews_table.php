<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropColumn([
                'work_culture',
                'workload',
                'interview_process',
                'benefits',
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->text('work_culture')->nullable()->after('content');
            $table->text('workload')->nullable()->after('work_culture');
            $table->text('interview_process')->nullable()->after('workload');
            $table->text('benefits')->nullable()->after('interview_process');
        });
    }
};
