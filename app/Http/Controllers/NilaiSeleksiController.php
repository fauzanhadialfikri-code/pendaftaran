<?php

namespace App\Http\Controllers;

use App\Models\NilaiSeleksi;
use Illuminate\Http\Request;

class NilaiSeleksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */

        public function index()
{
    $data = Pendaftaran::with([
        'calonSiswa',
        'jurusan',
        'nilaiSeleksi'
    ])->paginate(10);

    return view('nilai.index', compact('data'));
}//
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(NilaiSeleksi $nilaiSeleksi)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
   public function edit(Pendaftaran $pendaftaran)
{
    return view('nilai.edit', compact('pendaftaran'));
}
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pendaftaran $pendaftaran)
{
    $request->validate([
        'nilai_rapor'=>'required|numeric|min:0|max:100',
        'nilai_tes'=>'required|numeric|min:0|max:100',
        'nilai_wawancara'=>'required|numeric|min:0|max:100',
    ]);

    $akhir =
        ($request->nilai_rapor * 0.40) +
        ($request->nilai_tes * 0.40) +
        ($request->nilai_wawancara * 0.20);

    $pendaftaran->nilaiSeleksi()->updateOrCreate(
        [],
        [
            'nilai_rapor'=>$request->nilai_rapor,
            'nilai_tes'=>$request->nilai_tes,
            'nilai_wawancara'=>$request->nilai_wawancara,
            'nilai_akhir'=>$akhir,
            'status'=>'Belum Diproses'
        ]
    );

    return redirect()->route('nilai.index')
            ->with('success','Nilai berhasil disimpan.');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(NilaiSeleksi $nilaiSeleksi)
    {
        //
    }
}
Route::resource('nilai', NilaiSeleksiController::class)
        ->middleware('auth');