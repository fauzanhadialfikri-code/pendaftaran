<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NilaiSeleksi extends Model
{

     protected $fillable=[
        'pendaftaran_id',
        'nilai_rapor',
        'nilai_tes',
        'nilai_wawancara',
        'nilai_akhir',
        'status'
    ];

    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class);
    }
}