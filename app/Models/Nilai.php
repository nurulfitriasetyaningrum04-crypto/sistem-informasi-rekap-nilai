<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    use HasFactory;

    protected $table = 'nilais';

    protected $fillable = [
        'mahasiswa_id',
        'kelas_id',
        'nilai_tugas',
        'nilai_kuis',
        'nilai_uts',
        'nilai_uas',
        'responsi1',
        'responsi2',
        'nilai_akhir',
        'grade',
        'status'
    ];

    /*
    |--------------------------------------------------------------------------
    | RELASI
    |--------------------------------------------------------------------------
    */

    // Relasi ke Mahasiswa
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_id');
    }

    // Relasi ke Kelas
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    // (OPSIONAL) Shortcut ke MataKuliah lewat Kelas
    public function matakuliah()
    {
        return $this->kelas ? $this->kelas->matakuliah : null;
    }
};