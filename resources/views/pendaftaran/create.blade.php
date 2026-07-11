@extends('adminlte::page')

@section('title','Pendaftaran')

@section('content_header')
<h1>Pendaftaran PSB</h1>
@stop

@section('content')

<div class="card">

<div class="card-body">

<form action="{{ route('pendaftaran.store') }}" method="POST">

@csrf

<div class="form-group">

<label>Pilih Jurusan</label>

<select name="jurusan_id" class="form-control">

<option value="">-- Pilih Jurusan --</option>

@foreach($jurusans as $jurusan)

<option value="{{ $jurusan->id }}">

{{ $jurusan->kode_jurusan }} -
{{ $jurusan->nama_jurusan }}

</option>

@endforeach

</select>

</div>

<div class="mt-3">

<button class="btn btn-primary">

Daftar Sekarang

</button>

</div>

</form>

</div>

</div>

@stop