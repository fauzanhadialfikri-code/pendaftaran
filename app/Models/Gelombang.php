<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gelombang extends Model
{
    protected $fillable = [

        'tahun_ajaran_id',

        'nama_gelombang',

        'tanggal_mulai',

        'tanggal_selesai',

        'status'

    ];

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class);
    }
}