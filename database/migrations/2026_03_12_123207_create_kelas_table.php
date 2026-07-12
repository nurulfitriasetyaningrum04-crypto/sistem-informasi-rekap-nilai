<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kelas', 50);
            $table->foreignId('mata_kuliah_id')
                    ->constrained('mata_kuliahs')
                    ->cascadeOnDelete();
            $table->foreignId('dosen_id')
                    ->constrained('dosens')
                    ->cascadeOnDelete();
            $table->integer('semester')->default(1); // <-- kolom semester ditambahkan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};