<?php

namespace App\Http\Controllers;

use App\Models\CalonSiswa;
use App\Models\Jurusan;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PendaftaranController extends Controller
{
    public function create()
    {
        $calon = CalonSiswa::where('user_id', Auth::id())->first();

        if (!$calon) {
            return redirect()->route('biodata.create')
                ->with('error', 'Silakan lengkapi biodata terlebih dahulu.');
        }

        $pendaftaran = Pendaftaran::where('calon_siswa_id', $calon->id)->first();

        if ($pendaftaran) {
            return redirect()->route('pendaftaran.show');
        }

        $jurusans = Jurusan::orderBy('nama_jurusan')->get();

        return view('pendaftaran.create', compact('jurusans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jurusan_id' => 'required|exists:jurusans,id'
        ]);

        $calon = CalonSiswa::where('user_id', Auth::id())->firstOrFail();

        $nomor = 'PSB' . date('Y') . str_pad(
            Pendaftaran::count() + 1,
            5,
            '0',
            STR_PAD_LEFT
        );

        Pendaftaran::create([
            'calon_siswa_id' => $calon->id,
            'jurusan_id' => $request->jurusan_id,
            'nomor_pendaftaran' => $nomor,
            'tanggal_daftar' => now(),
            'status_pendaftaran' => 'Menunggu'
        ]);

        return redirect()->route('berkas.index')
            ->with('success', 'Pendaftaran berhasil dibuat. Silakan upload berkas.');
    }
}