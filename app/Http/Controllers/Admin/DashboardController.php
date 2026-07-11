<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CalonSiswa;
use App\Models\Pendaftaran;
use App\Models\Jurusan;
use App\Models\BerkasPendaftaran;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [

            'totalSiswa' => CalonSiswa::count(),

            'totalPendaftaran' => Pendaftaran::count(),

            'totalJurusan' => Jurusan::count(),

            'totalBerkas' => BerkasPendaftaran::count(),

            'berkasMenunggu' => BerkasPendaftaran::where('status_verifikasi', 'Menunggu')->count(),

            'berkasDiterima' => BerkasPendaftaran::where('status_verifikasi', 'Diterima')->count(),

            'berkasDitolak' => BerkasPendaftaran::where('status_verifikasi', 'Ditolak')->count(),

            // Jika migration status_kelulusan belum selesai,
            // ganti menjadi 0 sementara.
            'lulus' => Pendaftaran::where('status_kelulusan', 'Lulus')->count(),

            'cadangan' => Pendaftaran::where('status_kelulusan', 'Cadangan')->count(),

            'tidakLulus' => Pendaftaran::where('status_kelulusan', 'Tidak Lulus')->count(),

            'pendaftaranTerbaru' => Pendaftaran::with([
                'calonSiswa',
                'jurusan'
            ])
            ->latest()
            ->take(10)
            ->get(),

        ];

        return view('dashboard.admin', $data);
    }
}