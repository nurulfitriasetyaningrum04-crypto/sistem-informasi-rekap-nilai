@extends('adminlte::page')

@section('title', 'Data Mahasiswa')

@section('css')
<style>
    :root {
        --amikom-purple: #4b0082;
        --amikom-gradient: linear-gradient(135deg, #4b0082, #6a1b9a);
        --soft-bg: #f8f9fa;
    }

    /* Page Header */
    .content-header h1 {
        font-weight: 800;
        color: #2d3436;
        letter-spacing: -0.5px;
    }

    /* Buttons */
    .btn-add {
        background: var(--amikom-gradient);
        color: #fff;
        font-weight: 600;
        border: none;
        border-radius: 12px;
        padding: 10px 20px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(75, 0, 130, 0.2);
    }

    .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(75, 0, 130, 0.3);
        color: #fff;
        filter: brightness(1.1);
    }

    /* Search & Filter Bar */
    .search-wrapper {
        background: #fff;
        padding: 15px;
        border-radius: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
    }

    .search-box {
        border-radius: 10px;
        border: 1px solid #e0e0e0;
        padding-left: 15px;
        height: 45px;
        transition: all 0.3s ease;
    }

    .search-box:focus {
        border-color: var(--amikom-purple);
        box-shadow: 0 0 0 0.2rem rgba(75, 0, 130, 0.1);
    }

    /* Card Styling */
    .card-custom {
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        overflow: hidden;
    }

    .card-custom .card-header {
        background: #fff;
        border-bottom: 1px solid #f1f2f6;
        padding: 20px 25px;
    }

    .card-title-custom {
        font-size: 1.1rem;
        font-weight: 700;
        color: #2d3436;
    }

    .badge-total{
        background:#f8f9fa;
        border:1px solid #dee2e6;
        color:#4b0082;
        font-size:15px;
        font-weight:700;
        padding:10px 18px;
        border-radius:12px;
    }

    /* Table Design */
    .table thead th {
        background:#4b0082;
        color:white;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 700;
        border-top: none;
        padding: 15px;
        text-align: center;
    }

    .table tbody td {
        vertical-align: middle;
        padding: 15px;
        color: #2d3436;
        border-bottom: 1px solid #f1f2f6;
        text-align: center;
    }

    .table tbody tr {
        transition: all 0.2s ease;
    }

    .table tbody tr:hover {
        background-color: rgba(75, 0, 130, 0.02);
    }

    .student-name {
        font-weight: 700;
        color: #2d3436;
        display: block;
    }

    .student-nim {
        font-size: 0.85rem;
        color: #b2bec3;
    }

    /* Badges */
    .badge-angkatan {
        background: #ede7f6;
        color: #4b0082;
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 600;
    }

    /* Action Buttons */
    .btn-action {
        width: 35px;
        height: 35px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        transition: all 0.2s;
    }

    .btn-edit { background: #fff1cc; color: #ffa000; }
    .btn-edit:hover { background: #ffa000; color: #fff; }

    .btn-delete { background: #ffe5e5; color: #ff5252; border: none; }
    .btn-delete:hover { background: #ff5252; color: #fff; }

    /* Alert Styling */
    .alert-custom {
        border-radius: 15px;
        border: none;
        border-left: 5px solid #2ecc71;
        background: #ebfaf0;
        color: #1e7e44;
    }
</style>
@stop

@section('content_header')
<div class="container-fluid">
    <div class="row align-items-center">
        <div class="col-sm-6">
            <h1>Data Mahasiswa</h1>
        </div>
        <div class="col-sm-6 text-md-right mt-2 mt-md-0">
            <a href="{{ route('admin.mahasiswa.create') }}" class="btn btn-add">
                <i class="fas fa-plus-circle mr-2"></i> Tambah Mahasiswa
            </a>
        </div>
    </div>
</div>
@stop

@section('content')
<div class="container-fluid">

    {{-- ALERT SUCCESS --}}
    @if(session('success'))
    <div class="alert alert-custom alert-dismissible fade show shadow-sm mb-4">
        <div class="d-flex align-items-center">
            <i class="fas fa-check-circle mr-3 fa-lg"></i>
            <div>
                <strong>Berhasil!</strong> {{ session('success') }}
            </div>
        </div>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    {{-- SEARCH SECTION --}}
    <div class="search-wrapper mb-4 shadow-sm">
    <form method="GET" class="d-flex align-items-center">

        <div class="input-group flex-grow-1 mr-3">
            <div class="input-group-prepend">
                <span class="input-group-text bg-transparent border-right-0">
                    <i class="fas fa-search text-muted"></i>
                </span>
            </div>

            <input
                type="text"
                name="search"
                class="form-control search-box border-left-0"
                placeholder="Cari NIM atau Nama Mahasiswa..."
                value="{{ request('search') }}">
        </div>

        <button type="submit" class="btn btn-primary mr-2"
            style="height:45px;width:120px;border-radius:10px;">
            Cari
        </button>

        <a href="{{ route('admin.mahasiswa.index') }}"
            class="btn btn-light border"
            style="height:45px;width:140px;border-radius:10px;
            display:flex;align-items:center;justify-content:center;">
            Atur Ulang
        </a>

    </form>
    </div>

    {{-- DATA TABLE CARD --}}
    <div class="card card-custom">
        <div class="card-header d-flex justify-content-between align-items-center">

            <h3 class="card-title-custom mb-0">
                <i class="fas fa-list mr-2 text-purple"></i>
                Daftar Mahasiswa Aktif
            </h3>

            <span class="badge-total">
                Total Data : {{ $mahasiswa->total() }}
            </span>

        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th width="70">No</th>
                            <th class="text-left">Nama Mahasiswa</th>
                            <th>NIM</th>
                            <th>Program Studi</th>
                            <th>Angkatan</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mahasiswa as $m)
                        <tr>
                            <td>
                                <span class="text-muted small fw-bold">
                                    {{ ($mahasiswa->currentPage() - 1) * $mahasiswa->perPage() + $loop->iteration }}
                                </span>
                            </td>
                            <td class="text-left">
                                <div class="d-flex align-items-center">
                                    <div class="mr-3 bg-soft-purple rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: #f4efff; color: var(--amikom-purple);">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div>
                                        <span class="student-name">{{ $m->nama }}</span>
                                    </div>
                                </div>
                            </td>
                            <td><code class="text-purple fw-bold">{{ $m->nim }}</code></td>
                            <td>
                                <span class="fw-semibold text-dark">{{ $m->prodi }}</span>
                            </td>
                            <td>
                                <span class="badge-angkatan">{{ $m->angkatan }}</span>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('admin.mahasiswa.edit',$m->id) }}" 
                                        class="btn-action btn-edit mr-1" title="Edit Data">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>

                                    <form action="{{ route('admin.mahasiswa.destroy',$m->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete" 
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')" title="Hapus Data">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="empty-state">
                                    <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                                    <p class="text-muted fw-bold">Tidak ada data mahasiswa ditemukan</p>
                                    <small>Coba gunakan kata kunci pencarian lain atau tambah data baru.</small>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer bg-white border-top-0 py-4">
            <div class="row align-items-center">
                <div class="col-sm-6 text-center text-sm-left mb-3 mb-sm-0">
                    <p class="text-muted small mb-0">
                        Menampilkan <b>{{ $mahasiswa->firstItem() }}</b> sampai <b>{{ $mahasiswa->lastItem() }}</b> dari <b>{{ $mahasiswa->total() }}</b> mahasiswa
                    </p>
                </div>
                <div class="col-sm-6 d-flex justify-content-center justify-content-sm-end">
                    {{ $mahasiswa->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@stop