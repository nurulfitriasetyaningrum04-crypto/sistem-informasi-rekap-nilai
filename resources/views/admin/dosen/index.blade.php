@extends('adminlte::page')

@section('title', 'Data Dosen')

@section('css')
<style>
    :root {
        --primary-purple: #4b0082;
        --secondary-purple: #6a1b9a;
        --accent-purple: #f3e5f5;
        --text-dark: #2d3436;
        --bg-body: #f8f9fa;
    }

    body {
        background-color: var(--bg-body) !important;
        font-family: 'Inter', 'Segoe UI', Roboto, sans-serif;
    }

    /* Header Styling */
    .header-title h1 {
        color: var(--text-dark);
        font-weight: 800;
        letter-spacing: -0.5px;
    }
    
    .header-title small {
        font-size: 0.95rem;
        color: #636e72;
    }

    /* Button Tambah */
    .btn-add {
        background: linear-gradient(135deg, var(--primary-purple), var(--secondary-purple));
        color: #fff;
        font-weight: 600;
        border: none;
        border-radius: 12px;
        padding: 10px 24px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(75, 0, 130, 0.2);
    }

    .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(75, 0, 130, 0.3);
        color: #fff;
    }

    /* Search & Filter Section */
    .search-box {
        border-radius: 10px;
        border: 1px solid #dfe6e9;
        padding: 10px 15px;
        transition: 0.3s;
    }

    .search-box:focus {
        border-color: var(--primary-purple);
        box-shadow: 0 0 0 3px rgba(75, 0, 130, 0.1);
    }

    .btn-search {
        background-color: var(--primary-purple);
        border: none;
        border-radius: 10px;
        width: 45px;
        color: white;
    }

    .btn-reset {
        border-radius: 10px;
        background-color: #fff;
        border: 1px solid #dfe6e9;
        color: #636e72;
    }

    /* Card Styling */
    .card {
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05) !important;
        overflow: hidden;
    }

    .card-header {
        background: #fff !important;
        border-bottom: 1px solid #f1f2f6 !important;
        padding: 20px 25px !important;
    }

    .card-header h5 {
        font-weight: 700;
        color: var(--text-dark);
        margin: 0;
    }

    .total-badge{
        font-size: 0.95rem;
        font-weight: 700;
        color: #4b0082;
        background: #f8f5ff;
        border: 1px solid #d8c9f3 !important;
        border-radius: 10px;
    }

    /* Table Styling */
    .table-responsive {
        border-radius: 0 0 20px 20px;
    }

    .table thead th {
        background-color: #fcfaff;
        color: var(--primary-purple);
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 1px;
        font-weight: 700;
        border: none;
        padding: 15px 20px;
    }

    .table tbody td {
        padding: 15px 20px;
        vertical-align: middle !important;
        border-bottom: 1px solid #f1f2f6;
        color: #4a4a4a;
    }

    .table-hover tbody tr:hover {
        background-color: var(--accent-purple) !important;
        transition: 0.2s ease-in-out;
    }

    /* Badge Custom */
    .badge-prodi {
        background-color: #eef2ff;
        color: #4338ca;
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 600;
    }

    /* Action Buttons */
    .action-btn-group {
        display: flex;
        gap: 8px;
        justify-content: center;
    }

    .btn-circle {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: 0.3s;
        border: none;
    }

    .btn-edit {
        background-color: #fff4e5;
        color: #f39c12;
    }

    .btn-edit:hover {
        background-color: #f39c12;
        color: white;
    }

    .btn-delete {
        background-color: #ffebee;
        color: #e74c3c;
    }

    .btn-delete:hover {
        background-color: #e74c3c;
        color: white;
    }

    /* Alert Styling */
    .alert-success {
        border-radius: 15px;
        border: none;
        background-color: #e6fffa;
        color: #047481;
        border-left: 5px solid #38b2ac;
    }
</style>
@stop

@section('content_header')
<div class="header-title px-2 mt-3">
    <h1 class="fw-bold mb-1">Data Dosen</h1>
    <small>Kelola informasi akademik dan data diri dosen Amikom.</small>
</div>
@stop

@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show mx-2 shadow-sm">
    <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12 d-flex justify-content-between align-items-center flex-wrap gap-3">
            <!-- Tombol Tambah -->
            <a href="{{ route('admin.dosen.create') }}" class="btn btn-add">
                <i class="fas fa-plus-circle mr-2"></i> Tambah Dosen
            </a>

            <!-- Search Bar -->
            <form method="GET" class="d-flex gap-2">
                <div class="input-group">
                    <input type="text" 
                            name="search" 
                            class="form-control search-box border-right-0" 
                            placeholder="Cari NIP atau Nama..."
                            value="{{ request('search') }}"
                            style="width: 280px;">
                    <div class="input-group-append">
                        <button class="btn btn-search" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                <a href="{{ route('admin.dosen.index') }}" class="btn btn-reset d-flex align-items-center px-3" title="Reset">
                    <i class="fas fa-undo-alt"></i>
                </a>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5>Daftar Dosen Aktif</h5>
                <span class="badge badge-light border px-4 py-2 total-badge">
                    Total Data : {{ $dosens->total() }}
                </span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="text-center" width="80">No</th>
                            <th width="150">NIP</th>
                            <th>Nama Lengkap</th>
                            <th>Program Studi</th>
                            <th class="text-center" width="150">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($dosens as $dosen)
                        <tr>
                            <td class="text-center font-weight-bold text-muted">
                                {{ ($dosens->currentPage()-1)*$dosens->perPage()+$loop->iteration }}
                            </td>
                            <td><span class="font-weight-bold" style="color: #636e72;">{{ $dosen->nip }}</span></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="mr-3 text-white d-flex align-items-center justify-content-center" 
                                            style="width: 35px; height: 35px; background: #e0e0e0; border-radius: 8px;">
                                        <i class="fas fa-user-tie text-secondary"></i>
                                    </div>
                                    <span class="font-weight-bold text-dark">{{ $dosen->nama }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge-prodi">{{ $dosen->prodi }}</span>
                            </td>
                            <td>
                                <div class="action-btn-group">
                                    <a href="{{ route('admin.dosen.edit', $dosen->id) }}" class="btn-circle btn-edit" title="Ubah Data">
                                        <i class="fas fa-pen-nib"></i>
                                    </a>
                                    <form action="{{ route('admin.dosen.destroy', $dosen->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn-circle btn-delete" 
                                                onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')"
                                                title="Hapus Data">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fas fa-folder-open fa-3x mb-3 opacity-25"></i>
                                    <p class="mb-0">Tidak ada data dosen ditemukan.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($dosens->hasPages())
        <div class="card-footer bg-white border-top-0 py-4">
            <div class="d-flex justify-content-end">
                {{ $dosens->withQueryString()->links() }}
            </div>
        </div>
        @endif
    </div>
</div>
@stop