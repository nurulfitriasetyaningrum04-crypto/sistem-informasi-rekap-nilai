@extends('adminlte::page')

@section('title', 'Tambah Kelas')

@section('css')
<style>
    :root {
        --primary-indigo: #4b0082;
        --secondary-indigo: #6a1b9a;
        --soft-indigo: #f4efff;
        --text-dark: #2d3436;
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
        background: linear-gradient(135deg, var(--primary-indigo), var(--secondary-indigo));
        color: white;
        padding: 20px 25px;
        border-bottom: none;
    }

    .card-custom .card-title {
        font-weight: 700;
        font-size: 1.15rem;
        letter-spacing: 0.5px;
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

    select.form-control {
        cursor: pointer;
    }

    /* Button Styling */
    .btn-save {
        background: linear-gradient(135deg, var(--primary-indigo), var(--secondary-indigo));
        color: #fff;
        font-weight: 700;
        border: none;
        border-radius: 12px;
        padding: 12px 30px;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(75, 0, 130, 0.2);
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(75, 0, 130, 0.3);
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

    /* Validation Alert */
    .alert-validation {
        border-radius: 15px;
        background-color: #fff5f5;
        border-left: 5px solid #ff7675;
        color: #d63031;
    }
</style>
@stop

@section('content_header')
<div class="d-flex align-items-center px-2 mt-3">
    <a href="{{ route('admin.kelas.index') }}" class="btn btn-link text-muted p-0 mr-3">
        <i class="fas fa-arrow-left fa-lg"></i>
    </a>
    <div>
        <h1 class="fw-bold mb-0">Tambah Kelas</h1>
        <p class="text-muted mb-0">Lengkapi data kelas untuk ditambahkan ke dalam sistem.</p>
    </div>
</div>
@stop

@section('content')
<div class="container-fluid">
    <div class="card card-custom">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-edit mr-2"></i> Form Tambah Data Kelas
            </h3>
        </div>

        <div class="card-body p-4">
            {{-- ERROR VALIDATION --}}
            @if ($errors->any())
            <div class="alert alert-validation mb-4 p-3 shadow-sm">
                <div class="d-flex align-items-center mb-2">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    <strong>Terdapat kesalahan pada data yang dimasukkan:</strong>
                </div>
                <ul class="mb-0 pl-4">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('admin.kelas.store') }}" method="POST">
                @csrf

                <div class="row">
                    {{-- Nama Kelas --}}
                    <div class="col-12 mb-4">
                        <div class="form-group">
                            <label><i class="fas fa-tag"></i> Nama Kelas</label>
                            <input type="text"
                                    name="nama_kelas"
                                    class="form-control"
                                    placeholder="Nama Kelas"
                                    value="{{ old('nama_kelas') }}"
                                    required>
                        </div>
                    </div>

                    {{-- Mata Kuliah --}}
                    <div class="col-md-6 mb-4">
                        <div class="form-group">
                            <label><i class="fas fa-book"></i> Mata Kuliah</label>
                            <select name="mata_kuliah_id" class="form-control select2" required>
                                <option value="" disabled selected>Pilih mata kuliah</option>
                                @foreach($matakuliah as $mk)
                                <option value="{{ $mk->id }}" {{ old('mata_kuliah_id') == $mk->id ? 'selected' : '' }}>
                                    {{ $mk->nama_mk }} ({{ $mk->kode_mk }})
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
                                <option value="" disabled selected>Pilih dosen pengampu</option>
                                @foreach($dosen as $d)
                                <option value="{{ $d->id }}" {{ old('dosen_id') == $d->id ? 'selected' : '' }}>
                                    {{ $d->nama }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <hr class="my-4" style="border-top: 1px dashed #dfe6e9;">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.kelas.index') }}" class="btn btn-cancel mr-2">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-save">
                        <i class="fas fa-save mr-2"></i> Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@stop