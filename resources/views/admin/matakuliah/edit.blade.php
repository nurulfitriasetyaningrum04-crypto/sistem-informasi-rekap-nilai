@extends('adminlte::page')

@section('title', 'Edit Mata Kuliah')

@section('css')
<style>
    :root {
        --primary-indigo: #4b0082;
        --secondary-indigo: #6a1b9a;
        --accent-orange: #ff9f43;
        --bg-light: #f4f7f6;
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

    /* Card Styling */
    .card {
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05) !important;
        max-width: 700px;
        margin: auto;
    }

    .card-header {
        background: linear-gradient(135deg, var(--secondary-indigo), var(--primary-indigo));
        color: #fff;
        border-bottom: none;
        padding: 25px !important;
        border-radius: 20px 20px 0 0 !important;
    }

    .card-header h5 {
        font-weight: 700;
        letter-spacing: 0.5px;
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
    }

    label i {
        margin-right: 8px;
        color: var(--primary-indigo);
        font-size: 0.8rem;
    }

    .form-control {
        border-radius: 12px;
        padding: 12px 16px;
        height: auto;
        border: 1px solid #dfe6e9;
        background-color: #fdfdfd;
        transition: all 0.3s;
    }

    .form-control:focus {
        border-color: var(--primary-indigo);
        box-shadow: 0 0 0 4px rgba(75, 0, 130, 0.1);
        background-color: #fff;
    }

    .helper-text {
        font-size: 0.75rem;
        color: #b2bec3;
        margin-top: 6px;
        font-style: italic;
    }

    /* Button Styling */
    .btn-update {
        background: linear-gradient(135deg, var(--primary-indigo), var(--secondary-indigo));
        color: #fff;
        font-weight: 700;
        border: none;
        border-radius: 12px;
        padding: 12px 25px;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(75, 0, 130, 0.2);
    }

    .btn-update:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(75, 0, 130, 0.3);
        color: #fff;
    }

    .btn-back {
        border-radius: 12px;
        padding: 12px 25px;
        background-color: #f1f2f6;
        border: none;
        color: #636e72;
        font-weight: 600;
        transition: all 0.3s;
    }

    .btn-back:hover {
        background-color: #dfe4ea;
        color: #2d3436;
    }

    .button-group {
        margin-top: 40px;
        display: flex;
        gap: 12px;
        border-top: 1px solid #f1f2f6;
        padding-top: 25px;
    }

    /* Alert Styling */
    .alert-danger {
        border-radius: 15px;
        border: none;
        background-color: #fff5f5;
        color: #c0392b;
        border-left: 5px solid #e74c3c;
    }

    .badge-info-edit {
        background-color: rgba(75, 0, 130, 0.1);
        color: var(--primary-indigo);
        padding: 8px 15px;
        border-radius: 10px;
        font-size: 0.85rem;
        display: inline-block;
        margin-bottom: 20px;
    }
</style>
@stop

@section('content_header')
<div class="header-title px-2 mt-3 text-center">
    <h1 class="fw-bold mb-1">Edit Data Mata Kuliah</h1>
    <p class="text-muted">
        Silakan ubah data mata kuliah yang dipilih.
    </p>
</div>
@stop

@section('content')
<div class="container-fluid pb-5">
    
    <div class="card">
        <div class="card-header text-center">
            <h5 class="mb-0 text-uppercase"><i class="fas fa-edit mr-2"></i> Form Edit Data Mata Kuliah</h5>
        </div>

        <div class="card-body">
            
            <div class="text-center">
                <span class="badge-info-edit">
                    <i class="fas fa-info-circle mr-1"></i> Data yang sedang diedit: <strong>{{ $matakuliah->nama_mk }}</strong>
                </span>
            </div>

            {{-- ERROR VALIDATION --}}
            @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mb-4 shadow-sm">
                <div class="d-flex align-items-center">
                    <i class="fas fa-exclamation-triangle mr-3"></i>
                    <ul class="mb-0 list-unstyled">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            @endif

            <form action="{{ route('admin.matakuliah.update', $matakuliah->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group mb-4">
                            <label><i class="fas fa-fingerprint"></i> Kode Mata Kuliah</label>
                            <input type="text"
                                    name="kode_mk"
                                    class="form-control"
                                    value="{{ old('kode_mk', $matakuliah->kode_mk) }}"
                                    placeholder="Kode Mata kuliah"
                                    required>
                            <div class="helper-text">Kode Mata kuliah yang digunakan pada program studi.</div>
                        </div>

                        <div class="form-group mb-4">
                            <label><i class="fas fa-paragraph"></i> Nama Mata Kuliah</label>
                            <input type="text"
                                    name="nama_mk"
                                    class="form-control"
                                    value="{{ old('nama_mk', $matakuliah->nama_mk) }}"
                                    placeholder="Nama Mata Kuliah"
                                    required>
                        </div>

                        <div class="form-group mb-4">
                            <label><i class="fas fa-layer-group"></i> Jumlah SKS</label>
                            <div class="input-group">
                                <input type="number"
                                        name="sks"
                                        class="form-control"
                                        value="{{ old('sks', $matakuliah->sks) }}"
                                        min="1"
                                        max="8"
                                        placeholder="Jumalah SKS"
                                        required>
                                <div class="input-group-append">
                                    <span class="input-group-text bg-white" style="border-radius: 0 12px 12px 0; border-left: none; font-weight: bold; color: var(--primary-indigo);">SKS</span>
                                </div>
                            </div>
                            <div class="helper-text">Jumlah satuan kredit semester (SKS).</div>
                        </div>
                    </div>
                </div>

                <div class="button-group justify-content-center">
                    <button type="submit" class="btn btn-update">
                        <i class="fas fa-sync-alt mr-2"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.matakuliah.index') }}" class="btn btn-back">
                        <i class="fas fa-arrow-left mr-2"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@stop