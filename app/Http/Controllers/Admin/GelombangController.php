<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gelombang;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class GelombangController extends Controller
{
    public function index()
    {
        $gelombangs = Gelombang::with('tahunAjaran')
            ->latest()
            ->paginate(10);

        return view('admin.gelombang.index', compact('gelombangs'));
    }

    public function create()
    {
        $tahunAjarans = TahunAjaran::where('aktif', true)->get();

        return view('admin.gelombang.create', compact('tahunAjarans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,id',
            'nama_gelombang' => 'required|max:50',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'status' => 'required|in:Aktif,Nonaktif',
        ]);

        if ($request->status === 'Aktif') {
            Gelombang::query()->update(['status' => 'Nonaktif']);
        }

        Gelombang::create($request->all());

        return redirect()->route('gelombang.index')
            ->with('success', 'Gelombang berhasil ditambahkan.');
    }

    public function edit(Gelombang $gelombang)
    {
        $tahunAjarans = TahunAjaran::all();

        return view('admin.gelombang.edit', compact('gelombang', 'tahunAjarans'));
    }

    public function update(Request $request, Gelombang $gelombang)
    {
        $request->validate([
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,id',
            'nama_gelombang' => 'required|max:50',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'status' => 'required|in:Aktif,Nonaktif',
        ]);

        if ($request->status === 'Aktif') {
            Gelombang::query()->update(['status' => 'Nonaktif']);
        }

        $gelombang->update($request->all());

        return redirect()->route('gelombang.index')
            ->with('success', 'Gelombang berhasil diperbarui.');
    }

    public function destroy(Gelombang $gelombang)
    {
        $gelombang->delete();

        return redirect()->back()
            ->with('success', 'Gelombang berhasil dihapus.');
    }
}