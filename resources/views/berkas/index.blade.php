@extends('adminlte::page')

@section('title','Upload Berkas')

@section('content_header')
<h1>Upload Berkas</h1>
@stop

@section('content')

@if(session('success'))

<div class="alert alert-success">

{{ session('success') }}

</div>

@endif

<div class="card">

<div class="card-body">

<form action="{{ route('berkas.store') }}" method="POST" enctype="multipart/form-data">

@csrf
<div class="form-group">

<label>Jenis Berkas</label>

<select name="jenis_berkas" class="form-control">

<option value="Pas Foto">Pas Foto</option>

<option value="KK">Kartu Keluarga</option>

<option value="Akta">Akta Kelahiran</option>

<option value="SKL">SKL / Ijazah</option>

<option value="Rapor">Rapor</option>

</select>

</div>

<div class="form-group mt-3">

<label>Pilih File</label>

<input type="file"

name="file"

class="form-control">

</div>

<div class="mt-3">

<button class="btn btn-primary">

Upload

</button>

</div>

</form>

</div>

</div>
<div class="card mt-4">

<div class="card-header">

Daftar Berkas

</div>

<div class="card-body">

<table class="table table-bordered">

<thead>

<tr>

<th>No</th>

<th>Jenis</th>

<th>File</th>

<th>Status</th>

</tr>

</thead>

<tbody>

@foreach($berkas as $item)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $item->jenis_berkas }}</td>

<td>

<a href="{{ asset('storage/berkas/'.$item->nama_file) }}"

target="_blank">

Lihat File

</a>

</td>

<td>

@if($item->status_verifikasi=="Menunggu")

<span class="badge badge-warning">

Menunggu

</span>

@endif

@if($item->status_verifikasi=="Diterima")

<span class="badge badge-success">

Diterima

</span>

@endif

@if($item->status_verifikasi=="Ditolak")

<span class="badge badge-danger">

Ditolak

</span>

@endif

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</div>

@stop