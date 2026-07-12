@extends('adminlte::page')

@section('title', 'Dashboard Mahasiswa')

@section('css')
<style>
    :root {
        --primary-purple: #6f42c1;
        --secondary-purple: #a445b2;
        --bg-light: #f8f9fa;
        --text-dark: #1e293b;
    }

    /* Tampilan Kartu */
    .card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 30px rgba(111, 66, 193, 0.1);
    }

    /* STATS STYLING */
    .stat-box {
        display: flex;
        align-items: center;
        padding: 10px 5px;
    }

    .stat-icon {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        font-size: 22px;
        flex-shrink: 0;
    }

    /* Custom Icon Colors (Soft Gradients) */
    .icon-matakuliah { background: linear-gradient(135deg, #6f42c1, #a445b2); color: #fff; }
    .icon-tinggi { background: rgba(34, 197, 94, 0.15); color: #16a34a; }
    .icon-rendah { background: rgba(239, 68, 68, 0.15); color: #dc2626; }
    .icon-rata { background: rgba(59, 130, 246, 0.15); color: #2563eb; }

    /* TABLE STYLING */
    .table-custom-header thead th {
        background: #f1f5f9;
        color: #475569;
        text-transform: uppercase;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.5px;
        border: none;
        padding: 15px;
    }

    .table tbody td {
        vertical-align: middle;
        padding: 15px;
        color: #334155;
        border-bottom: 1px solid #f1f5f9;
    }

    .table-hover tbody tr:hover {
        background-color: #f8fafc;
    }

    /* GRADE BADGES (MODERN PILL) */
    .badge-grade {
        padding: 5px 12px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 12px;
        display: inline-block;
        min-width: 35px;
        text-align: center;
    }

    .grade-a { background: #dcfce7; color: #15803d; }
    .grade-b { background: #dbeafe; color: #1d4ed8; }
    .grade-c { background: #fef3c7; color: #b45309; }
    .grade-d { background: #fee2e2; color: #b91c1c; }
    .grade-e { background: #f1f5f9; color: #475569; }

    /* PROGRESS BAR MODERN */
    .progress {
        height: 8px;
        border-radius: 10px;
        background-color: #f1f5f9;
        margin-bottom: 0;
    }

    .progress-bar-purple { background: linear-gradient(90deg, #6f42c1, #a445b2); }

    /* DECORATION */
    .text-purple-gradient {
        background: linear-gradient(90deg, #6f42c1, #a445b2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-weight: 800;
    }
</style>
@stop

@section('content_header')
<div class="container-fluid pt-3">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="font-weight-bold" style="color: #1e293b;">
                Selamat Datang, {{ optional(auth()->user()->mahasiswa)->nama ?? auth()->user()->name }} 👋
            </h1>
            <p class="text-muted">Selamat datang di portal akademik Anda. Berikut adalah ringkasan nilai semester ini.</p>
        </div>
    </div>
</div>
@stop

@section('content')

<div class="container-fluid">
    {{-- Ringkasan Statistik --}}
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="card p-3">
                <div class="stat-box">
                    <div class="stat-icon icon-matakuliah">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <div>
                        <small class="text-muted font-weight-bold text-uppercase" style="font-size: 10px;">Mata Kuliah</small>
                        <h4 class="mb-0 font-weight-bold">{{ $totalKelas ?? 0 }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="card p-3">
                <div class="stat-box">
                    <div class="stat-icon icon-tinggi">
                        <i class="fas fa-award"></i>
                    </div>
                    <div>
                        <small class="text-muted font-weight-bold text-uppercase" style="font-size: 10px;">Nilai Tertinggi</small>
                        <h4 class="mb-0 font-weight-bold text-success">{{ $nilaiTertinggi ?? '-' }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="card p-3">
                <div class="stat-box">
                    <div class="stat-icon icon-rendah">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <div>
                        <small class="text-muted font-weight-bold text-uppercase" style="font-size: 10px;">Nilai Terendah</small>
                        <h4 class="mb-0 font-weight-bold text-danger">{{ $nilaiTerendah ?? '-' }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="card p-3">
                <div class="stat-box">
                    <div class="stat-icon icon-rata">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div>
                        <small class="text-muted font-weight-bold text-uppercase" style="font-size: 10px;">Rata-rata Nilai</small>
                        <h4 class="mb-0 font-weight-bold text-primary">{{ isset($rataRata) ? number_format($rataRata,2) : '-' }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Rincian Nilai --}}
    <div class="card mt-2">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 font-weight-bold text-dark">
                <i class="fas fa-list-alt mr-2 text-purple-gradient"></i>Rincian Nilai Mahasiswa.
            </h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-custom-header mb-0">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th>Mata Kuliah</th>
                            <th class="text-center">Kelas</th>
                            <th class="text-center">Tugas</th>
                            <th class="text-center">Kuis</th>
                            <th class="text-center">UTS</th>
                            <th class="text-center">UAS</th>
                            <th class="text-center">Nilai Akhir</th>
                            <th class="text-center">Nilai Huruf</th>
                            <th style="width:180px;">Persentase</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($nilai as $n)
                        <tr>
                            <td class="text-center text-muted font-weight-bold">{{ $loop->iteration }}</td>
                            <td>
                                <span class="font-weight-bold d-block text-dark">{{ optional($n->kelas->matakuliah)->nama_mk ?? '-' }}</span>
                                <small class="text-muted">{{ optional($n->kelas->matakuliah)->kode_mk ?? 'MK000' }}</small>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-light border">{{ $n->kelas->nama_kelas ?? '-' }}</span>
                            </td>
                            <td class="text-center">{{ $n->nilai_tugas ?? 0 }}</td>
                            <td class="text-center">{{ $n->nilai_kuis ?? 0 }}</td>
                            <td class="text-center">{{ $n->nilai_uts ?? 0 }}</td>
                            <td class="text-center">{{ $n->nilai_uas ?? 0 }}</td>
                            <td class="text-center">
                                <span class="h6 font-weight-bold {{ $n->nilai_akhir >= 85 ? 'text-success' : ($n->nilai_akhir < 60 ? 'text-danger' : 'text-dark') }}">
                                    {{ $n->nilai_akhir ?? 0 }}
                                </span>
                            </td>
                            <td class="text-center">
                                @switch($n->grade)
                                    @case('A') <span class="badge-grade grade-a">A</span> @break
                                    @case('B') <span class="badge-grade grade-b">B</span> @break
                                    @case('C') <span class="badge-grade grade-c">C</span> @break
                                    @case('D') <span class="badge-grade grade-d">D</span> @break
                                    @default   <span class="badge-grade grade-e">E</span>
                                @endswitch
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="progress w-100 mr-2">
                                        <div class="progress-bar {{ $n->nilai_akhir >= 80 ? 'bg-success' : ($n->nilai_akhir >= 60 ? 'progress-bar-purple' : 'bg-danger') }}"
                                                role="progressbar" 
                                                style="width: {{ $n->nilai_akhir }}%" 
                                                aria-valuenow="{{ $n->nilai_akhir }}" 
                                                aria-valuemin="0" 
                                                aria-valuemax="100">
                                        </div>
                                    </div>
                                    <small class="font-weight-bold">{{ $n->nilai_akhir }}%</small>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-5">
                                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80" class="mb-3 opacity-50">
                                <h6 class="text-muted">Data nilai belum tersedia untuk semester ini.</h6>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-top-0 py-3 text-right">
            <small class="text-muted">
                <i class="fas fa-info-circle mr-1"></i>
                    Data nilai akan diperbarui secara otomatis setelah proses penilaian selesai.
        </small>
        </div>
    </div>
</div>

@stop