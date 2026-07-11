<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalonSiswa extends Model
{
    protected $fillable = [

    'user_id',

    'nisn',

    'nik',

    'nama_lengkap',

    'tempat_lahir',

    'tanggal_lahir',

    'jenis_kelamin',

    'agama',

    'alamat',

    'no_hp',

    'asal_sekolah',

    'nama_ayah',

    'nama_ibu',

    'pekerjaan_ayah',

    'pekerjaan_ibu',
 'tahun_lulus',
];
public function user()
{
    return $this->belongsTo(User::class);
}

    public function pendaftaran()
    {
        return $this->hasOne(Pendaftaran::class);
    }
}