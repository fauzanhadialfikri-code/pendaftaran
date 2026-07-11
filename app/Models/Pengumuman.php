<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{

    protected $fillable = [

        'pendaftaran_id',

        'status',

        'tanggal_pengumuman',

        'keterangan'

    ];

    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class);
    }

}