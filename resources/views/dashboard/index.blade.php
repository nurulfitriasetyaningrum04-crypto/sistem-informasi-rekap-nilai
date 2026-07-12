@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold mb-6">Dashboard Admin</h1>

<div class="grid grid-cols-3 gap-6">

<div class="bg-white p-6 shadow rounded">
<h3 class="text-lg">Total Mahasiswa</h3>
<p class="text-3xl font-bold">{{ $mahasiswa ?? 0 }}</p>
</div>

<div class="bg-white p-6 shadow rounded">
<h3 class="text-lg">Total Dosen</h3>
<p class="text-3xl font-bold">{{ $dosen ?? 0 }}</p>
</div>

<div class="bg-white p-6 shadow rounded">
<h3 class="text-lg">Total Mata Kuliah</h3>
<p class="text-3xl font-bold">{{ $matakuliah ?? 0 }}</p>
</div>

</div>

@endsection