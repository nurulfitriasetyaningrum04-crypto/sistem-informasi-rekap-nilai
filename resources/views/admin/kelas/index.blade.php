@extends('adminlte::page')

@section('title', 'Data Kelas')

@section('css')
<style>
    :root {
        --primary-indigo: #4b0082;
        --secondary-indigo: #6a1b9a;
        --soft-indigo: #f4efff;
        --text-dark: #2d3436;
        --accent-amber: #ff9f43;
    }

    body {
        background-color: #f8f9fa !important;
        font-family: 'Inter', sans-serif;
    }

    /* Header Styling */
    .header-container h1 {
        color: var(--text-dark);
        font-weight: 800;
        letter-spacing: -0.5px;
    }

    /* Card & Table Styling */
    .card {
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05) !important;
        overflow: hidden;
    }

    .card-header {
        background: #fff;
        border-bottom: 1px solid #f1f2f6;
        padding: 20px 25px !important;
    }

    .card-title {
        font-weight: 700;
        color: var(--primary-indigo);
        font-size: 1.1rem;
    }

    .total-badge{
        font-size: 0.95rem;
        font-weight: 700;
        color: #4b0082;
        background: #f8f5ff;
        border: 1px solid #d8c9f3 !important;
        border-radius: 10px;
    }

    .table {
        margin-bottom: 0;
    }

    .table thead th {
        background-color: #f8f9fa;
        color: #636e72;
        text-transform: uppercase;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 1px;
        padding: 15px;
        border-top: none;
        border-bottom: 2px solid #f1f2f6;
        text-align: center;
    }

    .table tbody td {
        padding: 18px 15px;
        vertical-align: middle;
        color: #2d3436;
        border-bottom: 1px solid #f1f2f6;
        text-align: center;
    }

    .table tbody tr {
        transition: all 0.2s;
    }

    .table tbody tr:hover {
        background-color: var(--soft-indigo);
    }

    /* Badge & Elements */
    .badge-kelas {
        background: linear-gradient(135deg, var(--primary-indigo), var(--secondary-indigo));
        color: #fff;
        padding: 6px 14px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
        box-shadow: 0 4px 10px rgba(75, 0, 130, 0.2);
    }

    .text-mk {
        font-weight: 600;
        color: var(--text-dark);
        display: block;
    }

    .text-dosen {
        font-size: 0.85rem;
        color: #636e72;
    }

    /* Buttons */
    .btn-add {
        background: linear-gradient(135deg, var(--primary-indigo), var(--secondary-indigo));
        color: #fff;
        font-weight: 700;
        border: none;
        border-radius: 12px;
        padding: 10px 20px;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(75, 0, 130, 0.2);
    }

    .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(75, 0, 130, 0.3);
        color: #fff;
    }

    .search-box {
        border-radius: 12px 0 0 12px !important;
        border: 1px solid #dfe6e9;
        padding-left: 15px;
    }

    .btn-search {
        border-radius: 0 12px 12px 0 !important;
        background-color: var(--primary-indigo);
        border: none;
        color: white;
        padding: 0 15px;
    }

    .btn-action {
        width: 35px;
        height: 35px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        transition: all 0.2s;
    }

    /* Empty State */
    .empty-state {
        padding: 60px 0 !important;
    }

    .empty-state i {
        color: #dcdde1;
        font-size: 3rem;
        margin-bottom: 15px;
    }
</style>
@stop

@section('content_header')
<div class="header-container px-2 mt-3">
    <h1 class="fw-bold mb-1">Data Kelas</h1>
    <p class="text-muted">Kelola distribusi mata kuliah dan pengampu dosen.</p>
</div>
@stop

@section('content')
<div class="container-fluid">

    {{-- ALERT SUCCESS --}}
    @if(session('success')) m
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" style="border-radius: 15px;">
        <div class="d-flex align-items-center">
            <i class="fas fa-check-circle mr-3"></i>
            <strong>Berhasil!</strong> {{ session('success') }}
        </div>
        <button type="button" class="close" data-dismiss="alert">
            <span>&times;</span>
        </button>
    </div>
    @endif

    {{-- TOOLBAR --}}
    <div class="row mb-4 align-items-center">
        <div class="col-md-6 col-12 mb-3 mb-md-0">
            <a href="{{ route('admin.kelas.create') }}" class="btn btn-add">
                <i class="fas fa-plus-circle mr-2"></i> Tambah Kelas Baru
            </a>
        </div>
        <div class="col-md-6 col-12">
            <form method="GET" class="d-flex justify-content-md-end">
                <div class="input-group" style="max-width: 350px; box-shadow: 0 4px 10px rgba(0,0,0,0.03);">
                    <input type="text" 
                            name="search" 
                            class="form-control search-box" 
                            placeholder="Cari kelas atau dosen..."
                            value="{{ request('search') }}">
                    <div class="input-group-append">
                        <button class="btn btn-search" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                @if(request('search'))
                    <a href="{{ route('admin.kelas.index') }}" class="btn btn-link text-muted ml-2 d-flex align-items-center">
                        Atur Ulang
                    </a>
                @endif
            </form>
        </div>
    </div>

    {{-- DATA TABLE --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">Daftar Kelas Aktif</h3>
            <span class="badge badge-light border px-4 py-2 total-badge">
                Total Data : {{ $kelas->total() }}
            </span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="80">No</th>
                            <th>Info Kelas</th>
                            <th>Mata Kuliah</th>
                            <th>Dosen Pengampu</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kelas as $k)
                        <tr>
                            <td class="font-weight-bold text-muted">
                                {{ ($kelas->currentPage() - 1) * $kelas->perPage() + $loop->iteration }}
                            </td>
                            <td>
                                <span class="badge-kelas">
                                    {{ $k->nama_kelas }}
                                </span>
                            </td>
                            <td>
                                <span class="text-mk">{{ $k->matakuliah->nama_mk ?? 'Tidak Terpilih' }}</span>
                                <small class="text-muted">{{ $k->matakuliah->kode_mk ?? '-' }}</small>
                            </td>
                            <td>
                                <div class="d-flex align-items-center justify-content-center">
                                    <div class="text-center">
                                        <span class="d-block font-weight-600">{{ $k->dosen->nama ?? '-' }}</span>
                                        <small class="badge badge-light">NIP: {{ $k->dosen->nip ?? '-' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex gap-2 justify-content-center">
                                    <a href="{{ route('admin.kelas.edit', $k->id) }}" 
                                        class="btn btn-warning btn-action mr-1" 
                                        title="Edit">
                                        <i class="fas fa-edit text-white"></i>
                                    </a>

                                    <form action="{{ route('admin.kelas.destroy', $k->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-danger btn-action" 
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus kelas {{ $k->nama_kelas }}?')"
                                                title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="empty-state text-center">
                                <i class="fas fa-layer-group"></i>
                                <p class="text-muted mt-2">Tidak ada data kelas yang ditemukan.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- PAGINATION --}}
        <div class="card-footer bg-white border-top-0 py-3">
            <div class="row align-items-center">
                <div class="col-sm-6 text-center text-sm-left mb-3 mb-sm-0">
                    <p class="text-muted small mb-0">
                        Menampilkan <strong>{{ $kelas->firstItem() ?? 0 }}</strong> - <strong>{{ $kelas->lastItem() ?? 0 }}</strong> dari <strong>{{ $kelas->total() }}</strong> data
                    </p>
                </div>
                <div class="col-sm-6 d-flex justify-content-center justify-content-sm-end">
                    {{ $kelas->withQueryString()->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>
</div>
@stop