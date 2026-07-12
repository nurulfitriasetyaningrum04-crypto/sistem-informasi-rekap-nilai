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
        Schema::create('mahasiswas', function (Blueprint $table) {
            $table->id();                        // Primary key
            $table->string('nim')->unique();     // NIM unik
            $table->string('nama');              // Nama mahasiswa
            $table->string('prodi');             // Program studi
            $table->string('angkatan', 4);       // Tahun angkatan (4 digit)
            $table->timestamps();                // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mahasiswas');
    }
};