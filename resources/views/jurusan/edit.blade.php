@extends('adminlte::page')

@section('title','Edit Jurusan')

@section('content_header')
<h1>Edit Jurusan</h1>
@stop

@section('content')

<div class="card">

<div class="card-body">

<form action="{{ route('jurusan.update',$jurusan->id) }}" method="POST">

@csrf
@method('PUT')

<div class="form-group mb-3">

<label>Kode Jurusan</label>

<input type="text"
class="form-control"
name="kode_jurusan"
value="{{ old('kode_jurusan',$jurusan->kode_jurusan) }}">

</div>

<div class="form-group mb-3">

<label>Nama Jurusan</label>

<input type="text"
class="form-control"
name="nama_jurusan"
value="{{ old('nama_jurusan',$jurusan->nama_jurusan) }}">

</div>

<div class="form-group mb-4">

<label>Kuota</label>

<input type="number"
class="form-control"
name="kuota"
value="{{ old('kuota',$jurusan->kuota) }}">

</div>

<a href="{{ route('jurusan.index') }}"
class="btn btn-secondary">

Kembali

</a>

<button class="btn btn-warning">

Update

</button>

</form>

</div>

</div>

@stop