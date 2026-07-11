@extends('adminlte::page')

@section('title','Verifikasi Berkas')

@section('content_header')
<h1>Verifikasi Berkas</h1>
@stop

@section('content')

<div class="card">

<div class="card-body">

<table class="table table-bordered">

<thead>

<tr>

<th>No</th>

<th>Nama</th>

<th>Jenis Berkas</th>

<th>Status</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

@foreach($berkas as $item)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $item->pendaftaran->calonSiswa->nama_lengkap }}</td>

<td>{{ $item->jenis_berkas }}</td>

<td>

@if($item->status_verifikasi=='Menunggu')

<span class="badge bg-warning">

Menunggu

</span>

@endif

@if($item->status_verifikasi=='Diterima')

<span class="badge bg-success">

Diterima

</span>

@endif

@if($item->status_verifikasi=='Ditolak')

<span class="badge bg-danger">

Ditolak

</span>

@endif

</td>

<td>

<a href="{{ route('verifikasi.edit',$item->id) }}"
class="btn btn-primary btn-sm">

Verifikasi

</a>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</div>

@stop