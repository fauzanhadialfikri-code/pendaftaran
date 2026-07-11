<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\CalonSiswa;
use App\Models\Pendaftaran;
use App\Models\BerkasPendaftaran;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $calon = CalonSiswa::where('user_id', auth()->id())->first();

        $pendaftaran = null;

        if ($calon) {
            $pendaftaran = Pendaftaran::with([
                'berkasPendaftarans',
                'jurusan',
                'nilaiSeleksi'
            ])
            ->where('calon_siswa_id', $calon->id)
            ->first();
        }

        return view('dashboard.siswa', compact(
            'calon',
            'pendaftaran'
        ));
    }
}