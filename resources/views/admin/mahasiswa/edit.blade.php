@extends('adminlte::page')

@section('title', 'Edit Mahasiswa')

@section('css')
<style>
    :root {
        --amikom-purple: #4b0082;
        --amikom-gradient: linear-gradient(135deg, #4b0082, #6a1b9a);
        --input-focus: rgba(75, 0, 130, 0.15);
        --bg-readonly: #f8f9fa;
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

    /* Readonly Styling */
    .form-control-custom:read-only {
        background-color: var(--bg-readonly);
        color: #95a5a6;
        cursor: not-allowed;
        border-style: dashed;
    }

    .form-group {
        margin-bottom: 25px;
    }

    /* Buttons */
    .btn-group-custom {
        display: flex;
        gap: 15px;
        margin-top: 40px;
        padding-top: 25px;
        border-top: 1px solid #f1f2f6;
    }

    .btn-update {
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

    .btn-update:hover {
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
            <h1 class="m-0 font-weight-bold text-dark">Edit Data Mahasiswa</h1>
            <p class="text-muted">Perbarui informasi profil mahasiswa yang dipilih.</p>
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
                        <strong>Terjadi Kesalahan:</strong>
                        <ul class="mb-0 mt-1 pl-3 small">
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
                    <h3 class="card-title">Form Perubahan Data Mahasiswa</h3>
                </div>

                <div class="card-body p-4 p-md-5">
                    <div class="form-container">
                        <form action="{{ route('admin.mahasiswa.update', $mahasiswa->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label><i class="fas fa-id-card"></i> NIM (Permanen)</label>
                                <input type="text" name="nim" 
                                        class="form-control-custom w-100"
                                        value="{{ old('nim', $mahasiswa->nim) }}" readonly 
                                        title="NIM tidak dapat diubah">
                                <small class="text-muted mt-1 d-block italic">NIM merupakan identitas unik dan tidak dapat disunting.</small>
                            </div>

                            <div class="form-group">
                                <label><i class="fas fa-user"></i> Nama Mahasiswa</label>
                                <input type="text" name="nama" 
                                        class="form-control-custom w-100 @error('nama') is-invalid @enderror"
                                        placeholder="Nama Lengkap"
                                        value="{{ old('nama', $mahasiswa->nama) }}" required>
                                @error('nama')
                                    <span class="invalid-feedback font-weight-bold">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label><i class="fas fa-graduation-cap"></i> Program Studi</label>
                                <input type="text" name="prodi" 
                                        class="form-control-custom w-100 @error('prodi') is-invalid @enderror"
                                        placeholder="Jurusan"
                                        value="{{ old('prodi', $mahasiswa->prodi) }}" required>
                                @error('prodi')
                                    <span class="invalid-feedback font-weight-bold">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label><i class="fas fa-calendar-alt"></i> Angkatan</label>
                                <input type="number" name="angkatan" 
                                        class="form-control-custom w-100 @error('angkatan') is-invalid @enderror"
                                        placeholder="Tahun Angkatan"
                                        value="{{ old('angkatan', $mahasiswa->angkatan) }}" required>
                                @error('angkatan')
                                    <span class="invalid-feedback font-weight-bold">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="btn-group-custom">
                                <a href="{{ route('admin.mahasiswa.index') }}" class="btn btn-back">
                                    <i class="fas fa-times mr-2"></i> Batal
                                </a>
                                <button type="submit" class="btn btn-update">
                                    <i class="fas fa-save mr-2"></i> Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <p class="text-center text-muted mt-4 small">
                Data terakhir diperbarui pada: {{ $mahasiswa->updated_at->format('d M Y, H:i') }}
            </p>
        </div>
    </div>
</div>
@stop