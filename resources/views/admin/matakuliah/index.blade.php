@extends('adminlte::page')

@section('title', 'Mata Kuliah')

@section('css')
<style>
    :root {
        --primary-indigo: #4b0082;
        --secondary-indigo: #6a1b9a;
        --accent-purple: #f3e5f5;
        --bg-light: #f8f9fa;
        --text-dark: #2d3436;
    }

    body {
        background-color: var(--bg-light) !important;
        font-family: 'Inter', sans-serif;
    }

    /* Header Styling */
    .header-title h1 {
        color: var(--text-dark);
        font-weight: 800;
        letter-spacing: -0.5px;
    }

    /* Custom Buttons */
    .btn-add {
        background: linear-gradient(135deg, var(--primary-indigo), var(--secondary-indigo));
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
    }

    /* Search Box & Controls */
    .search-box {
        border-radius: 12px 0 0 12px !important;
        border: 1px solid #dfe6e9;
        padding: 10px 15px;
        height: auto;
    }

    .btn-search {
        border-radius: 0 12px 12px 0 !important;
        background-color: var(--primary-indigo);
        border-color: var(--primary-indigo);
        padding: 10px 20px;
    }

    .btn-reset {
        border-radius: 12px;
        padding: 10px 20px;
        background-color: #f1f2f6;
        border: none;
        color: #636e72;
        font-weight: 600;
    }

    /* Card Styling */
    .card {
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05) !important;
    }

    .card-header {
        background-color: #fff !important;
        border-bottom: 1px solid #f1f2f6 !important;
        padding: 20px 25px !important;
    }

    .card-header h5 {
        font-weight: 700;
        color: var(--text-dark);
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
    .table thead th {
        background-color: #fff;
        color: #b2bec3;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 1px;
        font-weight: 700;
        border-bottom: 2px solid #f1f2f6;
        text-align: center;
        padding: 15px;
    }

    .table tbody td {
        padding: 18px 15px;
        color: #2d3436;
        font-size: 0.95rem;
        border-bottom: 1px solid #f1f2f6;
    }

    .table tbody tr:hover {
        background-color: #fafafa !important;
    }

    .kode-mk-badge {
        background-color: var(--accent-purple);
        color: var(--primary-indigo);
        padding: 5px 12px;
        border-radius: 8px;
        font-weight: 700;
        font-family: 'Monaco', monospace;
        font-size: 0.85rem;
    }

    .badge-sks {
        background-color: #e3f2fd;
        color: #007bff;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 700;
    }

    /* Action Buttons */
    .btn-action {
        width: 38px;
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        transition: all 0.2s;
    }

    .btn-edit {
        background-color: #fff4e5;
        color: #ff9800;
    }

    .btn-edit:hover {
        background-color: #ff9800;
        color: #fff;
    }

    .btn-delete {
        background-color: #ffe5e5;
        color: #f44336;
        border: none;
    }

    .btn-delete:hover {
        background-color: #f44336;
        color: #fff;
    }

    /* Alert Success */
    .alert-success {
        border-radius: 15px;
        border: none;
        background-color: #d4edda;
        color: #155724;
        border-left: 5px solid #28a745;
    }
</style>
@stop

@section('content_header')
<div class="header-title px-2 mt-3">
    <h1 class="fw-bold mb-1">Data Mata Kuliah</h1>
    <p class="text-muted text-sm">
        Halaman untuk mengelola data mata kuliah pada sistem.
    </p>
</div>
@stop

@section('content')

<div class="container-fluid">
    {{-- ALERT SUCCESS --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4">
        <div class="d-flex align-items-center">
            <i class="fas fa-check-circle mr-2"></i>
            <span>{{ session('success') }}</span>
        </div>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    <div class="d-flex justify-content-between mb-4 flex-wrap align-items-center">
        <a href="{{ route('admin.matakuliah.create') }}" class="btn btn-add">
            <i class="fas fa-plus-circle mr-2"></i> Tambah Mata Kuliah
        </a>

        <form method="GET" class="d-flex align-items-center">
            <div class="input-group">
                <input type="text" 
                        name="search" 
                        class="form-control search-box" 
                        placeholder="Cari berdasarkan kode atau nama mata kuliah"
                        value="{{ request('search') }}">
                <div class="input-group-append">
                    <button class="btn btn-search btn-primary" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
            <a href="{{ route('admin.matakuliah.index') }}" class="btn btn-reset ml-2">
                Atur Ulang
            </a>
        </form>
    </div>

    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center bg-white">
            <h5 class="mb-0">Daftar Mata Kuliah</h5>                
            <span class="badge badge-light border px-4 py-2 total-badge">
                Total Data : {{ $matakuliah->total() }}
            </span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th width="80">No</th>
                            <th width="180">Kode MK</th>
                            <th class="text-left">Nama Mata Kuliah</th>
                            <th width="120">SKS</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($matakuliah as $mk)
                        <tr>
                            <td class="text-center font-weight-bold text-muted">
                                {{ ($matakuliah->currentPage() - 1) * $matakuliah->perPage() + $loop->iteration }}
                            </td>
                            <td class="text-center">
                                <span class="kode-mk-badge">{{ $mk->kode_mk }}</span>
                            </td>
                            <td class="text-left">
                                <div class="font-weight-bold text-dark">{{ $mk->nama_mk }}</div>
                            </td>
                            <td class="text-center">
                                <span class="badge-sks">{{ $mk->sks }} SKS</span>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('admin.matakuliah.edit',$mk->id) }}"
                                        class="btn btn-action btn-edit mr-2" 
                                        title="Edit Data">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>

                                    <form action="{{ route('admin.matakuliah.destroy',$mk->id) }}"
                                            method="POST" 
                                            class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-action btn-delete"
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus data mata kuliah ini?')"
                                                title="Hapus Data">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <img src="https://illustrations.popsy.co/purple/searching.svg" alt="Empty" style="width: 150px; opacity: 0.5;">
                                <p class="mt-3 text-muted">Data mata kuliah belum tersedia.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        @if($matakuliah->hasPages())
        <div class="card-footer bg-white border-top-0 d-flex justify-content-center">
            {{ $matakuliah->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>

@stop