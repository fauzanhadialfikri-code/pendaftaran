<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\CalonSiswa;
use App\Models\Jurusan;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    public function index()
    {
        $calonSiswa = CalonSiswa::where('user_id', auth()->id())->first();

        if (!$calonSiswa) {
            return redirect()
                ->route('siswa.biodata.index')
                ->with('error','Silakan lengkapi biodata terlebih dahulu.');
        }

        $jurusans = Jurusan::orderBy('nama_jurusan')->get();

        $pendaftaran = Pendaftaran::where('calon_siswa_id',$calonSiswa->id)->first();

        return view('siswa.pendaftaran.index', compact(
            'calonSiswa',
            'jurusans',
            'pendaftaran'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jurusan_id'=>'required|exists:jurusans,id'
        ]);

        $calonSiswa = CalonSiswa::where('user_id',auth()->id())->first();

        if (!$calonSiswa) {
            return redirect()
                ->route('siswa.biodata.index')
                ->with('error','Silakan lengkapi biodata terlebih dahulu.');
        }

        if (Pendaftaran::where('calon_siswa_id',$calonSiswa->id)->exists()) {

            return back()->with('warning','Anda sudah melakukan pendaftaran.');

        }

        $nomor = (Pendaftaran::max('id') ?? 0) + 1;

        $noPendaftaran = 'PSB'.date('Y').str_pad($nomor,5,'0',STR_PAD_LEFT);

        Pendaftaran::create([

            'calon_siswa_id'=>$calonSiswa->id,

            'jurusan_id'=>$request->jurusan_id,

            'no_pendaftaran'=>$noPendaftaran,

            'tanggal_daftar'=>now(),

            'status'=>'Menunggu',

            'status_kelulusan'=>'Belum Diproses',

        ]);

        return redirect()
            ->route('siswa.pendaftaran.index')
            ->with('success','Pendaftaran berhasil dilakukan.');
    }
}