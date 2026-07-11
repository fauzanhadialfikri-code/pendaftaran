<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BerkasPendaftaran extends Model
{

    protected $fillable = [

        'pendaftaran_id',

        'jenis_berkas',

        'nama_file',

        'status_verifikasi',

        'catatan'

    ];

    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class);
    }

}