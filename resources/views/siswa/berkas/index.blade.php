@extends('adminlte::page')

@section('title','Upload Berkas')

@section('content_header')
<h1>Upload Berkas Persyaratan</h1>
@stop

@section('content')

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert alert-danger">
    {{ session('error') }}
</div>
@endif

<div class="card card-primary">

    <div class="card-header">
        <h3 class="card-title">
            Upload Berkas Persyaratan
        </h3>
    </div>

    <form action="{{ route('siswa.berkas.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="card-body">

            <div class="form-group">
                <label>Jenis Berkas</label>

                <select name="jenis_berkas"
                        class="form-control"
                        required>

                    <option value="">-- Pilih Berkas --</option>

                    <option value="Pas Foto">
                        Pas Foto
                    </option>

                    <option value="Kartu Keluarga">
                        Kartu Keluarga
                    </option>

                    <option value="Akta Kelahiran">
                        Akta Kelahiran
                    </option>

                    <option value="Ijazah/SKL">
                        Ijazah / SKL
                    </option>

                    <option value="Rapor">
                        Rapor
                    </option>

                </select>
            </div>

            <div class="form-group">

                <label>Pilih File</label>

                <input type="file"
                       name="file"
                       class="form-control"
                       required>

                <small class="text-muted">
                    Format: PDF, JPG, JPEG, PNG (Maksimal 2 MB)
                </small>

            </div>

        </div>

        <div class="card-footer">

            <button class="btn btn-success">

                <i class="fas fa-upload"></i>

                Upload Berkas

            </button>

        </div>

    </form>

</div>

<div class="card">

    <div class="card-header bg-info">

        <h3 class="card-title">

            Daftar Berkas

        </h3>

    </div>

    <div class="card-body table-responsive">

        <table class="table table-bordered table-striped">

            <thead>

            <tr>

                <th>No</th>

                <th>Jenis Berkas</th>

                <th>Nama File</th>

                <th>Status</th>

                <th>Catatan</th>

                <th>Aksi</th>

            </tr>

            </thead>

            <tbody>

            @forelse($berkas as $item)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $item->jenis_berkas }}</td>

                    <td>{{ $item->nama_file }}</td>

                    <td>

                        @if($item->status_verifikasi=="Menunggu")

                            <span class="badge badge-warning">
                                Menunggu
                            </span>

                        @elseif($item->status_verifikasi=="Diterima")

                            <span class="badge badge-success">
                                Diterima
                            </span>

                        @else

                            <span class="badge badge-danger">
                                Ditolak
                            </span>

                        @endif

                    </td>

                    <td>

                        {{ $item->catatan ?? '-' }}

                    </td>

                    <td>

                        <a href="{{ asset('storage/berkas/'.$item->nama_file) }}"
                           target="_blank"
                           class="btn btn-primary btn-sm">

                            <i class="fas fa-eye"></i>

                            Lihat

                        </a>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="6" class="text-center">

                        Belum ada berkas yang diupload.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@stop