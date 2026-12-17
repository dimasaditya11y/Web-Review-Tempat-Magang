<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            // Ulasan terstruktur
            $table->text('work_culture')->nullable()->after('content');
            $table->text('workload')->nullable()->after('work_culture');
            $table->text('interview_process')->nullable()->after('workload');
            $table->text('benefits')->nullable()->after('interview_process');

            // Informasi Syarat & Kualifikasi Magang
            $table->string('position', 120)->nullable()->after('benefits');
            $table->enum('work_scheme', ['WFO', 'WFH', 'Hybrid'])->nullable()->after('position');
            $table->text('academic_requirements')->nullable()->after('work_scheme');
            $table->text('required_documents')->nullable()->after('academic_requirements');
            $table->text('hard_skills')->nullable()->after('required_documents');
            $table->text('selection_stages')->nullable()->after('hard_skills');

            // Bukti magang (JPG/PNG/PDF maks 2 MB)
            $table->string('proof_path')->nullable()->after('selection_stages');

            // Proses bisnis moderasi ulasan
            $table->enum('status', ['pending', 'approved', 'rejected'])
                ->default('pending')
                ->after('proof_path');
            $table->text('rejection_reason')->nullable()->after('status');
        });

        // Tandai ulasan yang sudah ada sebelumnya sebagai approved agar tetap tampil
        DB::table('reviews')->update(['status' => 'approved']);
    }

    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropColumn([
                'work_culture',
                'workload',
                'interview_process',
                'benefits',
                'position',
                'work_scheme',
                'academic_requirements',
                'required_documents',
                'hard_skills',
                'selection_stages',
                'proof_path',
                'status',
                'rejection_reason',
            ]);
        });
    }
};
