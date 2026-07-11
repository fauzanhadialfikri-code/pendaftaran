@extends('adminlte::page')

@section('title','Dashboard Siswa')

@section('content_header')
<h1>Dashboard Calon Siswa</h1>
@stop

@section('content')

<div class="card">

<div class="card-header">

Progress Pendaftaran

</div>

<div class="card-body">

<a href="{{ route('siswa.biodata.index') }}"
   class="btn btn-primary">
    <i class="fas fa-user"></i> 1. Lengkapi Biodata
</a>

<a href="{{ route('siswa.pendaftaran.index') }}"
   class="btn btn-success">
    2. Pilih Jurusan
</a>

<a href="{{ route('siswa.berkas.index') }}"
   class="btn btn-warning">
    3. Upload Berkas
</a>
<a href="{{ route('siswa.pengumuman.index') }}" class="btn btn-info">
    4. Lihat Pengumuman
</a>
</div>

</div>
@stop