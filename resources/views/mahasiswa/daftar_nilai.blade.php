@extends('adminlte::page')

@section('title', 'Daftar Nilai')

@section('css')
<style>
    /* Card Styling */
    .card-custom {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.06);
        background: #fff;
        overflow: hidden;
    }

    /* Header Profile Styling */
    .profile-header {
        background: linear-gradient(135deg, #0062ff, #00a2ff);
        padding: 25px 30px;
        color: white;
    }

    .user-icon-circle {
        width: 50px;
        height: 50px;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(5px);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    /* Table Styling */
    .table-container {
        padding: 0;
    }

    .table thead th {
        background: #f8fafc;
        color: #64748b;
        text-transform: uppercase;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.5px;
        border-top: none;
        border-bottom: 2px solid #edf2f7;
        padding: 15px;
        text-align: center;
    }

    .table tbody td {
        vertical-align: middle;
        padding: 15px;
        color: #334155;
        border-bottom: 1px solid #f1f5f9;
    }

    .table tbody tr:hover {
        background-color: #f0f7ff;
        transition: 0.2s ease;
    }

    /* Grade Badge Styling */
    .badge-grade {
        padding: 6px 12px;
        border-radius: 10px;
        font-weight: 800;
        font-size: 12px;
        display: inline-block;
        min-width: 35px;
        text-align: center;
    }

    .nilai-akhir {
    display: inline-block;
    padding: 8px 14px;
    border-radius: 12px;
    font-size: 15px;
    font-weight: 800;
    min-width: 70px;
    text-align: center;
    }

    .nilai-a {
        background: #dcfce7;
        color: #15803d;
    }

    .nilai-b {
        background: #dbeafe;
        color: #2563eb;
    }

    .nilai-c {
        background: #fef3c7;
        color: #b45309;
    }

    .nilai-d {
        background: #fee2e2;
        color: #dc2626;
    }

    .grade-a { background: #dcfce7; color: #15803d; }
    .grade-b { background: #dbeafe; color: #1d4ed8; }
    .grade-c { background: #fef3c7; color: #b45309; }
    .grade-d { background: #fee2e2; color: #b91c1c; }
    .grade-e { background: #f1f5f9; color: #475569; }

    /* Button Action Styling */
    .btn-action {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: 0.3s;
        border: 1px solid #e2e8f0;
        background: white;
        color: #0062ff;
    }

    .btn-action:hover {
        background: #0062ff;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0, 98, 255, 0.2);
    }

    /* Helper Classes */
    .text-sm-bold {
        font-size: 13px;
        font-weight: 700;
    }
    
    .score-high { color: #10b981; font-weight: 800; }
    .score-low { color: #ef4444; font-weight: 800; }
</style>
@stop

@section('content_header')
<div class="px-2">
    <h1 class="font-weight-bold text-dark mb-1">Daftar Nilai Mahasiswa</h1>
    <p class="text-muted">Lihat hasil pencapaian akademik Anda pada setiap mata kuliah.</p>
</div>
@stop

@section('content')
<div class="container-fluid">
    <div class="card-custom">
        {{-- PROFILE SECTION --}}
        <div class="profile-header d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <div class="user-icon-circle mr-3">
                    <i class="fas fa-user-graduate text-white"></i>
                </div>
                <div>
                    <h5 class="mb-0 font-weight-bold">{{ $mahasiswa->nama ?? 'Nama Mahasiswa' }}</h5>
                    <small style="color:#fff; font-size:14px; font-weight:600;">
                        NIM : {{ $mahasiswa->nim ?? '-' }}
                    </small>
                </div>
            </div>
            <div class="text-right d-none d-sm-block">
                <div style="
                    background:#ffffff;
                    color: #0062ff;
                    padding:12px 24px;
                    border-radius:18px;
                    box-shadow:0 8px 20px rgba(0,0,0,.15);
                    display:inline-block;
                ">
                    <div style="
                        font-size:13px;
                        font-weight:700;
                        letter-spacing:1px;
                        text-transform:uppercase;
                        color: #64748b;
                    ">
                        Indeks Prestasi Kumulatif
                    </div>

                    <div style="
                        font-size:32px;
                        font-weight:800;
                        color: #f59e0b;
                        line-height:1;
                    ">
                        {{ number_format($ipk,2) }}
                    </div>
                </div>
            </div>
        </div>

        {{-- TABLE SECTION --}}
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th class="text-left">Mata Kuliah</th>
                            <th>Kelas</th>
                            <th>Tugas</th>
                            <th>Kuis</th>
                            <th>Responsi 1</th>
                            <th>Responsi 2</th>
                            <th>UTS</th>
                            <th>UAS</th>
                            <th>Nilai Akhir</th>
                            <th>Nilai Huruf</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($nilai as $n)
                        <tr>
                            <td class="text-center text-muted font-weight-bold" style="font-size: 12px;">{{ $loop->iteration }}</td>
                            <td class="text-left">
                                <span class="d-block text-sm-bold text-dark">{{ $n->kelas->matakuliah->nama_mk ?? '-' }}</span>
                                <small class="text-muted">{{ $n->kelas->matakuliah->kode_mk ?? '-' }}</small>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-light border" style="font-weight: 600;">{{ $n->kelas->nama_kelas ?? '-' }}</span>
                            </td>
                            <td class="text-center">{{ $n->nilai_tugas ?? 0 }}</td>
                            <td class="text-center">{{ $n->nilai_kuis ?? 0 }}</td>
                            <td class="text-center">{{ $n->responsi1 ?? 0 }}</td>
                            <td class="text-center">{{ $n->responsi2 ?? 0 }}</td>
                            <td class="text-center">{{ $n->nilai_uts ?? 0 }}</td>
                            <td class="text-center">{{ $n->nilai_uas ?? 0 }}</td>
                            <td class="text-center">
                                <span class="nilai-akhir
                                    {{ $n->nilai_akhir >= 85 ? 'nilai-a' :
                                        ($n->nilai_akhir >= 70 ? 'nilai-b' :
                                        ($n->nilai_akhir >= 60 ? 'nilai-c' : 'nilai-d')) }}">
                                    {{ number_format($n->nilai_akhir,2) }}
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
                            <td class="text-center">
                                <a href="{{ route('mahasiswa.nilai.detail', $n->kelas_id) }}" 
                                    class="btn-action" 
                                    title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="12" class="text-center py-5">
                                <div class="mb-3">
                                    <i class="fas fa-folder-open fa-3x text-light"></i>
                                </div>
                                <h6 class="text-muted">Data nilai belum tersedia.</h6>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- FOOTER SECTION --}}
        <div class="card-footer bg-white border-0 py-3 text-center text-md-left">
            <small class="text-muted">
                <i class="fas fa-info-circle mr-1"></i> Data nilai di atas merupakan hasil evaluasi pada semester berjalan.
            </small>
        </div>
    </div>
</div>
@stop