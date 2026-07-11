<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class TahunAjaranController extends Controller
{
    public function index()
    {
        $data = TahunAjaran::latest()->paginate(10);

        return view('admin.tahun_ajaran.index', compact('data'));
    }

    public function create()
    {
        return view('admin.tahun_ajaran.create');
    }

   public function store(TahunAjaranRequest $request)
{
    TahunAjaran::create($request->validated());

    return redirect()->route('tahun-ajaran.index')
                     ->with('success','Data berhasil ditambahkan.');
}

    public function edit(TahunAjaran $tahunAjaran)
    {
        return view('admin.tahun_ajaran.edit', compact('tahunAjaran'));
    }

    public function update(Request $request,TahunAjaran $tahunAjaran)
    {
        $request->validate([
            'tahun'=>'required|unique:tahun_ajarans,tahun,'.$tahunAjaran->id
        ]);

        $tahunAjaran->update($request->all());

        return redirect()
            ->route('tahun-ajaran.index')
            ->with('success','Data berhasil diubah.');
    }

    public function destroy(TahunAjaran $tahunAjaran)
    {
        $tahunAjaran->delete();

        return back()->with('success','Data berhasil dihapus.');
    }
}