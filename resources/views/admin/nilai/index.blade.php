@extends('adminlte::page')

@section('title', 'Daftar Nilai')

@section('content_header')
<h1>Daftar Nilai Mahasiswa</h1>
@stop


@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
{{ session('success') }}
<button type="button" class="close" data-dismiss="alert">
<span>&times;</span>
</button>
</div>
@endif


<div class="card card-info">

<div class="card-header">
<h3 class="card-title">Data Nilai Mahasiswa</h3>

<div class="card-tools">
<a href="{{ route('admin.nilai.create') }}" class="btn btn-success btn-sm">
<i class="fas fa-plus"></i> Tambah Nilai
</a>
</div>
</div>


<div class="card-body table-responsive">

<table class="table table-bordered table-striped table-hover">

<thead class="thead-dark">
<tr>
<th>No</th>
<th>Mahasiswa</th>
<th>Kelas - Mata Kuliah</th>
<th>Tugas</th>
<th>Kuis</th>
<th>UTS</th>
<th>UAS</th>
<th>Nilai Akhir</th>
<th>Grade</th>
<th width="150">Aksi</th>
</tr>
</thead>

<tbody>

@forelse($nilais as $index => $nilai)

<tr>

<td>
{{ $nilais->firstItem() + $index }}
</td>

<td>
{{ $nilai->mahasiswa->nama ?? '-' }}
</td>

<td>
{{ $nilai->kelas->nama_kelas ?? '-' }}
-
{{ $nilai->kelas->matakuliah->nama_mk ?? '-' }}
</td>

<td>{{ $nilai->nilai_tugas ?? '-' }}</td>
<td>{{ $nilai->nilai_kuis ?? '-' }}</td>
<td>{{ $nilai->nilai_uts ?? '-' }}</td>
<td>{{ $nilai->nilai_uas ?? '-' }}</td>

<td>
<strong>{{ $nilai->nilai_akhir ?? '-' }}</strong>
</td>

<td>

@if($nilai->grade == 'A')
<span class="badge badge-success">A</span>

@elseif($nilai->grade == 'B')
<span class="badge badge-primary">B</span>

@elseif($nilai->grade == 'C')
<span class="badge badge-warning">C</span>

@elseif($nilai->grade == 'D')
<span class="badge badge-danger">D</span>

@else
<span class="badge badge-secondary">E</span>

@endif

</td>

<td>

<a href="{{ route('admin.nilai.edit',$nilai->id) }}"
class="btn btn-primary btn-sm">
<i class="fas fa-edit"></i>
</a>


<form action="{{ route('admin.nilai.destroy',$nilai->id) }}"
method="POST"
style="display:inline-block"
onsubmit="return confirm('Yakin ingin menghapus data ini?')">

@csrf
@method('DELETE')

<button class="btn btn-danger btn-sm">
<i class="fas fa-trash"></i>
</button>

</form>

</td>

</tr>

@empty

<tr>
<td colspan="10" class="text-center">
Data nilai belum tersedia
</td>
</tr>

@endforelse

</tbody>

</table>

</div>


<div class="card-footer">

{{ $nilais->links() }}

</div>


</div>

@stop