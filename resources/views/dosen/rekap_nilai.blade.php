@extends('adminlte::page')

@section('title', 'Rekap Nilai Mahasiswa')

@section('css')
<style>
    :root {
        --primary: #6f42c1;
        --primary-light: #f3e8ff;
        --primary-dark: #5a32a3;
        --slate-50: #f8fafc;
        --slate-100: #f1f5f9;
        --slate-200: #e2e8f0;
        --slate-300: #cbd5e1;
        --slate-500: #64748b;
        --slate-700: #334155;
        --slate-800: #1e293b;
        
        /* Grade Colors */
        --grade-a-bg: #dcfce7; --grade-a-text: #166534;
        --grade-b-bg: #dbeafe; --grade-b-text: #1e40af;
        --grade-c-bg: #fef9c3; --grade-c-text: #854d0e;
        --grade-d-bg: #fee2e2; --grade-d-text: #991b1b;
        --grade-e-bg: #f1f5f9; --grade-e-text: #475569;
    }

    body {
        background-color: var(--slate-50) !important;
        font-family: 'Plus Jakarta Sans', -apple-system, sans-serif;
    }

    /* Summary Dashboard */
    .summary-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 24px;
        border: none;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        transition: transform 0.3s ease;
        border-left: 4px solid var(--primary);
    }

    .summary-card:hover {
        transform: translateY(-5px);
    }

    .summary-card h4 {
        font-weight: 800;
        color: var(--slate-800);
        margin: 0;
        font-size: 1.5rem;
    }

    .summary-card small {
        color: var(--slate-500);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Modern Card Layout */
    .card-modern {
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
        background: #ffffff;
        overflow: hidden;
        margin-top: 2rem;
    }

    .card-modern-header {
        background: #fff;
        padding: 25px 30px;
        border-bottom: 1px solid var(--slate-100);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    /* Table Styling */
    .table-modern thead th {
        background-color: var(--slate-50);
        color: var(--slate-700);
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        border: none;
        padding: 15px;
        text-align: center;
    }

    .table-modern tbody td {
        padding: 18px 15px;
        vertical-align: middle;
        color: var(--slate-700);
        border-bottom: 1px solid var(--slate-100);
        font-size: 0.9rem;
    }

    .table-modern tbody tr:hover {
        background-color: var(--primary-light);
    }

    /* Badges */
    .badge-grade {
        width: 35px;
        height: 35px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-weight: 800;
        font-size: 0.9rem;
    }

    .grade-a { background: var(--grade-a-bg); color: var(--grade-a-text); }
    .grade-b { background: var(--grade-b-bg); color: var(--grade-b-text); }
    .grade-c { background: var(--grade-c-bg); color: var(--grade-c-text); }
    .grade-d { background: var(--grade-d-bg); color: var(--grade-d-text); }
    .grade-e { background: var(--grade-e-bg); color: var(--grade-e-text); }

    .status-pill {
        padding: 6px 12px;
        border-radius: 30px;
        font-size: 0.75rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .status-locked { background: var(--grade-a-bg); color: var(--grade-a-text); }
    .status-open { background: var(--grade-c-bg); color: var(--grade-c-text); }

    /* Buttons */
    .btn-modern {
        border-radius: 12px;
        padding: 10px 20px;
        font-weight: 700;
        font-size: 0.85rem;
        transition: all 0.2s ease;
        border: none;
    }

    .btn-export-excel { background: #10b981; color: white; }
    .btn-export-pdf { background: #ef4444; color: white; }
    .btn-filter { background: var(--primary); color: white; }
    
    .btn-modern:hover {
        opacity: 0.9;
        transform: translateY(-2px);
        color: white;
    }

    /* Filter Box */
    .filter-wrapper {
        background: var(--slate-100);
        padding: 8px;
        border-radius: 14px;
        display: flex;
        gap: 8px;
    }

    .form-control-modern {
        border-radius: 10px;
        border: 1px solid var(--slate-200);
        font-size: 0.85rem;
        padding: 8px 12px;
    }

    .form-control-modern:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(111, 66, 193, 0.1);
    }
</style>
@stop

@section('content_header')
<div class="px-3">
    <h1 class="font-weight-bold" style="color: var(--slate-800);">Rekap Nilai Mahasiswa</h1>
    <p class="text-muted">Pantau rincian nilai, rata-rata, dan status verifikasi di satu tempat.</p>
</div>
@stop

@section('content')
<div class="container-fluid pb-5">
    
    <!-- Dashboard Summary -->
    <div class="row">
        <div class="col-md-3 mb-3">
            <div class="summary-card">
                <small>Total Data Nilai</small>
                <h4>{{ $nilai->total() ?? count($nilai) }}</h4>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="summary-card" style="border-left-color: #f59e0b;">
                <small>Rata-rata Nilai</small>
                <h4>{{ $nilai->avg('nilai_akhir') ? round($nilai->avg('nilai_akhir'), 2) : '0.00' }}</h4>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="summary-card" style="border-left-color: #10b981;">
                <small>Nilai Tertinggi</small>
                <h4>{{ $nilai->max('nilai_akhir') ?? 0 }}</h4>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="summary-card" style="border-left-color: #ef4444;">
                <small>Nilai Terendah</small>
                <h4>{{ $nilai->min('nilai_akhir') ?? 0 }}</h4>
            </div>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="card-modern shadow-sm">
        <div class="card-modern-header flex-wrap gap-3">
            <h3 class="card-modern-title"><i class="fas fa-list-ul text-primary mr-2"></i> Data Rekapitulasi Nilai Mahasiswa</h3>
            
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="{{ route('dosen.export.excel', request()->query()) }}" class="btn btn-modern btn-export-excel">
                    <i class="fas fa-file-excel mr-1"></i> Excel
                </a>
                <a href="{{ route('dosen.export.pdf', request()->query()) }}" class="btn btn-modern btn-export-pdf">
                    <i class="fas fa-file-pdf mr-1"></i> PDF
                </a>
                
                <form method="GET" class="filter-wrapper">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama mahasiswa..." class="form-control-modern border-0" style="width: 150px;">
                    <select name="matkul" class="form-control-modern border-0">
                        <option value="">Semua Mata Kuliah</option>
                        @foreach($matkuls as $mk)
                            <option value="{{ $mk->id }}" {{ request('matkul') == $mk->id ? 'selected' : '' }}>
                                {{ $mk->nama_mk }}
                            </option>
                        @endforeach
                    </select>
                    <button class="btn btn-modern btn-filter py-1">
                        <i class="fas fa-filter mr-1"></i> Cari
                    </button>
                </form>
            </div>
        </div>

        <div class="card-body p-0">
            @if(session('success'))
                <div class="alert alert-success m-3 border-0 shadow-sm">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-modern table-hover mb-0">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th class="text-left">Mahasiswa</th>
                            <th class="text-left">Mata Kuliah</th>
                            <th>Tugas</th>
                            <th>Kuis</th>
                            <th>Responsi 1</th>
                            <th>Responsi 2</th>
                            <th>UTS</th>
                            <th>UAS</th>
                            <th>Nilai Akhir</th>
                            <th>Nilai Huruf</th>
                            <th>Status</th>
                            <th width="100">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($nilai as $n)
                        <tr>
                            <td class="text-center font-weight-bold text-muted">{{ $loop->iteration + ($nilai->firstItem() - 1) }}</td>
                            <td>
                                <div class="font-weight-bold" style="color: var(--slate-800);">{{ $n->mahasiswa->nama ?? '-' }}</div>
                                <small class="text-muted">{{ $n->mahasiswa->nim ?? '' }}</small>
                            </td>
                            <td>
                                <div class="font-weight-bold">{{ $n->kelas->matakuliah->nama_mk ?? '-' }}</div>
                                <span class="badge badge-light border text-muted" style="font-size: 10px;">{{ $n->kelas->kode_kelas ?? '' }}</span>
                            </td>
                            <td class="text-center">{{ $n->nilai_tugas }}</td>
                            <td class="text-center">{{ $n->nilai_kuis }}</td>
                            <td class="text-center">{{ $n->responsi1 ?? 0 }}</td>
                            <td class="text-center">{{ $n->responsi2 ?? 0 }}</td>
                            <td class="text-center">{{ $n->nilai_uts }}</td>
                            <td class="text-center">{{ $n->nilai_uas }}</td>
                            <td class="text-center"><strong class="text-primary">{{ $n->nilai_akhir }}</strong></td>
                            <td class="text-center">
                                @php
                                    $gradeClass = strtolower($n->grade ?? 'e');
                                @endphp
                                <span class="badge-grade grade-{{ $gradeClass }}">
                                    {{ $n->grade ?? 'E' }}
                                </span>
                            </td>
                            <td class="text-center">
                                @if($n->status == 'terkunci')
                                    <span class="status-pill status-locked"><i class="fas fa-lock"></i> Terkunci</span>
                                @else
                                    <span class="status-pill status-open"><i class="fas fa-unlock"></i> Belum Dikunci</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($n->status == 'terbuka')
                                    <a href="{{ route('dosen.input', ['mahasiswa_id'=>$n->mahasiswa_id,'kelas_id'=>$n->kelas_id]) }}" 
                                        class="btn btn-light btn-sm shadow-sm" 
                                        style="border-radius: 8px; color: var(--primary);">
                                        <i class="fas fa-pen-nib"></i>
                                    </a>
                                @else
                                    <span class="text-muted" style="font-size: 12px;"><i class="fas fa-check-double text-success"></i> Selesai</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="13" class="text-center py-5">
                                <img src="https://illustrations.popsy.co/slate/empty-folder.svg" style="width: 120px; opacity: 0.5;" alt="Empty">
                                <p class="mt-3 text-muted font-weight-bold">Data rekapitulasi nilai untuk mata kuliah ini belum tersedia.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Footer Card with Pagination & Master Actions -->
            <div class="p-4 bg-light d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    {{ $nilai->withQueryString()->links() }}
                </div>

                <div class="d-flex gap-2">
                    <form action="{{ route('dosen.kunci') }}" method="POST" onsubmit="return confirm('Kunci semua nilai? Data tidak akan bisa diedit lagi.')">
                        @csrf
                        <button class="btn btn-modern" style="background: #fee2e2; color: #b91c1c;">
                            <i class="fas fa-lock mr-1"></i> Kunci Semua
                        </button>
                    </form>

                    <form action="{{ route('dosen.buka') }}" method="POST">
                        @csrf
                        <button class="btn btn-modern" style="background: #dcfce7; color: #15803d;">
                            <i class="fas fa-unlock mr-1"></i> Buka Kunci
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@stop