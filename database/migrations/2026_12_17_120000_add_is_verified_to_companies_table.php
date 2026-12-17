<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->boolean('is_verified')->default(false)->after('description');
        });

        // Tandai data perusahaan yang sudah ada sebelumnya sebagai terverifikasi
        DB::table('companies')->update(['is_verified' => true]);
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn('is_verified');
        });
    }
};
