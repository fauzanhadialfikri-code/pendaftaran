<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Jurusan;

class JurusanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
        ['kode_jurusan' => 'RPL', 'nama_jurusan' => 'Rekayasa Perangkat Lunak', 'kuota' => 100],
        ['kode_jurusan' => 'TKJ', 'nama_jurusan' => 'Teknik Komputer dan Jaringan', 'kuota' => 100],
        ['kode_jurusan' => 'AKL', 'nama_jurusan' => 'Akuntansi dan Keuangan Lembaga', 'kuota' => 80],
        ['kode_jurusan' => 'OTKP', 'nama_jurusan' => 'Otomatisasi dan Tata Kelola Perkantoran', 'kuota' => 60],
    ];

    foreach ($data as $jurusan) {
        Jurusan::updateOrCreate(
            ['kode_jurusan' => $jurusan['kode_jurusan']],
            [
                'nama_jurusan' => $jurusan['nama_jurusan'],
                'kuota' => $jurusan['kuota'],
            ]
        );
    }
    }
}