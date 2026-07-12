@extends('adminlte::page')

@section('title', 'KHS Mahasiswa')

@section('css')
<style>
    /* Card & Container Styling */
    .khs-container {
        max-width: 1100px;
        margin: 0 auto;
    }

    .card-khs {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.05);
        background: #fff;
        overflow: hidden;
    }

    /* Modern Gradient Header */
    .khs-header {
        background: linear-gradient(135deg, #0052d4, #4364f7, #6fb1fc);
        padding: 35px;
        color: white;
        position: relative;
    }

    .khs-header::after {
        content: "";
        position: absolute;
        top: -20px;
        right: -20px;
        width: 150px;
        height: 150px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }

    /* Table Styling */
    .table-khs thead th {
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

    .table-khs tbody td {
        vertical-align: middle;
        padding: 15px;
        color: #334155;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13px;
    }

    .table-khs tbody tr:hover {
        background-color: #f0f7ff;
        transition: 0.2s;
    }

    /* Summary Dashboard Styling */
    .summary-dashboard {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        padding: 25px;
        background: #f8fafc;
        border-top: 1px solid #edf2f7;
    }

    .summary-item {
        background: white;
        padding: 20px;
        border-radius: 16px;
        text-align: center;
        box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        border: 1px solid #e2e8f0;
    }

    .summary-label {
        display: block;
        font-size: 11px;
        font-weight: 700;
        color: #94a3b8;
        text-transform: uppercase;
        margin-bottom: 5px;
    }

    .summary-value {
        font-size: 24px;
        font-weight: 800;
        color: #0052d4;
    }

    /* Badge & Component Styling */
    .badge-grade {
        padding: 6px 12px;
        border-radius: 10px;
        font-weight: 800;
        font-size: 12px;
        display: inline-block;
        min-width: 35px;
    }

    .grade-a { background: #dcfce7; color: #15803d; }
    .grade-b { background: #dbeafe; color: #1d4ed8; }
    .grade-c { background: #fef3c7; color: #b45309; }
    .grade-d { background: #fee2e2; color: #b91c1c; }
    .grade-e { background: #f1f5f9; color: #475569; }

    .badge-kelas {
        background: #eff6ff;
        color: #3b82f6;
        padding: 4px 10px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 11px;
        border: 1px solid #dbeafe;
    }

    .btn-export {
        border-radius: 12px;
        padding: 10px 20px;
        font-weight: 700;
        background: #ef4444;
        border: none;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
        transition: 0.3s;
    }

    .btn-export:hover {
        background: #dc2626;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(239, 68, 68, 0.3);
    }
</style>
@stop

@section('content_header')
<div class="khs-container">
    <div class="d-flex align-items-center justify-content-between py-3">
        <div>
            <h1 class="font-weight-bold text-dark mb-1">Kartu Hasil Studi</h1>
            <p class="text-muted">Menampilkan hasil evaluasi akademik mahasiswa pada setiap semester.</p>
        </div>
        <a href="{{ route('mahasiswa.khs.pdf', ['semester' => $semester]) }}" class="btn btn-danger btn-export">
            <i class="fas fa-file-pdf mr-2"></i> Ekspor PDF
        </a>
    </div>
</div>
@stop

@section('content')
<div class="khs-container">
    <div class="card-khs">
        {{-- HEADER --}}
        <div class="khs-header">
            <div class="row align-items-center">
                <div class="col-md-8 d-flex align-items-center">
                    <div class="mr-4 p-3 bg-white-50 d-none d-sm-block" style="border-radius: 15px; background: rgba(255,255,255,0.2);">
                        <i class="fas fa-user-graduate fa-2x"></i>
                    </div>
                    <div>
                        <h4 class="font-weight-bold mb-1">{{ $mahasiswa->nama ?? 'Nama Mahasiswa' }}</h4>
                        <p class="mb-0 opacity-80 font-weight-bold">{{ $mahasiswa->nim ?? 'NIM' }} • D3 Teknik Informatika</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- BODY --}}
        <div class="card-body p-0">
            @if($nilai->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover table-khs mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th class="text-left">Mata Kuliah</th>
                            <th>Kelas</th>
                            <th>SKS</th>
                            <th>Tugas</th>
                            <th>Kuis</th>
                            <th>Resp. 1</th>
                            <th>Resp. 2</th>
                            <th>UTS</th>
                            <th>UAS</th>
                            <th>Nilai Akhir</th>
                            <th>Nilai Huruf</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($nilai as $n)
                        <tr>
                            <td class="text-center font-weight-bold text-muted">{{ $loop->iteration }}</td>
                            <td class="text-left">
                                <span class="d-block font-weight-bold text-dark">{{ optional($n->kelas->matakuliah)->nama_mk ?? 'Tidak tersedia' }}</span>
                                <small class="text-muted">{{ optional($n->kelas->matakuliah)->kode_mk ?? '-' }}</small>
                            </td>
                            <td class="text-center">
                                <span class="badge-kelas">{{ $n->kelas->nama_kelas ?? '-' }}</span>
                            </td>
                            <td class="text-center font-weight-bold">{{ optional($n->kelas->matakuliah)->sks ?? 0 }}</td>
                            <td class="text-center">{{ $n->nilai_tugas ?? 0 }}</td>
                            <td class="text-center">{{ $n->nilai_kuis ?? 0 }}</td>
                            <td class="text-center">{{ $n->responsi1 ?? 0 }}</td>
                            <td class="text-center">{{ $n->responsi2 ?? 0 }}</td>
                            <td class="text-center">{{ $n->nilai_uts ?? 0 }}</td>
                            <td class="text-center">{{ $n->nilai_uas ?? 0 }}</td>
                            <td class="text-center">
                                <span class="{{ $n->nilai_akhir >= 85 ? 'text-success' : ($n->nilai_akhir < 60 ? 'text-danger' : '') }} font-weight-bold">
                                    {{ number_format($n->nilai_akhir ?? 0,2) }}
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
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- SUMMARY DASHBOARD --}}
            <div class="summary-dashboard">
                <div class="summary-item">
                    <span class="summary-label">Total SKS</span>
                    <span class="summary-value">{{ $totalSKS }}</span>
                </div>
                <div class="summary-item" style="border-bottom: 4px solid #3b82f6;">
                    <span class="summary-label">IP Semester</span>
                    <span class="summary-value">{{ number_format($ipSemester, 2) }}</span>
                </div>
                <div class="summary-item" style="border-bottom: 4px solid #10b981;">
                    <span class="summary-label">IPK</span>
                    <span class="summary-value">{{ number_format($ipk, 2) }}</span>
                </div>
            </div>
            @else
            <div class="text-center py-5">
                <img src="https://illustrations.popsy.co/blue/no-data-found.svg" alt="No data" style="width: 200px; margin-bottom: 20px; opacity: 0.6;">
                <h5 class="text-muted">Data KHS untuk semester ini belum tersedia.</h5>
            </div>
            @endif
        </div>

        <div class="card-footer bg-white py-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap">

                <small class="text-muted mb-2 mb-md-0">
                    <i class="fas fa-info-circle text-primary mr-1"></i>
                    KHS ini merupakan dokumen elektronik resmi. Apabila terdapat perbedaan data,
                    maka data pada sistem akademik menjadi acuan utama.
                </small>

                <span class="badge badge-primary px-3 py-2">
                    <i class="fas fa-book mr-1"></i>
                    {{ $nilai->count() }} Mata Kuliah
                </span>

            </div>
        </div>
    </div>
</div>
@stop