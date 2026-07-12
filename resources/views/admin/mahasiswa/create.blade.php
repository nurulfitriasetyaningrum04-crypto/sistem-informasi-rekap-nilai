@extends('adminlte::page')

@section('title', 'Tambah Mahasiswa')

@section('css')
<style>
    :root {
        --amikom-purple: #4b0082;
        --amikom-gradient: linear-gradient(135deg, #4b0082, #6a1b9a);
        --input-focus: rgba(75, 0, 130, 0.15);
    }

    /* Page Background */
    body {
        background-color: #f4f7f6 !important;
    }

    /* Card Styling */
    .card-form {
        border-radius: 20px;
        border: none;
        box-shadow: 0 15px 35px rgba(0,0,0,0.05);
        overflow: hidden;
        margin-top: 20px;
    }

    .card-form .card-header {
        background: #fff;
        border-bottom: 1px solid #f1f2f6;
        padding: 25px 30px;
    }

    .card-form .card-title {
        font-weight: 800;
        color: #2d3436;
        font-size: 1.25rem;
    }

    /* Form Layout */
    .form-container {
        max-width: 650px;
        margin: 0 auto;
        padding: 20px 0;
    }

    /* Custom Labels */
    label {
        font-weight: 700;
        color: #4b4b4b;
        font-size: 0.9rem;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
    }

    label i {
        color: var(--amikom-purple);
        width: 25px;
        font-size: 1rem;
    }

    /* Input Styling */
    .form-control-custom {
        border-radius: 12px;
        padding: 12px 18px;
        border: 1px solid #e0e0e0;
        background-color: #fdfdfd;
        height: auto;
        transition: all 0.3s ease;
        font-size: 0.95rem;
    }

    .form-control-custom:focus {
        border-color: var(--amikom-purple);
        background-color: #fff;
        box-shadow: 0 0 0 4px var(--input-focus);
        outline: none;
    }

    .form-group {
        margin-bottom: 25px;
    }

    /* Error Text */
    .invalid-feedback {
        font-weight: 600;
        margin-top: 8px;
        margin-left: 5px;
    }

    /* Buttons */
    .btn-group-custom {
        display: flex;
        gap: 15px;
        margin-top: 40px;
        padding-top: 25px;
        border-top: 1px solid #f1f2f6;
    }

    .btn-save {
        background: var(--amikom-gradient);
        color: #fff;
        border: none;
        border-radius: 12px;
        padding: 12px 30px;
        font-weight: 700;
        flex: 2;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(75, 0, 130, 0.2);
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(75, 0, 130, 0.3);
        color: #fff;
    }

    .btn-back {
        background: #fff;
        color: #636e72;
        border: 1px solid #e0e0e0;
        border-radius: 12px;
        padding: 12px 25px;
        font-weight: 600;
        flex: 1;
        transition: all 0.2s;
    }

    .btn-back:hover {
        background: #f8f9fa;
        color: #2d3436;
    }

    /* Alert Styling */
    .alert-error {
        border-radius: 15px;
        border: none;
        background: #fff5f5;
        color: #c0392b;
        border-left: 5px solid #e74c3c;
    }
</style>
@stop

@section('content_header')
<div class="container-fluid">
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1 class="m-0 font-weight-bold">Tambah Mahasiswa</h1>
            <p class="text-muted">Lengkapi data mahasiswa untuk ditambahkan ke dalam sistem.</p>
        </div>
    </div>
</div>
@stop

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">

            @if ($errors->any())
            <div class="alert alert-error alert-dismissible fade show mb-4 shadow-sm" role="alert">
                <div class="d-flex align-items-center">
                    <i class="fas fa-exclamation-circle mr-3 fa-lg"></i>
                    <div>
                        <strong>Terdapat Kesalahan:</strong>
                        <ul class="mb-0 mt-1 pl-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            @endif

            <div class="card card-form shadow-lg">
                <div class="card-header">
                    <h3 class="card-title">Form Tambah Data Mahasiswa</h3>
                </div>

                <div class="card-body p-4 p-md-5">
                    <div class="form-container">
                        <form action="{{ route('admin.mahasiswa.store') }}" method="POST">
                            @csrf

                            <div class="form-group">
                                <label><i class="fas fa-id-card"></i> Nomor Induk Mahasiswa (NIM)</label>
                                <input type="text" name="nim" 
                                        class="form-control-custom w-100 @error('nim') is-invalid @enderror"
                                        placeholder="NIM"
                                        value="{{ old('nim') }}" required>
                                @error('nim')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label><i class="fas fa-user"></i> Nama Lengkap</label>
                                <input type="text" name="nama" 
                                        class="form-control-custom w-100 @error('nama') is-invalid @enderror"
                                        placeholder="Nama Mahasiswa"
                                        value="{{ old('nama') }}" required>
                                @error('nama')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label><i class="fas fa-graduation-cap"></i> Program Studi</label>
                                <input type="text" name="prodi" 
                                        class="form-control-custom w-100 @error('prodi') is-invalid @enderror"
                                        placeholder="Program Studi"
                                        value="{{ old('prodi') }}" required>
                                @error('prodi')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label><i class="fas fa-calendar-alt"></i> Tahun Angkatan</label>
                                <input type="number" name="angkatan" 
                                        class="form-control-custom w-100 @error('angkatan') is-invalid @enderror"
                                        placeholder="Tahun Angkatan"
                                        value="{{ old('angkatan') }}" required>
                                @error('angkatan')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="btn-group-custom">
                                <a href="{{ route('admin.mahasiswa.index') }}" class="btn btn-back">
                                    <i class="fas fa-chevron-left mr-2"></i> Batal
                                </a>
                                <button type="submit" class="btn btn-save">
                                    <i class="fas fa-check-circle mr-2"></i> Simpan Data Mahasiswa
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <p class="text-center text-muted mt-4 small">
                &copy; {{ date('Y') }} - Universitas Amikom Yogyakarta
            </p>
        </div>
    </div>
</div>
@stop