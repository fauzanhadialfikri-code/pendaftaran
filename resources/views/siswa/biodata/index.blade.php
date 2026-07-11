@extends('adminlte::page')

@section('title', 'Biodata Calon Siswa')

@section('content_header')
    <h1>Biodata Calon Siswa</h1>
@stop

@section('content')

<div class="card">
    <div class="card-header bg-primary">
        <h3 class="card-title">Form Biodata</h3>
    </div>

    <form action="{{ route('siswa.biodata.store') }}" method="POST">
        @csrf

        <div class="card-body">

            <div class="row">

                <div class="col-md-6">
                    <div class="form-group">
                        <label>NISN</label>
                        <input type="text" name="nisn" class="form-control"
                               value="{{ old('nisn',$biodata->nisn ?? '') }}">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>NIK</label>
                        <input type="text" name="nik" class="form-control"
                               value="{{ old('nik',$biodata->nik ?? '') }}">
                    </div>
                </div>

            </div>

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text"
                       name="nama_lengkap"
                       class="form-control"
                       value="{{ old('nama_lengkap',$biodata->nama_lengkap ?? '') }}">
            </div>

            <div class="row">

                <div class="col-md-6">
                    <label>Tempat Lahir</label>
                    <input type="text"
                           name="tempat_lahir"
                           class="form-control"
                           value="{{ old('tempat_lahir',$biodata->tempat_lahir ?? '') }}">
                </div>

                <div class="col-md-6">
                    <label>Tanggal Lahir</label>
                    <input type="date"
                           name="tanggal_lahir"
                           class="form-control"
                           value="{{ old('tanggal_lahir',$biodata->tanggal_lahir ?? '') }}">
                </div>

            </div>

            <br>

            <div class="row">

                <div class="col-md-6">
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-control" required>

    <option value="">-- Pilih --</option>

    <option value="L"
        {{ old('jenis_kelamin', $biodata->jenis_kelamin ?? '') == 'L' ? 'selected' : '' }}>
        Laki-laki
    </option>

    <option value="P"
        {{ old('jenis_kelamin', $biodata->jenis_kelamin ?? '') == 'P' ? 'selected' : '' }}>
        Perempuan
    </option>

</select>
<div class="mb-3">
    <label>Tahun Lulus</label>
    <input type="number"
           name="tahun_lulus"
           class="form-control"
           value="{{ old('tahun_lulus', $biodata->tahun_lulus ?? '') }}"
           required>
</div>
                </div>

                <div class="col-md-6">
                    <label>Agama</label>
                    <input type="text"
                           name="agama"
                           class="form-control"
                           value="{{ old('agama',$biodata->agama ?? '') }}">
                </div>

            </div>

            <br>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control">{{ old('alamat',$biodata->alamat ?? '') }}</textarea>
            </div>

            <div class="form-group">
                <label>No HP</label>
                <input type="text"
                       name="no_hp"
                       class="form-control"
                       value="{{ old('no_hp',$biodata->no_hp ?? '') }}">
            </div>

            <div class="form-group">
                <label>Asal Sekolah</label>
                <input type="text"
                       name="asal_sekolah"
                       class="form-control"
                       value="{{ old('asal_sekolah',$biodata->asal_sekolah ?? '') }}">
            </div>

            <div class="row">

                <div class="col-md-6">
                    <label>Nama Ayah</label>
                    <input type="text"
                           name="nama_ayah"
                           class="form-control"
                           value="{{ old('nama_ayah',$biodata->nama_ayah ?? '') }}">
                </div>

                <div class="col-md-6">
                    <label>Nama Ibu</label>
                    <input type="text"
                           name="nama_ibu"
                           class="form-control"
                           value="{{ old('nama_ibu',$biodata->nama_ibu ?? '') }}">
                </div>

            </div>

            <br>

            <div class="row">

                <div class="col-md-6">
                    <label>Pekerjaan Ayah</label>
                    <input type="text"
                           name="pekerjaan_ayah"
                           class="form-control"
                           value="{{ old('pekerjaan_ayah',$biodata->pekerjaan_ayah ?? '') }}">
                </div>

                <div class="col-md-6">
                    <label>Pekerjaan Ibu</label>
                    <input type="text"
                           name="pekerjaan_ibu"
                           class="form-control"
                           value="{{ old('pekerjaan_ibu',$biodata->pekerjaan_ibu ?? '') }}">
                </div>

            </div>

        </div>

        <div class="card-footer">
            <button class="btn btn-success">
                <i class="fas fa-save"></i> Simpan Biodata
            </button>
        </div>

    </form>

</div>

@stop