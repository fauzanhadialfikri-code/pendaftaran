<?php

namespace App\Http\Controllers;

use App\Models\BerkasPendaftaran;
use Illuminate\Http\Request;

class VerifikasiController extends Controller
{
    public function index()
    {
        $berkas = BerkasPendaftaran::with('pendaftaran.calonSiswa')
                    ->latest()
                    ->paginate(10);

        return view('verifikasi.index',compact('berkas'));
    }

    public function edit($id)
    {
        $berkas = BerkasPendaftaran::findOrFail($id);

        return view('verifikasi.edit',compact('berkas'));
    }

    public function update(Request $request,$id)
    {
        $request->validate([
            'status_verifikasi'=>'required',
            'catatan'=>'nullable'
        ]);

        $berkas=BerkasPendaftaran::findOrFail($id);

        $berkas->update([
            'status_verifikasi'=>$request->status_verifikasi,
            'catatan'=>$request->catatan
        ]);

        return redirect()->route('verifikasi.index')
                ->with('success','Verifikasi berhasil.');
    }
}