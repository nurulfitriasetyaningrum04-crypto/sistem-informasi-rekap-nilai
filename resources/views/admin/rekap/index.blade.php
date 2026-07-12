@extends('adminlte::page')

@section('title', 'Rekap Nilai')

@section('css')
<style>
    :root {
        --primary-dark: #0f172a;
        --accent-emerald: #10b981;
        --bg-light: #f8fafc;
        --border-color: #e2e8f0;
    }

    body {
        background-color: #f1f5f9 !important;
    }

    /* Card Styling */
    .card-title{
        font-size:1.25rem;
        font-weight:700;
        margin:0;
    }

    .card-rekap {
        border-radius: 16px;
        border: none;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        background: white;
        overflow: hidden;
    }

    .card-rekap .card-header{
        background: #132238;
        color: #fff;
        padding:16px 20px;
        border:none;
        display:flex;
        justify-content:space-between;
        align-items:center;
    }

    .card-header{
        padding:18px 24px;
    }

    /* Table Styling */
    .table-container {
        padding: 0;
        border-radius: 12px;
    }

    .table {
        margin-bottom: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .table thead th {
        background: #ffffff;
        color: #64748b;
        font-size:11px;
        font-weight:700;
        letter-spacing:1px;
        text-transform:uppercase;
        border-top: none;
        border-bottom:1px solid #dee2e6;
        padding:13px;
        vertical-align: middle;
        text-align: center;
    }

    .table tbody td {
        padding: 14px 15px;
        vertical-align: middle;
        color: #334155;
        border-bottom: 1px solid var(--border-color);
        font-size: 0.9rem;
    }

    .table tbody tr:hover {
        background:#fafafa;
    }

    .total-data-badge{
        padding: 8px 18px;
        font-size: 14px;
        font-weight: 700;
        border-radius: 8px;
        color: #495057;
        background: #fff;
        border: 1px solid #d6d6d6 !important;
    }

    /* Column Specifics */
    .col-nim { font-family: 'Monaco', monospace; font-size: 0.85rem; color: #6366f1; }

    .col-nama { font-weight: 600; color: var(--primary-dark); }

    .col-nilai { font-weight: 500; }

    .col-akhir{
        background:#e8f7f0;
        color:#1f6f54;
        font-weight:700;
    }

    /* Badges Custom */
    .grade-badge{
        width:36px;
        height:36px;
        display:inline-flex;
        padding:5px 12px;
        align-items:center;
        justify-content:center;
        border-radius:10px;
        font-size:15px;
        font-weight:700;
    }

    .grade-a { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
    .grade-b { background: #dbeafe; color: #1d4ed8; border: 1px solid #bfdbfe; }
    .grade-c { background: #fef9c3; color: #a16207; border: 1px solid #fef08a; }
    .grade-d { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }

    /* Button Styling */
    .btn-print {
        background: var(--accent-emerald);
        border: none;
        border-radius: 10px;
        padding: 10px 20px;
        font-weight: 600;
        color: white;
        transition: all 0.3s;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
    }

    .btn-print:hover {
        background: #059669;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(16, 185, 129, 0.3);
        color: white;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .card-header { flex-direction: column; align-items: flex-start; }
        .btn-print { margin-top: 10px; width: 100%; }
    }
</style>
@stop

@section('content_header')
<div class="px-2 mt-3">
    <h1 class="font-weight-bold text-dark">Rekap Nilai Mahasiswa</h1>
    <p class="text-muted">Menampilkan data rekapitulasi nilai mahasiswa.</p>
</div>
@stop

@section('content')
<div class="container-fluid">
    <div class="card card-rekap">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-list-alt mr-2"></i> Data Rekapitulasi Nilai
            </h3>
            <div class="card-tools">
                <span class="badge badge-light border total-data-badge">
                    Total Data : {{ $nilais->count() }} Data
                </span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>Identitas Mahasiswa</th>
                            <th>Mata Kuliah</th>
                            <th>Tugas</th>
                            <th>Responsi 1</th>
                            <th>Responsi 2</th>
                            <th>UTS</th>
                            <th>UAS</th>
                            <th>Nilai Akhir</th>
                            <th>Nilai Huruf</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($nilais as $n)
                        <tr>
                            <td class="text-center text-muted">{{ $loop->iteration }}</td>
                            <td>
                                <div class="col-nama">{{ optional($n->mahasiswa)->nama ?? '-' }}</div>
                                <div class="col-nim text-uppercase">{{ optional($n->mahasiswa)->nim ?? '-' }}</div>
                            </td>
                            <td>
                                <span class="text-sm">{{ optional(optional($n->kelas)->matakuliah)->nama_mk ?? '-' }}</span>
                            </td>
                            <td class="text-center col-nilai">{{ $n->nilai_tugas ?? '0' }}</td>
                            <td class="text-center col-nilai">{{ $n->responsi1 ?? '0' }}</td>
                            <td class="text-center col-nilai">{{ $n->responsi2 ?? '0' }}</td>
                            <td class="text-center col-nilai">{{ $n->nilai_uts ?? '0' }}</td>
                            <td class="text-center col-nilai">{{ $n->nilai_uas ?? '0' }}</td>
                            <td class="text-center col-akhir">
                                {{ number_format($n->nilai_akhir ?? 0, 2) }}
                            </td>
                            <td class="text-center">
                                @php
                                    $g = strtoupper($n->grade ?? '-');
                                    $gradeClass = 'grade-' . strtolower($g);
                                @endphp
                                <span class="grade-badge {{ $gradeClass }}">
                                    {{ $g }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="py-5 text-center">
                                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80" class="mb-3 opacity-25">
                                <p class="text-muted">Data rekap nilai tidak ditemukan dalam database.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer bg-white border-top py-3">
            <div class="d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    <i class="fas fa-info-circle mr-1"></i>
                    Nilai akhir dihitung berdasarkan bobot penilaian yang berlaku.
                </small>
            </div>
        </div>
    </div>
</div>
@stop