<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('nilais', function (Blueprint $table) {
            $table->id();

            // RELASI MAHASISWA
            $table->foreignId('mahasiswa_id')
                ->constrained('mahasiswas')
                ->cascadeOnDelete();

            // RELASI KELAS
            $table->foreignId('kelas_id')
                ->constrained('kelas')
                ->cascadeOnDelete();

            // =========================
            // KOMPONEN NILAI
            // =========================
            $table->float('nilai_tugas')->default(0);
            $table->float('nilai_kuis')->nullable()->default(0);
            $table->float('nilai_responsi1')->nullable()->default(0);
            $table->float('nilai_responsi2')->nullable()->default(0);
            $table->float('nilai_uts')->default(0);
            $table->float('nilai_uas')->default(0);

            // NILAI AKHIR
            $table->float('nilai_akhir')->default(0);

            // GRADE
            $table->string('grade', 2)->nullable();

            // =========================
            // INFO TAMBAHAN (OPSIONAL TAPI PROFESIONAL)
            // =========================
            $table->string('semester')->nullable(); // Genap / Ganjil
            $table->string('tahun_ajaran')->nullable(); // 2023/2024

            $table->timestamps();

            // =========================
            // UNIQUE CONSTRAINT
            // =========================
            $table->unique(['mahasiswa_id', 'kelas_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilais');
    }
};