<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\PendaftaranExport;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function index()
    {
        $pendaftarans = Pendaftaran::with([
            'calonSiswa',
            'jurusan'
        ])->latest()->paginate(20);

        return view('admin.laporan.index', compact('pendaftarans'));
    }

    public function pdf()
    {
        $pendaftarans = Pendaftaran::with([
            'calonSiswa',
            'jurusan'
        ])->get();

        $pdf = Pdf::loadView('admin.laporan.pdf', compact('pendaftarans'));

        return $pdf->download('laporan-psb.pdf');
    }

    public function excel()
    {
        return Excel::download(new PendaftaranExport, 'laporan-psb.xlsx');
    }
}