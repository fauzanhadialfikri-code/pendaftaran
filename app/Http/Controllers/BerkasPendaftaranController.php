<?php

namespace App\Http\Controllers;

use App\Models\BerkasPendaftaran;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BerkasPendaftaranController extends Controller
{
    public function index()
    {
        $pendaftaran = Pendaftaran::whereHas('calonSiswa', function ($q) {
            $q->where('user_id', Auth::id());
        })->first();

        $berkas = $pendaftaran
            ? BerkasPendaftaran::where('pendaftaran_id', $pendaftaran->id)->get()
            : collect();

        return view('berkas.index', compact('berkas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_berkas' => 'required',
            'file' => 'required|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $pendaftaran = Pendaftaran::whereHas('calonSiswa', function ($q) {
            $q->where('user_id', Auth::id());
        })->firstOrFail();

        $file = $request->file('file');

        $nama = time().'_'.$file->getClientOriginalName();

        $file->storeAs('public/berkas', $nama);

        BerkasPendaftaran::create([
            'pendaftaran_id' => $pendaftaran->id,
            'jenis_berkas' => $request->jenis_berkas,
            'nama_file' => $nama,
            'status_verifikasi' => 'Menunggu',
            'catatan' => null,
        ]);

        return back()->with('success','Berkas berhasil diupload.');
    }
}