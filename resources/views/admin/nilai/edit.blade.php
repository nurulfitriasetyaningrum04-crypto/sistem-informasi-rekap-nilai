@extends('adminlte::page')

@section('title', 'Edit Nilai')

@section('content_header')
<h1>Edit Nilai</h1>
@stop


@section('content')

@if ($errors->any())
<div class="alert alert-danger alert-dismissible fade show">
<ul class="mb-0">
@foreach ($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>

<button type="button" class="close" data-dismiss="alert">
<span>&times;</span>
</button>

</div>
@endif


<div class="card card-warning">

<div class="card-header">
<h3 class="card-title">Form Edit Nilai Mahasiswa</h3>
</div>


<div class="card-body">

<form action="{{ route('admin.nilai.update',$nilai->id) }}" method="POST">

@csrf
@method('PUT')


<div class="form-group">

<label>Mahasiswa</label>

<select name="mahasiswa_id" class="form-control" required>

<option value="">-- Pilih Mahasiswa --</option>

@foreach($mahasiswa as $m)

<option value="{{ $m->id }}"
{{ old('mahasiswa_id',$nilai->mahasiswa_id) == $m->id ? 'selected' : '' }}>

{{ $m->nama }}

</option>

@endforeach

</select>

</div>



<div class="form-group">

<label>Kelas</label>

<select name="kelas_id" class="form-control" required>

<option value="">-- Pilih Kelas --</option>

@foreach($kelas as $k)

<option value="{{ $k->id }}"
{{ old('kelas_id',$nilai->kelas_id) == $k->id ? 'selected' : '' }}>

{{ $k->nama_kelas }}
-
{{ $k->matakuliah->nama_mk ?? '-' }}

</option>

@endforeach

</select>

</div>



<div class="form-group">

<label>Nilai Tugas</label>

<input type="number"
name="nilai_tugas"
class="form-control"
value="{{ old('nilai_tugas',$nilai->nilai_tugas) }}"
min="0"
max="100"
placeholder="0 - 100"
required>

</div>



<div class="form-group">

<label>Nilai Kuis</label>

<input type="number"
name="nilai_kuis"
class="form-control"
value="{{ old('nilai_kuis',$nilai->nilai_kuis) }}"
min="0"
max="100"
placeholder="0 - 100"
required>

</div>



<div class="form-group">

<label>Nilai UTS</label>

<input type="number"
name="nilai_uts"
class="form-control"
value="{{ old('nilai_uts',$nilai->nilai_uts) }}"
min="0"
max="100"
placeholder="0 - 100"
required>

</div>



<div class="form-group">

<label>Nilai UAS</label>

<input type="number"
name="nilai_uas"
class="form-control"
value="{{ old('nilai_uas',$nilai->nilai_uas) }}"
min="0"
max="100"
placeholder="0 - 100"
required>

</div>



<div class="form-group mt-3">

<button type="submit" class="btn btn-primary">
<i class="fas fa-save"></i> Update
</button>

<a href="{{ route('admin.nilai.index') }}" class="btn btn-secondary">
<i class="fas fa-arrow-left"></i> Kembali
</a>

</div>


</form>

</div>

</div>

@stop