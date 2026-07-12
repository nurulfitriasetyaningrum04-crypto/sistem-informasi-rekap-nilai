@extends('adminlte::page')

@section('title', 'Detail Nilai')

@section('css')
<style>
    /* Main Container Styling */
    .detail-container {
        max-width: 1000px;
        margin: 0 auto;
    }

    /* Card Styling */
    .card-detail {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.06);
        background: #fff;
        overflow: hidden;
    }

    /* Header with subtle pattern or clean gradient */
    .detail-header {
        background: linear-gradient(135deg, #0062ff, #00a2ff);
        padding: 40px 35px;
        color: white;
        position: relative;
    }

    .detail-header::after {
        content: "";
        position: absolute;
        top: 0; right: 0;
        width: 150px; height: 150px;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
        border-radius: 50%;
        transform: translate(30%, -30%);
    }

    /* Info Grid Styling */
    .detail-body {
        padding: 35px;
    }

    .section-title {
        font-size: 14px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #94a3b8;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
    }

    .section-title i {
        margin-right: 10px;
        color: #0062ff;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 15px;
        margin-bottom: 40px;
    }

    .info-item {
        padding: 20px;
        border-radius: 16px;
        background: #ffffff;
        border: 1px solid #f1f5f9;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        flex-direction: column;
    }

    .info-item:hover {
        background: #f8fafc;
        border-color: #0062ff;
        transform: translateY(-4px);
        box-shadow: 0 8px 15px rgba(0, 98, 255, 0.05);
    }

    .info-label {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        margin-bottom: 8px;
    }

    .info-value {
        font-size: 22px;
        font-weight: 800;
        color: #1e293b;
    }

    /* Summary Section */
    .summary-card {
        background: #f0f7ff;
        border-radius: 20px;
        padding: 30px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        border: 1px solid #dbeafe;
    }

    .score-display {
        display: flex;
        align-items: center;
    }

    .score-circle {
        width: 80px;
        height: 80px;
        background: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 20px;
        border: 4px solid #0062ff;
        box-shadow: 0 4px 15px rgba(0, 98, 255, 0.1);
    }

    .score-text {
        font-size: 28px;
        font-weight: 900;
        color: #0062ff;
    }

    .grade-badge-large {
        background: #0062ff;
        color: #fff;
        padding: 10px 25px;
        border-radius: 12px;
        font-size: 24px;
        font-weight: 900;
        box-shadow: 0 4px 12px rgba(0, 98, 255, 0.2);
    }

    /* Buttons */
    .btn-back {
        border-radius: 12px;
        padding: 10px 24px;
        font-weight: 700;
        border: 2px solid #e2e8f0;
        color: #64748b;
        transition: 0.3s;
    }

    .btn-back:hover {
        background: #f1f5f9;
        color: #1e293b;
        border-color: #cbd5e1;
    }

    /* Text Helpers */
    .text-blue-gradient {
        background: linear-gradient(135deg, #0062ff, #00d2ff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
</style>
@stop

@section('content_header')
<div class="detail-container">
    <div class="d-flex align-items-center justify-content-between py-3">
        <div>
            <h1 class="font-weight-bold text-dark mb-0">Detail Nilai</h1>
            <p class="text-muted">Menampilkan rincian komponen penilaian mahasiswa.</p>
        </div>
        <a href="javascript:history.back()" class="btn btn-back bg-white">
            <i class="fas fa-chevron-left mr-2"></i> Kembali
        </a>
    </div>
</div>
@stop

@section('content')
<div class="detail-container pb-5">
    <div class="card-detail">
        {{-- HEADER --}}
        <div class="detail-header">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <h2 class="font-weight-bold mb-2">{{ $kelas->matakuliah->nama_mk ?? 'Mata Kuliah Tidak Diketahui' }}</h2>
                    <div class="d-flex align-items-center">
                        <span class="badge badge-light px-3 py-2 mr-2" style="border-radius: 10px; font-weight: 700; color: #0062ff;">
                            <i class="fas fa-code mr-1"></i> {{ $kelas->matakuliah->kode_mk ?? '-' }}
                        </span>
                        <span class="text-white-50 mx-2">|</span>
                        <span class="text-white font-weight-bold">Kelas: {{ $kelas->nama_kelas ?? '-' }}</span>
                    </div>
                </div>
                <div class="col-md-5 text-md-right mt-4 mt-md-0">
                    <div class="p-3 d-inline-block" style="background: rgba(255,255,255,0.1); border-radius: 15px; backdrop-filter: blur(5px);">
                        <small class="d-block text-white-50 font-weight-bold text-uppercase" style="font-size: 10px;">Periode Akademik</small>
                        <span class="h5 font-weight-bold mb-0">
    {{ $semesterText }}
</span>
                    </div>
                </div>
            </div>
        </div>
        
        {{-- BODY --}}
        <div class="detail-body">
            <div class="section-title">
                <i class="fas fa-list-ul"></i> Komponen Penilaian
            </div>
            
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Tugas</span>
                    <span class="info-value">{{ number_format($nilai->nilai_tugas ?? 0, 0) }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Kuis</span>
                    <span class="info-value">{{ $nilai->nilai_kuis ?? 0 }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Responsi 1</span>
                    <span class="info-value">{{ $nilai->responsi1 ?? 0 }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Responsi 2</span>
                    <span class="info-value">{{ $nilai->responsi2 ?? 0 }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">UTS</span>
                    <span class="info-value">{{ $nilai->nilai_uts ?? 0 }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">UAS</span>
                    <span class="info-value">{{ $nilai->nilai_uas ?? 0 }}</span>
                </div>
            </div>

            <div class="section-title">
                <i class="fas fa-chart-bar"></i> Ringkasan Akhir
            </div>

            <div class="summary-card">
                <div class="score-display">
                    <div class="score-circle">
                        <span class="score-text">{{ number_format($nilai->nilai_akhir ?? 0, 2) }}</span>
                    </div>
                    <div>
                        <h5 class="font-weight-bold text-dark mb-1">Nilai Akhir</h5>
                        <p class="text-muted small mb-0">Hasil perhitungan dari seluruh komponen penilaian.</p>
                    </div>
                </div>

                <div class="d-flex align-items-center mt-4 mt-lg-0">
                    <div class="text-right mr-4 d-none d-sm-block">
                        <h5 class="font-weight-bold text-dark mb-1">Nilai Huruf</h5>
                        <p class="text-muted small mb-0">Sesuai ketentuan akademik</p>
                    </div>
                    <div class="grade-badge-large">
                        {{ $nilai->grade ?? '-' }}
                    </div>
                </div>
            </div>
        </div>

        {{-- FOOTER --}}
        <div class="card-footer bg-light border-0 py-4 px-4">
            <div class="row align-items-center">
                <div class="col-sm-8">
                    <p class="small text-muted mb-0">
                        <i class="fas fa-shield-alt text-success mr-2"></i>
                        Data nilai ini bersifat resmi. Apabila terdapat ketidaksesuaian, silakan menghubungi dosen pengampu atau bagian akademik paling lambat 7 (tujuh) hari setelah nilai dipublikasikan.
                    </p>
                </div>
                <div class="col-sm-4 text-sm-right mt-3 mt-sm-0">
                    <button class="btn btn-sm btn-outline-primary" onclick="window.print()">
                        <i class="fas fa-print mr-1"></i> Cetak Nilai
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@stop