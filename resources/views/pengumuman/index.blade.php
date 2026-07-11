@extends('adminlte::page')

@section('title','Pengumuman')

@section('content_header')
<h1>Pengumuman Kelulusan</h1>
@stop

@section('content')

@if(!$pendaftaran)

<div class="alert alert-warning">

Anda belum melakukan pendaftaran.

</div>

@else

<div class="card">

<div class="card-body">

<table class="table">

<tr>

<th>Nomor Pendaftaran</th>

<td>{{ $pendaftaran->nomor_pendaftaran }}</td>

</tr>

<tr>

<th>Nama</th>

<td>{{ $pendaftaran->calonSiswa->nama_lengkap }}</td>

</tr>

<tr>

<th>Jurusan</th>

<td>{{ $pendaftaran->jurusan->nama_jurusan }}</td>

</tr>

<tr>

<th>Nilai Akhir</th>

<td>

{{ optional($pendaftaran->nilaiSeleksi)->nilai_akhir }}

</td>

</tr>

<tr>

<th>Status</th>

<td>

@if($pendaftaran->status_kelulusan=="Lulus")

<span class="badge bg-success">

LULUS

</span>

@endif

@if($pendaftaran->status_kelulusan=="Cadangan")

<span class="badge bg-warning">

CADANGAN

</span>

@endif

@if($pendaftaran->status_kelulusan=="Tidak Lulus")

<span class="badge bg-danger">

TIDAK LULUS

</span>

@endif

@if($pendaftaran->status_kelulusan=="Belum Diproses")

<span class="badge bg-secondary">

BELUM DIPROSES

</span>

@endif

</td>

</tr>

</table>

</div>

</div>

@endif

@stop