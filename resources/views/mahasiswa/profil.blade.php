@extends('adminlte::page')

@section('title','Profil Mahasiswa')

@section('content_header')
<h1 class="font-weight-bold">Profil Mahasiswa</h1>
@stop

@section('content')
<div class="card shadow">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">{{ $mahasiswa->nama ?? '-' }}</h5>
    </div>
    <div class="card-body">
        <table class="table table-borderless">
            <tr>
                <th>NIM</th>
                <td>{{ $mahasiswa->nim ?? '-' }}</td>
            </tr>
            <tr>
                <th>Nama</th>
                <td>{{ $mahasiswa->nama ?? '-' }}</td>
            </tr>
            <tr>
                <th>Program Studi</th>
                <td>{{ $mahasiswa->prodi ?? '-' }}</td>
            </tr>
            <tr>
                <th>Angkatan</th>
                <td>{{ $mahasiswa->angkatan ?? '-' }}</td>
            </tr>
        </table>

        <a href="{{ route('mahasiswa.editProfil', $mahasiswa->id) }}" class="btn btn-warning mt-3">
            <i class="fas fa-edit"></i> Edit Profil
        </a>
    </div>
</div>
@stop