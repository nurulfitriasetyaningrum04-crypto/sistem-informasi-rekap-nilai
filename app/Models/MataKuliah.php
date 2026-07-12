<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MataKuliah extends Model
{
    use HasFactory;

    protected $table = 'mata_kuliahs';

    public $timestamps = true;
    protected $fillable = [
        'kode_mk',
        'nama_mk',
        'sks'
    ];

    /*
    |--------------------------------------------------------------------------
    | RELASI
    |--------------------------------------------------------------------------
    */

    // Mata kuliah memiliki banyak kelas
    public function kelas()
    {
        return $this->hasMany(Kelas::class, 'mata_kuliah_id', 'id');
    }
}