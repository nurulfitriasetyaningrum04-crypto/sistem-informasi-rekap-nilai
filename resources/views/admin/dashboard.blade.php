@extends('adminlte::page')

@section('title', 'Dashboard Admin')

@section('content_header')
<div class="container-fluid">
    <div class="row mb-2">
        <div class="col-sm-12">
            <h1 class="fw-bold text-dark" style="letter-spacing: -0.5px;">Dashboard Utama</h1>
            <p class="text-muted">Selamat datang kembali! Berikut ringkasan data akademik Universitas Amikom Yogyakarta.</p>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
    :root {
        --amikom-purple: #4b0082;
        --amikom-gradient: linear-gradient(135deg, #4b0082, #6a1b9a);
        --soft-bg: #f4f6f9;
    }

    /* General Styling */
    body {
        background-color: var(--soft-bg);
    }

    /* Stat Cards Styling */
    .card-stat {
        border-radius: 16px;
        border: none;
        background: #ffffff;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
    }

    .card-stat:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.08);
    }

    .icon-shape {
        width: 64px;
        height: 64px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        font-size: 24px;
        margin-right: 15px;
    }

    /* Colors for Shapes */
    .bg-soft-purple { background: rgba(75, 0, 130, 0.1); color: var(--amikom-purple); }
    .bg-soft-blue { background: rgba(0, 123, 255, 0.1); color: #007bff; }
    .bg-soft-orange { background: rgba(255, 152, 0, 0.1); color: #ff9800; }
    .bg-soft-red { background: rgba(233, 30, 99, 0.1); color: #e91e63; }

    .stat-val {
        font-size: 28px;
        font-weight: 800;
        line-height: 1.2;
        color: #2d3436;
    }

    .stat-label {
        font-size: 13px;
        color: #636e72;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 600;
    }

    /* Table Section Styling */
    .section-card {
        border-radius: 16px;
        border: none;
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    }

    .section-header-custom {
        background: var(--amikom-gradient);
        color: white;
        padding: 22px 25px;
        border-top-left-radius: 16px;
        border-top-right-radius: 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .section-header-custom h5{
        font-size:1.3rem;
        font-weight:700;
    }

    .update-badge{
        background:#fff;
        color:#2d3436;
        font-size:15px;
        font-weight:700;
        padding:10px 18px;
        border-radius:12px;
        box-shadow:0 3px 10px rgba(0,0,0,.08);
    }

    .update-badge i{
        color: #6a1b9a;
        margin-right:8px;
    }

    .table thead th {
        background-color: #f8f9fa;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 1px;
        border-top: none;
        color: #636e72;
        padding: 15px;
    }

    .table td {
        padding: 15px;
        vertical-align: middle;
        color: #2d3436;
        border-bottom: 1px solid #f1f2f6;
    }

    .badge-pill-custom {
        padding: 6px 14px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 11px;
    }

    /* Custom Scrollbar for Table */
    .table-responsive::-webkit-scrollbar {
        height: 6px;
    }
    .table-responsive::-webkit-scrollbar-thumb {
        background: #dfe6e9;
        border-radius: 10px;
    }
</style>
@stop

@section('content')

<div class="container-fluid">
    <!-- Stat Cards Row -->
    <div class="row">
        <!-- Mahasiswa -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card card-stat shadow-sm">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="icon-shape bg-soft-purple">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div>
                        <div class="stat-val">{{ number_format($mahasiswa ?? 0) }}</div>
                        <div class="stat-label">Total Mahasiswa</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dosen -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card card-stat shadow-sm">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="icon-shape bg-soft-blue">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <div>
                        <div class="stat-val">{{ number_format($dosen ?? 0) }}</div>
                        <div class="stat-label">Dosen Aktif</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mata Kuliah -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card card-stat shadow-sm">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="icon-shape bg-soft-orange">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <div>
                        <div class="stat-val">{{ number_format($matakuliah ?? 0) }}</div>
                        <div class="stat-label">Mata Kuliah</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kelas -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card card-stat shadow-sm">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="icon-shape bg-soft-red">
                        <i class="fas fa-university"></i>
                    </div>
                    <div>
                        <div class="stat-val">{{ number_format($kelas ?? 0) }}</div>
                        <div class="stat-label">Ruang Kelas</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Rekap Table Section -->
    <div class="row mt-2">
        <div class="col-12">
            <div class="card section-card">
                <div class="section-header-custom">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-chart-pie mr-3" style="font-size: 20px;"></i>
                        <h5 class="mb-0 fw-bold">Rekapitulasi Per Program Studi</h5>
                    </div>
                    <div class="update-badge">
                        <i class="fas fa-calendar-alt"></i>
                        Update: {{ now()->translatedFormat('d F Y') }}
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 80px;">ID</th>
                                    <th>Program Studi</th>
                                    <th class="text-center">Total Mahasiswa</th>
                                    <th class="text-center">Rata-rata IPK</th>
                                    <th class="text-center">Status Data</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rekap as $index => $r)
                                <tr>
                                    <td class="text-center text-muted">#{{ $index + 1 }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="mr-3 bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                                <i class="fas fa-graduation-cap text-muted" style="font-size: 12px;"></i>
                                            </div>
                                            <span class="fw-bold">{{ $r->prodi }}</span>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-light border px-3 py-2" style="border-radius: 8px;">
                                            {{ $r->jumlah_mahasiswa }} Orang
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        @if($r->rata_ipk > 0)

                                            @php
                                                if ($r->rata_ipk >= 3.50) {
                                                    $warna = 'bg-success';
                                                } elseif ($r->rata_ipk >= 3.00) {
                                                    $warna = 'bg-primary';
                                                } elseif ($r->rata_ipk >= 2.50) {
                                                    $warna = 'bg-warning';
                                                } else {
                                                    $warna = 'bg-danger';
                                                }
                                            @endphp

                                            <div class="d-flex align-items-center justify-content-center">
                                                <div class="progress progress-xs mr-2" style="width:60px;">
                                                    <div class="progress-bar {{ $warna }}"
                                                        style="width: {{ min(($r->rata_ipk/4)*100,100) }}%">
                                                    </div>
                                                </div>

                                                <span class="fw-bold">{{ number_format($r->rata_ipk,2) }}</span>
                                            </div>

                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($r->rata_ipk)
                                            <span class="badge bg-success badge-pill-custom">
                                                <i class="fas fa-check-circle mr-1"></i> Terverifikasi
                                            </span>
                                        @else
                                            <span class="badge bg-light text-muted badge-pill-custom">
                                                <i class="fas fa-clock mr-1"></i> Menunggu Nilai
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80" class="mb-3 opacity-25">
                                        <p class="text-muted">Belum ada data rekapitulasi yang tersedia saat ini.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="card-footer bg-white border-top-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted small"><i class="fas fa-info-circle mr-1"></i> Data diperbarui secara real-time.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@stop