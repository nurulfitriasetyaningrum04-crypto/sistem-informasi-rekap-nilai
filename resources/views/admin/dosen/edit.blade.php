@extends('adminlte::page')

@section('title', 'Edit Dosen')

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

    /* Card Styling */
    .card {
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05) !important;
        overflow: hidden;
        max-width: 700px;
        margin: 20px auto;
    }

    .card-header {
        background: #fff !important;
        border-bottom: 1px solid #f1f2f6 !important;
        padding: 25px !important;
    }

    .card-header h5 {
        font-weight: 700;
        color: var(--text-dark);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .card-header h5 i {
        color: #f39c12; /* Warna kuning/orange untuk menandakan mode edit */
    }

    .card-body {
        padding: 40px !important;
    }

    /* Form Styling */
    label {
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 8px;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    label i {
        color: var(--secondary-purple);
        width: 20px;
        text-align: center;
    }

    .form-control {
        border-radius: 12px;
        border: 1px solid #dfe6e9;
        padding: 12px 18px;
        height: auto;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background-color: #fafafa;
    }

    .form-control:focus {
        background-color: #fff;
        border-color: var(--primary-purple);
        box-shadow: 0 0 0 4px rgba(75, 0, 130, 0.1);
        outline: none;
    }

    .form-group {
        margin-bottom: 25px;
    }

    /* Button Styling */
    .btn-update {
        background: linear-gradient(135deg, #2ecc71, #27ae60); /* Warna hijau untuk menandakan perubahan positif/update */
        color: #fff;
        font-weight: 600;
        border: none;
        border-radius: 12px;
        padding: 12px 30px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(46, 204, 113, 0.2);
    }

    .btn-update:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(46, 204, 113, 0.3);
        color: #fff;
        opacity: 0.9;
    }

    .btn-cancel {
        border-radius: 12px;
        padding: 12px 25px;
        font-weight: 600;
        background-color: #f1f2f6;
        border: none;
        color: #636e72;
        transition: 0.3s;
    }

    .btn-cancel:hover {
        background-color: #dfe4ea;
        color: #2f3542;
    }

    .card-footer {
        background: #fff !important;
        border-top: 1px solid #f1f2f6 !important;
        padding: 25px 40px !important;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }

    /* Validation Styling */
    .alert-validation {
        border-radius: 15px;
        border: none;
        background-color: #fff5f5;
        color: #c53030;
        border-left: 5px solid #fc8181;
        padding: 15px 20px;
    }
</style>
@stop

@section('content_header')
<div class="header-title px-2 mt-3 text-center">
    <h1 class="fw-bold mb-1">Edit Data Dosen</h1>
    <small>Perbarui informasi dosen dengan data yang valid dan terbaru.</small>
</div>
@stop

@section('content')

<div class="container-fluid pb-5">
    <div class="card shadow-sm">
        <div class="card-header">
            <h5><i class="fas fa-edit"></i> Ubah Profil Dosen</h5>
        </div>

        <form action="{{ route('admin.dosen.update', $dosen->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card-body">
                {{-- VALIDATION ERROR --}}
                @if ($errors->any())
                <div class="alert alert-validation alert-dismissible fade show mb-4 shadow-sm">
                    <div class="d-flex align-items-center mb-2">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        <strong>Terjadi Kesalahan:</strong>
                    </div>
                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                @endif

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="nip"><i class="fas fa-id-card"></i> Nomor Induk Pegawai (NIP)</label>
                            <input type="text"
                                    id="nip"
                                    name="nip"
                                    class="form-control"
                                    placeholder="Masukkan NIP"
                                    value="{{ old('nip', $dosen->nip) }}"
                                    required>
                        </div>

                        <div class="form-group">
                            <label for="nama"><i class="fas fa-user-tie"></i> Nama Lengkap</label>
                            <input type="text"
                                    id="nama"
                                    name="nama"
                                    class="form-control"
                                    placeholder="Masukkan Nama Dosen"
                                    value="{{ old('nama', $dosen->nama) }}"
                                    required>
                        </div>

                        <div class="form-group mb-0">
                            <label for="prodi"><i class="fas fa-graduation-cap"></i> Program Studi</label>
                            <input type="text"
                                    id="prodi"
                                    name="prodi"
                                    class="form-control"
                                    placeholder="Masukkan Program Studi"
                                    value="{{ old('prodi', $dosen->prodi) }}"
                                    required>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <a href="{{ route('admin.dosen.index') }}" class="btn btn-cancel">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali
                </a>
                <button type="submit" class="btn btn-update">
                    <i class="fas fa-sync-alt mr-1"></i> Perbarui Data
                </button>
            </div>
        </form>
    </div>
</div>

@stop