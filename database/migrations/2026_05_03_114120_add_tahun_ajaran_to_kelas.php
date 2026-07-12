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
        // Cek dulu apakah kolom belum ada (aman untuk re-run / tim)
        if (!Schema::hasColumn('kelas', 'tahun_ajaran')) {
            Schema::table('kelas', function (Blueprint $table) {
                $table->string('tahun_ajaran', 9)
                        ->nullable()
                      ->after('semester'); // contoh: 2025/2026
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Cek dulu apakah kolom ada sebelum drop
        if (Schema::hasColumn('kelas', 'tahun_ajaran')) {
            Schema::table('kelas', function (Blueprint $table) {
                $table->dropColumn('tahun_ajaran');
            });
        }
    }
};