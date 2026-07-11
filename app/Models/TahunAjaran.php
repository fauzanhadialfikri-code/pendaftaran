<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TahunAjaran extends Model
{
    protected $fillable = [
        'tahun',
        'aktif'
    ];

    protected $casts = [
        'aktif' => 'boolean'
    ];

    public function pendaftarans()
    {
        return $this->hasMany(Pendaftaran::class);
    }
    public function gelombangs()
{
    return $this->hasMany(Gelombang::class);
}
}