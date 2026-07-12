@extends('adminlte::page')

@section('title', 'Dashboard Dosen')

@section('css')
<style>
    :root {
        --bg-main: #f4f6f9;
        --card-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        --card-shadow-hover: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
        /* Refined Pastel Palette */
        --p-blue: #e0f2fe; --p-blue-text: #0369a1;
        --p-green: #dcfce7; --p-green-text: #15803d;
        --p-yellow: #fef9c3; --p-yellow-text: #a16207;
        --p-red: #fee2e2; --p-red-text: #b91c1c;
    }

    body {
        background-color: var(--bg-main) !important;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    }

    /* Small Box Enhancements */
    .small-box {
        border-radius: 12px;
        overflow: hidden;
        border: none;
        box-shadow: var(--card-shadow);
        transition: all 0.3s ease;
    }

    .small-box:hover {
        transform: translateY(-5px);
        box-shadow: var(--card-shadow-hover);
    }

    .small-box .inner { padding: 20px; }
    .small-box h3 { font-weight: 800; font-size: 2.2rem; margin-bottom: 5px; }
    .small-box p { font-weight: 600; opacity: 0.9; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.5px; }
    
    .small-box .icon {
        top: 15px;
        right: 20px;
        font-size: 50px;
        color: rgba(0,0,0,0.05);
        transition: 0.3s;
    }
    .small-box:hover .icon { color: rgba(0,0,0,0.1); transform: scale(1.1); }

    /* Custom Pastel Classes */
    .bg-pastel-blue { background-color: var(--p-blue) !important; color: var(--p-blue-text) !important; }
    .bg-pastel-green { background-color: var(--p-green) !important; color: var(--p-green-text) !important; }
    .bg-pastel-yellow { background-color: var(--p-yellow) !important; color: var(--p-yellow-text) !important; }
    .bg-pastel-red { background-color: var(--p-red) !important; color: var(--p-red-text) !important; }

    /* Info Box Modern */
    .card {
        border-radius: 12px;
        border: none;
        box-shadow: var(--card-shadow);
    }

    .info-box-modern {
        background: #ffffff;
        border-radius: 12px;
        padding: 24px;
        height: 100%;
        border: 1px solid #edf2f7;
    }

    .icon-circle {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        margin-right: 16px;
        flex-shrink: 0;
    }

    .list-item-custom {
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 10px;
        transition: 0.2s;
    }

    .list-item-custom:hover {
        background-color: #f8fafc;
        transform: translateX(5px);
    }

    .guide-item {
        padding: 10px 0;
        border-bottom: 1px hidden #eee;
        display: flex;
        align-items: center;
    }

    .guide-item i {
        width: 30px;
        text-align: center;
    }

    .section-title {
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
    }

    .section-title::before {
        content: "";
        width: 4px;
        height: 20px;
        background: #6f42c1;
        margin-right: 10px;
        border-radius: 2px;
    }
</style>
@stop

@section('content_header')
<div class="d-flex align-items-center justify-content-between">
    <div>
        <h1 class="font-weight-bold" style="color: #1e293b;">Dashboard Dosen</h1>
        <p class="text-muted">Selamat datang kembali, mari kelola data akademik hari ini.</p>
    </div>
</div>
@stop

@section('content')

{{-- STATISTIK UTAMA --}}
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-pastel-blue">
            <div class="inner">
                <h3>{{ $jumlahMahasiswa ?? 0 }}</h3>
                <p>Mahasiswa</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-graduate"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-pastel-green">
            <div class="inner">
                <h3>{{ $jumlahMatakuliah ?? 0 }}</h3>
                <p>Mata Kuliah</p>
            </div>
            <div class="icon">
                <i class="fas fa-book"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-pastel-yellow">
            <div class="inner">
                <h3>{{ $jumlahNilai ?? 0 }}</h3>
                <p>Data Nilai</p>
            </div>
            <div class="icon">
                <i class="fas fa-chart-bar"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-pastel-red">
            <div class="inner">
                <h3>{{ $jumlahKelas ?? 0 }}</h3>
                <p>Kelas</p>
            </div>
            <div class="icon">
                <i class="fas fa-chalkboard-teacher"></i>
            </div>
        </div>
    </div>
</div>

{{-- DETAIL INFORMASI --}}
<div class="row mt-2">
    {{-- STATUS SISTEM --}}
    <div class="col-md-7 mb-4">
        <div class="info-box-modern shadow-sm">
            <h5 class="section-title">Status Sistem</h5>
            <div class="row">
                <div class="col-sm-6">
                    <div class="list-item-custom d-flex align-items-center">
                        <div class="icon-circle bg-pastel-blue">
                            <i class="fas fa-database"></i>
                        </div>
                        <div>
                            <span class="d-block font-weight-bold text-dark">{{ $jumlahNilai ?? 0 }}</span>
                            <small class="text-muted">Nilai yang Telah Dimasukkan</small>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="list-item-custom d-flex align-items-center">
                        <div class="icon-circle bg-pastel-green">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div>
                            <span class="d-block font-weight-bold text-dark">Aktif</span>
                            <small class="text-muted">Status Sistem</small>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="list-item-custom d-flex align-items-center">
                        <div class="icon-circle bg-pastel-yellow">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <span class="d-block font-weight-bold text-dark">{{ date('H:i') }}</span>
                            <small class="text-muted">Terakhir Diperbarui</small>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="list-item-custom d-flex align-items-center">
                        <div class="icon-circle bg-pastel-red">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div>
                            <span class="d-block font-weight-bold text-dark">Aman</span>
                            <small class="text-muted">Keamanan Data</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- PANDUAN CEPAT --}}
    <div class="col-md-5 mb-4">
        <div class="info-box-modern shadow-sm">
            <h5 class="section-title">Menu Cepat</h5>
            <div class="px-2">
                <div class="guide-item mb-3">
                    <div class="icon-circle bg-light mr-3" style="width: 40px; height: 40px;">
                        <i class="fas fa-file-signature text-primary"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 font-weight-bold">Masukkan Nilai</h6>
                        <small class="text-muted">Masukkan nilai mahasiswa.</small>
                    </div>
                    <i class="fas fa-chevron-right ml-auto text-muted small"></i>
                </div>

                <div class="guide-item mb-3">
                    <div class="icon-circle bg-light mr-3" style="width: 40px; height: 40px;">
                        <i class="fas fa-table text-success"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 font-weight-bold">Rekap Nilai</h6>
                        <small class="text-muted">Lihat atau unduh rekap nilai mahasiswa.</small>
                    </div>
                    <i class="fas fa-chevron-right ml-auto text-muted small"></i>
                </div>

                <div class="guide-item">
                    <div class="icon-circle bg-light mr-3" style="width: 40px; height: 40px;">
                        <i class="fas fa-chart-pie text-info"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 font-weight-bold">Analisis Nilai</h6>
                        <small class="text-muted">Lihat statistik nilai mahasiswa.</small>
                    </div>
                    <i class="fas fa-chevron-right ml-auto text-muted small"></i>
                </div>
            </div>
        </div>
    </div>
</div>

@stop