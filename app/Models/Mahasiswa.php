<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Mahasiswa extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database
     */
    protected $table = 'mahasiswas';

    /**
     * Field yang boleh diisi (mass assignable)
     */
    protected $fillable = [
        'nim',
        'nama',
        'prodi',
        'angkatan',
        'user_id',
        'dosen_wali_id'
    ];

    /*
    |--------------------------------------------------------------------------
    | RELASI
    |--------------------------------------------------------------------------
    */

    /**
     * Relasi ke User
     * 1 Mahasiswa dimiliki oleh 1 User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke Nilai
     * 1 Mahasiswa memiliki banyak Nilai
     */
    public function nilais()
    {
        return $this->hasMany(Nilai::class, 'mahasiswa_id');
    }

    /**
     * Relasi ke Kelas melalui tabel Nilai
     * Mahasiswa bisa mengikuti banyak Kelas
     */
    public function kelas()
    {
        return $this->belongsToMany(
            Kelas::class,
            'nilais',
            'mahasiswa_id',
            'kelas_id'
        );
    }

        /**
     * 🔥 RELASI DOSEN WALI
     * 1 Mahasiswa memiliki 1 Dosen Wali
     */
    public function dosenWali()
    {
        return $this->belongsTo(Dosen::class, 'dosen_wali_id');
    }
}