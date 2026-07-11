@extends('adminlte::page')

@section('title','Verifikasi')

@section('content')

<div class="card">

<div class="card-body">

<a href="{{ asset('storage/berkas/'.$berkas->nama_file) }}"
target="_blank"
class="btn btn-info mb-3">

Lihat Berkas

</a>

<form action="{{ route('verifikasi.update',$berkas->id) }}"
method="POST">

@csrf
@method('PUT')

<div class="form-group">

<label>Status</label>

<select name="status_verifikasi"
class="form-control">

<option value="Diterima">Diterima</option>

<option value="Ditolak">Ditolak</option>

</select>

</div>

<div class="form-group mt-3">

<label>Catatan</label>

<textarea
name="catatan"
class="form-control"></textarea>

</div>

<div class="mt-3">

<button class="btn btn-success">

Simpan

</button>

</div>

</form>

</div>

</div>

@stop