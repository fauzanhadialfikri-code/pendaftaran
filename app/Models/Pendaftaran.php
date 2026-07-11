<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    protected $fillable = [

        'calon_siswa_id',

        'jurusan_id',

        'no_pendaftaran',

        'tanggal_daftar',

        'status',

        'status_kelulusan'

    ];

    public function calonSiswa()
    {
        return $this->belongsTo(CalonSiswa::class);
    }

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class);
    }

    public function berkas()
    {
        return $this->hasMany(BerkasPendaftaran::class);
    }
}