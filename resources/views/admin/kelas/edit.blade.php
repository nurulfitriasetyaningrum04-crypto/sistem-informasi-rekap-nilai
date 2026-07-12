@extends('adminlte::page')

@section('title', 'Edit Kelas')

@section('css')
<style>
    :root {
        --primary-indigo: #4b0082;
        --secondary-indigo: #6a1b9a;
        --soft-indigo: #f4efff;
        --text-dark: #2d3436;
        --warning-gold: #ffa000;
    }

    body {
        background-color: #f8f9fa !important;
    }

    /* Card Styling */
    .card-custom {
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        overflow: hidden;
        max-width: 800px;
        margin: 20px auto;
    }

    .card-custom .card-header {
        background: linear-gradient(135deg, var(--primary-indigo), var(--secondary-indigo)); /* Sedikit berbeda untuk membedakan Edit vs Tambah */
        color: white;
        padding: 20px 25px;
        border-bottom: none;
    }

    /* Form Elements */
    .form-group label {
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 8px;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
    }

    .form-group label i {
        margin-right: 8px;
        color: var(--primary-indigo);
        width: 20px;
    }

    .form-control {
        border-radius: 12px;
        border: 1px solid #dfe6e9;
        padding: 12px 15px;
        height: auto;
        transition: all 0.3s;
    }

    .form-control:focus {
        border-color: var(--secondary-indigo);
        box-shadow: 0 0 0 0.2rem rgba(106, 27, 154, 0.1);
    }

    /* Button Styling */
    .btn-update {
        background: linear-gradient(135deg, #1e3799, var(--primary-indigo));
        color: #fff;
        font-weight: 700;
        border: none;
        border-radius: 12px;
        padding: 12px 30px;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(30, 55, 153, 0.2);
    }

    .btn-update:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(30, 55, 153, 0.3);
        color: #fff;
    }

    .btn-cancel {
        border-radius: 12px;
        padding: 12px 25px;
        font-weight: 600;
        background: #f1f2f6;
        color: #636e72;
        border: none;
    }

    .btn-cancel:hover {
        background: #dfe6e9;
        color: #2d3436;
    }

    /* Badge Info */
    .info-badge {
        background: var(--soft-indigo);
        color: var(--primary-indigo);
        padding: 5px 15px;
        border-radius: 30px;
        font-size: 0.8rem;
        font-weight: 600;
    }
</style>
@stop

@section('content_header')
<div class="d-flex align-items-center px-2 mt-3">
    <a href="{{ route('admin.kelas.index') }}" class="btn btn-link text-muted p-0 mr-3">
        <i class="fas fa-arrow-left fa-lg"></i>
    </a>
    <div>
        <h1 class="fw-bold mb-0">Edit Data Kelas</h1>
        <p class="text-muted mb-0">Ubah data kelas yang dipilih.</p>
    </div>
</div>
@stop

@section('content')
<div class="container-fluid">
    <div class="card card-custom">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">
                <i class="fas fa-edit mr-2"></i> Form Edit Data Kelas
            </h3>
            <span class="info-badge">{{ $kelas->nama_kelas }}</span>
        </div>

        <div class="card-body p-4">
            {{-- VALIDATION ERROR --}}
            @if ($errors->any())
            <div class="alert alert-danger shadow-sm border-0 mb-4" style="border-radius: 15px;">
                <div class="d-flex align-items-center mb-2">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <strong>Terjadi Kesalahan:</strong>
                </div>
                <ul class="mb-0 pl-4 small">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('admin.kelas.update', $kelas->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    {{-- Nama Kelas --}}
                    <div class="col-12 mb-4">
                        <div class="form-group">
                            <label><i class="fas fa-chalkboard"></i> Nama Kelas</label>
                            <input type="text"
                                    name="nama_kelas"
                                    class="form-control"
                                    value="{{ old('nama_kelas', $kelas->nama_kelas) }}"
                                    placeholder="Nama Kelas"
                                    required>
                            </div>
                    </div>

                    {{-- Mata Kuliah --}}
                    <div class="col-md-6 mb-4">
                        <div class="form-group">
                            <label><i class="fas fa-book-open"></i> Mata Kuliah</label>
                            <select name="mata_kuliah_id" class="form-control select2" required>
                                <option value="" disabled>Pilih mata kuliah</option>
                                @foreach($matakuliah as $mk)
                                <option value="{{ $mk->id }}"
                                    {{ old('mata_kuliah_id', $kelas->mata_kuliah_id) == $mk->id ? 'selected' : '' }}>
                                    {{ $mk->nama_mk }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Dosen --}}
                    <div class="col-md-6 mb-4">
                        <div class="form-group">
                            <label><i class="fas fa-user-tie"></i> Dosen Pengampu</label>
                            <select name="dosen_id" class="form-control select2" required>
                                <option value="" disabled>Pilih Dosen</option>
                                @foreach($dosen as $d)
                                <option value="{{ $d->id }}"
                                    {{ old('dosen_id', $kelas->dosen_id) == $d->id ? 'selected' : '' }}>
                                    {{ $d->nama }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="alert alert-light border-0 mt-2" style="border-radius: 12px; background: #fdfaf3;">
                    <small class="text-muted">
                        <i class="fas fa-info-circle mr-1 text-warning"></i> 
                        Pastikan data kelas yang diperbarui telah sesuai.
                    </small>
                </div>

                <hr class="my-4" style="border-top: 1px dashed #dfe6e9;">

                <div class="d-flex justify-content-end align-items-center">
                    <a href="{{ route('admin.kelas.index') }}" class="btn btn-cancel mr-3">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-update">
                        <i class="fas fa-sync-alt mr-2"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@stop