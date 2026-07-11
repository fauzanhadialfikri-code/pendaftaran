<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\CalonSiswa;
use App\Models\Pendaftaran;
use App\Models\BerkasPendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BerkasController extends Controller
{
    public function index()
    {
        $calon = CalonSiswa::where('user_id', auth()->id())->first();

        if (!$calon) {
            return redirect()->route('siswa.biodata.index')
                ->with('error', 'Lengkapi biodata terlebih dahulu.');
        }

        $pendaftaran = Pendaftaran::where('calon_siswa_id', $calon->id)->first();

        if (!$pendaftaran) {
            return redirect()->route('siswa.pendaftaran.index')
                ->with('error', 'Silakan lakukan pendaftaran terlebih dahulu.');
        }

        $berkas = BerkasPendaftaran::where('pendaftaran_id', $pendaftaran->id)->get();

        return view('siswa.berkas.index', compact(
            'pendaftaran',
            'berkas'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_berkas' => 'required',
            'file' => 'required|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $calon = CalonSiswa::where('user_id', auth()->id())->first();

        $pendaftaran = Pendaftaran::where('calon_siswa_id', $calon->id)->first();

        $namaFile = time().'_'.$request->file('file')->getClientOriginalName();

        $request->file('file')->storeAs('berkas', $namaFile, 'public');

        BerkasPendaftaran::updateOrCreate(
            [
                'pendaftaran_id' => $pendaftaran->id,
                'jenis_berkas' => $request->jenis_berkas,
            ],
            [
                'nama_file' => $namaFile,
                'status_verifikasi' => 'Menunggu',
                'catatan' => null,
            ]
        );

        return back()->with('success', 'Berkas berhasil diupload.');
    }
}