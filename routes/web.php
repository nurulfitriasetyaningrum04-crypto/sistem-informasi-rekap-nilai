<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\RekapController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\ExportController;

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/', function () {
        return view('auth.pilih-login');
    });

    Route::get('/login', function () {
        return view('auth.pilih-login');
    })->name('login');

    // Login Admin
    Route::get('/login/admin', [AuthController::class, 'loginAdmin'])
        ->name('login.admin');

    Route::post('/login/admin', [AuthController::class, 'loginAdminProcess'])
        ->name('login.admin.process');

    // Login Dosen
    Route::get('/login/dosen', [AuthController::class, 'loginDosen'])
        ->name('login.dosen');

    Route::post('/login/dosen', [AuthController::class, 'loginDosenProcess'])
        ->name('login.dosen.process');

    // Login Mahasiswa
    Route::get('/login/mahasiswa', [AuthController::class, 'loginMahasiswa'])
        ->name('login.mahasiswa');

    Route::post('/login/mahasiswa', [AuthController::class, 'loginMahasiswaProcess'])
        ->name('login.mahasiswa.process');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','can:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])
        ->name('dashboard');

    Route::resource('mahasiswa', MahasiswaController::class);
    Route::resource('dosen', DosenController::class);
    Route::resource('matakuliah', MataKuliahController::class);
    Route::resource('kelas', KelasController::class);
    Route::resource('nilai', NilaiController::class);

    Route::get('/rekap', [RekapController::class, 'index'])
        ->name('rekap');

    Route::get('/rekap/cetak', [RekapController::class, 'cetak'])
        ->name('rekap.cetak');

    Route::get('/export/pdf', [RekapController::class, 'cetak'])
        ->name('export.pdf');

    Route::get('/export/excel', [ExportController::class,'exportExcel'])
        ->name('export.excel');
});


/*
|--------------------------------------------------------------------------
| DOSEN ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','can:dosen'])
    ->prefix('dosen')
    ->name('dosen.')
    ->group(function () {

    Route::get('/dashboard', [DosenController::class, 'dashboard'])
        ->name('dashboard');

    Route::get('/input-nilai', [DosenController::class, 'input'])
        ->name('input');

    Route::post('/simpan-nilai', [DosenController::class, 'simpan'])
        ->name('simpan');

    Route::get('/rekap-nilai', [DosenController::class, 'rekap'])
        ->name('rekap');

    Route::get('/nilai/{id}/edit', [DosenController::class, 'editNilai'])
        ->name('nilai.edit');

    Route::post('/kunci-nilai', [DosenController::class, 'kunci'])
        ->name('kunci');

    Route::post('/buka-nilai', [DosenController::class, 'bukaKunci'])
        ->name('buka');

    Route::get('/grafik-nilai', [DosenController::class, 'grafik'])
        ->name('grafik');

    /* ================= EXPORT DOSEN (FIX ERROR ROUTE NOT FOUND) ================= */

    Route::get('/export/excel', [ExportController::class,'exportExcelDosen'])
        ->name('export.excel');

    Route::get('/export/pdf', [ExportController::class,'exportPdfDosen'])
        ->name('export.pdf');
});


/*
|--------------------------------------------------------------------------
| MAHASISWA ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','can:mahasiswa'])
    ->prefix('mahasiswa')
    ->name('mahasiswa.')
    ->group(function () {

    Route::get('/dashboard', [MahasiswaController::class, 'dashboard'])
        ->name('dashboard');

    Route::get('/nilai', [MahasiswaController::class, 'nilai'])
        ->name('nilai');

    Route::get('/nilai/{kelas_id}', [MahasiswaController::class, 'nilaiDetail'])
        ->name('nilai.detail');

    Route::get('/khs/{semester?}', [MahasiswaController::class, 'khs'])
        ->name('khs');

    Route::get('/khs/pdf/{semester}', [MahasiswaController::class, 'exportPdf'])
        ->name('khs.pdf');

    Route::get('/profil', [MahasiswaController::class, 'profil'])
        ->name('profil');

    Route::get('/profil/edit/{id}', [MahasiswaController::class, 'editProfil'])
        ->name('editProfil');

    Route::post('/profil/update/{id}', [MahasiswaController::class, 'updateProfil'])
        ->name('updateProfil');
});
