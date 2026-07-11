<?php

namespace App\Http\Controllers\Verifikator;

use App\Http\Controllers\Controller;
use App\Models\BerkasPendaftaran;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [

            'menunggu' => BerkasPendaftaran::where('status', 'Menunggu')->count(),

            'diterima' => BerkasPendaftaran::where('status', 'Diterima')->count(),

            'ditolak' => BerkasPendaftaran::where('status', 'Ditolak')->count(),

            'berkas' => BerkasPendaftaran::with([
                'pendaftaran.calonSiswa'
            ])
            ->latest()
            ->take(10)
            ->get(),

        ];

        return view('dashboard.verifikator', $data);
    }
}