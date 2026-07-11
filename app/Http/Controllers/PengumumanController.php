<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use Illuminate\Support\Facades\Auth;

class PengumumanController extends Controller
{
    public function index()
    {
        $pendaftaran = Pendaftaran::with([
            'calonSiswa',
            'jurusan',
            'nilaiSeleksi'
        ])
        ->whereHas('calonSiswa', function ($q) {
            $q->where('user_id', Auth::id());
        })
        ->first();

        return view('pengumuman.index', compact('pendaftaran'));
    }
}