@extends('adminlte::page')

@section('title', 'Rekap Nilai')

@section('content_header')
<h1>Rekap Nilai Mahasiswa</h1>
@stop


@section('content')

<div class="card">

<div class="card-header d-flex justify-content-between align-items-center">

<h3 class="card-title">Data Rekap Nilai</h3>

<form action="{{ route('dosen.kunci') }}" method="POST">
@csrf
<button class="btn btn-danger btn-sm">
<i class="fas fa-lock"></i> Kunci Nilai
</button>
</form>

</div>


<div class="card-body">

<table class="table table-bordered table-striped table-hover">

<thead class="bg-purple text-white">
<tr>
<th>No</th>
<th>Mahasiswa</th>
<th>Kelas</th>
<th>Mata Kuliah</th>
<th>Nilai Akhir</th>
<th>Grade</th>
<th>Ranking</th>
</tr>
</thead>


<tbody>

@forelse($nilai as $index => $n)

<tr>

<td>{{ $index + 1 }}</td>

<td>{{ $n->mahasiswa->nama ?? '-' }}</td>

<td>{{ $n->kelas->nama_kelas ?? '-' }}</td>

<td>{{ $n->kelas->matakuliah->nama_mk ?? '-' }}</td>

<td>
<span class="badge badge-info">
{{ $n->nilai_akhir ?? '-' }}
</span>
</td>

<td>

@if($n->grade == 'A')
<span class="badge badge-success">A</span>

@elseif($n->grade == 'B')
<span class="badge badge-primary">B</span>

@elseif($n->grade == 'C')
<span class="badge badge-warning">C</span>

@elseif($n->grade == 'D')
<span class="badge badge-danger">D</span>

@else
<span class="badge badge-secondary">E</span>
@endif

</td>

<td>
{{ $index + 1 }}
</td>

</tr>

@empty

<tr>
<td colspan="7" class="text-center">
Belum ada data nilai
</td>
</tr>

@endforelse

</tbody>

</table>

</div>

</div>

@stop