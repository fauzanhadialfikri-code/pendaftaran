<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\CalonSiswa;
use Illuminate\Http\Request;

class BiodataController extends Controller
{
    public function index()
    {
        $biodata = CalonSiswa::where('user_id', auth()->id())->first();

        return view('siswa.biodata.index', compact('biodata'));
    }

    public function store(Request $request)
    {
        $request->validate([

            'nisn'=>'required',

            'nik'=>'required',

            'nama_lengkap'=>'required',

            'tempat_lahir'=>'required',

            'tanggal_lahir'=>'required',

            'jenis_kelamin'=>'required',

            'agama'=>'required',

            'alamat'=>'required',

            'no_hp'=>'required',

            'asal_sekolah'=>'required',
             'tahun_lulus' => 'required',

        ]);

        CalonSiswa::updateOrCreate(
    ['user_id'=>auth()->id()],
    [

        'nisn'=>$request->nisn,
        'nik'=>$request->nik,
        'nama_lengkap'=>$request->nama_lengkap,
        'tempat_lahir'=>$request->tempat_lahir,
        'tanggal_lahir'=>$request->tanggal_lahir,
        'jenis_kelamin'=>$request->jenis_kelamin,
        'agama'=>$request->agama,
        'alamat'=>$request->alamat,
        'no_hp'=>$request->no_hp,
        'asal_sekolah'=>$request->asal_sekolah,
        'tahun_lulus'=>$request->tahun_lulus,
        'nama_ayah'=>$request->nama_ayah,
        'nama_ibu'=>$request->nama_ibu,
        'pekerjaan_ayah'=>$request->pekerjaan_ayah,
        'pekerjaan_ibu'=>$request->pekerjaan_ibu,

    ]
);

        return redirect()->back()->with('success','Biodata berhasil disimpan.');
    }
}