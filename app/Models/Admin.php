<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    // Nama tabel
    protected $table = 'admins';

    // Field yang boleh diisi
    protected $fillable = [
        'name',
        'email',
        'password'
    ];

    // Field yang disembunyikan saat JSON / array
    protected $hidden = [
        'password',
        'remember_token'
    ];

    // Casting otomatis
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
}