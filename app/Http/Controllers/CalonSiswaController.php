<?php

namespace App\Http\Controllers;

use App\Models\CalonSiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CalonSiswaController extends Controller
{
    public function create()
    {
        $biodata = CalonSiswa::where('user_id', Auth::id())->first();

        return view('biodata.create', compact('biodata'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nisn'            => 'required|digits:10|unique:calon_siswas,nisn',
            'nik'             => 'required|digits:16|unique:calon_siswas,nik',
            'nama_lengkap'    => 'required|string|max:100',
            'tempat_lahir'    => 'required|string|max:100',
            'tanggal_lahir'   => 'required|date',
            'jenis_kelamin'   => 'required|in:L,P',
            'agama'           => 'required|string|max:30',
            'alamat'          => 'required',
            'no_hp'           => 'required',
            'nama_ayah'       => 'required',
            'nama_ibu'        => 'required',
            'asal_sekolah'    => 'required',
            'tahun_lulus'     => 'required|digits:4'
        ]);

        CalonSiswa::create([
            'user_id'         => Auth::id(),
            'nisn'            => $request->nisn,
            'nik'             => $request->nik,
            'nama_lengkap'    => $request->nama_lengkap,
            'tempat_lahir'    => $request->tempat_lahir,
            'tanggal_lahir'   => $request->tanggal_lahir,
            'jenis_kelamin'   => $request->jenis_kelamin,
            'agama'           => $request->agama,
            'alamat'          => $request->alamat,
            'no_hp'           => $request->no_hp,
            'nama_ayah'       => $request->nama_ayah,
            'nama_ibu'        => $request->nama_ibu,
            'asal_sekolah'    => $request->asal_sekolah,
            'tahun_lulus'     => $request->tahun_lulus,
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Biodata berhasil disimpan.');
    }
}