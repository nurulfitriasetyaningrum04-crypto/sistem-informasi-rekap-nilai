<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Dosen extends Model
{
    use HasFactory;

    // Nama tabel
    protected $table = 'dosens';

    // Field yang boleh diisi
    protected $fillable = [
        'nip',
        'nama',
        'prodi'
    ];

    /*
    |--------------------------------------------------------------------------
    | RELASI
    |--------------------------------------------------------------------------
    */

    // 1 Dosen memiliki banyak Kelas
    public function kelas()
    {
        return $this->hasMany(Kelas::class, 'dosen_id');
    }

    // 1 Dosen memiliki banyak Nilai melalui Kelas
    public function nilais()
    {
        return $this->hasManyThrough(
            Nilai::class,   // Model tujuan
            Kelas::class,   // Model perantara
            'dosen_id',     // Foreign key di tabel kelas
            'kelas_id',     // Foreign key di tabel nilai
            'id',           // Primary key di dosen
            'id'            // Primary key di kelas
        );
    }

        // 🔥 DOSEN WALI → punya banyak mahasiswa
    public function mahasiswas()
    {
        return $this->hasMany(Mahasiswa::class, 'dosen_wali_id');
    }
}