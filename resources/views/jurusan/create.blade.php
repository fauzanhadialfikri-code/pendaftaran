@extends('adminlte::page')

@section('title', 'Tambah Jurusan')

@section('content_header')
<h1>Tambah Jurusan</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('jurusan.store') }}" method="POST">
            @csrf

            <div class="form-group mb-3">
                <label>Kode Jurusan</label>
                <input type="text"
                       name="kode_jurusan"
                       class="form-control @error('kode_jurusan') is-invalid @enderror"
                       value="{{ old('kode_jurusan') }}"
                       placeholder="Contoh : RPL">

                @error('kode_jurusan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label>Nama Jurusan</label>

                <input type="text"
                       name="nama_jurusan"
                       class="form-control @error('nama_jurusan') is-invalid @enderror"
                       value="{{ old('nama_jurusan') }}"
                       placeholder="Nama Jurusan">

                @error('nama_jurusan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group mb-4">
                <label>Kuota</label>

                <input type="number"
                       name="kuota"
                       class="form-control @error('kuota') is-invalid @enderror"
                       value="{{ old('kuota') }}"
                       placeholder="100">

                @error('kuota')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <a href="{{ route('jurusan.index') }}" class="btn btn-secondary">
                Kembali
            </a>

            <button class="btn btn-primary">
                Simpan
            </button>

        </form>

    </div>
</div>

@stop