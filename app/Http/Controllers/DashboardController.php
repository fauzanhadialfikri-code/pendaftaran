<?php

namespace App\Http\Controllers;

use App\Models\CalonSiswa;
use App\Models\Pendaftaran;

class DashboardController extends Controller
{
    public function index()
    {
        switch (auth()->user()->role) {

            case 'admin':
                return redirect()->route('admin.dashboard');

            case 'verifikator':
                return view('dashboard.verifikator');

            case 'siswa':
                return $this->siswa();

            default:
                abort(403);
        }
    }

    public function siswa()
    {
        $calonSiswa = CalonSiswa::where('user_id', auth()->id())->first();

        $pendaftaran = null;

        if ($calonSiswa) {
            $pendaftaran = Pendaftaran::where('calon_siswa_id', $calonSiswa->id)->first();
        }

        return view('dashboard.siswa', compact(
            'calonSiswa',
            'pendaftaran'
        ));
    }
}