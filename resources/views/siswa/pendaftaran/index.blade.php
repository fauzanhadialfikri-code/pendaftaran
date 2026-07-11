@extends('adminlte::page')

@section('title','Pendaftaran Siswa')

@section('content_header')
<h1>Pendaftaran Siswa Baru</h1>
@stop

@section('content')

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

@if(session('warning'))
<div class="alert alert-warning">
    {{ session('warning') }}
</div>
@endif

@if(session('error'))
<div class="alert alert-danger">
    {{ session('error') }}
</div>
@endif

@if($pendaftaran)

<div class="card card-success">

    <div class="card-header">
        <h3 class="card-title">
            Data Pendaftaran
        </h3>
    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <tr>
                <th width="250">Nomor Pendaftaran</th>
                <td>{{ $pendaftaran->no_pendaftaran }}</td>
            </tr>

            <tr>
                <th>Nama</th>
                <td>{{ $calonSiswa->nama_lengkap }}</td>
            </tr>

            <tr>
                <th>NISN</th>
                <td>{{ $calonSiswa->nisn }}</td>
            </tr>

            <tr>
                <th>Jurusan</th>
                <td>{{ $pendaftaran->jurusan->nama_jurusan }}</td>
            </tr>

            <tr>
                <th>Status Pendaftaran</th>
                <td>

                    <span class="badge badge-warning">

                        {{ $pendaftaran->status }}

                    </span>

                </td>

            </tr>

            <tr>
                <th>Status Kelulusan</th>
                <td>

                    <span class="badge badge-info">

                        {{ $pendaftaran->status_kelulusan }}

                    </span>

                </td>

            </tr>

        </table>

    </div>

    <div class="card-footer">

        <a href="{{ route('siswa.berkas.index') }}"
           class="btn btn-primary">

            <i class="fas fa-upload"></i>

            Upload Berkas

        </a>

    </div>

</div>

@else

<div class="card">

    <div class="card-header bg-primary">

        <h3 class="card-title">

            Form Pendaftaran

        </h3>

    </div>

    <form action="{{ route('siswa.pendaftaran.store') }}"
          method="POST">

        @csrf

        <div class="card-body">

            <div class="form-group">

                <label>Nama Lengkap</label>

                <input type="text"
                       class="form-control"
                       value="{{ $calonSiswa->nama_lengkap }}"
                       readonly>

            </div>

            <div class="form-group">

                <label>NISN</label>

                <input type="text"
                       class="form-control"
                       value="{{ $calonSiswa->nisn }}"
                       readonly>

            </div>

            <div class="form-group">

                <label>Asal Sekolah</label>

                <input type="text"
                       class="form-control"
                       value="{{ $calonSiswa->asal_sekolah }}"
                       readonly>

            </div>

            <hr>

            <div class="form-group">

                <label>Pilih Jurusan</label>
<select name="jurusan_id" class="form-control">

    <option value="">-- Pilih Jurusan --</option>

    @foreach($jurusans as $jurusan)

        <option value="{{ $jurusan->id }}">
            {{ $jurusan->kode_jurusan }} - {{ $jurusan->nama_jurusan }}
        </option>

    @endforeach

</select>
            </div>

        </div>

        <div class="card-footer">

            <button class="btn btn-success">

                <i class="fas fa-save"></i>

                Simpan Pendaftaran

            </button>

        </div>

    </form>

</div>

@endif

@stop