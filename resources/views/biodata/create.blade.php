@extends('adminlte::page')

@section('title', 'Biodata Calon Siswa')

@section('content_header')
<h1>Lengkapi Biodata</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

<form action="{{ route('biodata.store') }}" method="POST">
@csrf
<div class="row">

<div class="col-md-6">
    <div class="form-group">
        <label>NISN</label>
        <input type="text" name="nisn" class="form-control"
               value="{{ old('nisn') }}">
    </div>
</div>

<div class="col-md-6">
    <div class="form-group">
        <label>NIK</label>
        <input type="text" name="nik" class="form-control"
               value="{{ old('nik') }}">
    </div>
</div>

</div>
<div class="mt-3">

<button class="btn btn-primary">

<i class="fas fa-save"></i>

Simpan Biodata

</button>

</div>

</form>

</div>

</div>

@stop