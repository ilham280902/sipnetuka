<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class TahunAjaranController extends Controller
{
    public function index()
    {
        $tahunajaran = TahunAjaran::orderBy('Tahun', 'desc')->get();
        return view('admin.tahunajaran.index', compact('tahunajaran'));
    }

    public function create()
    {
        return view('admin.tahunajaran.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'Tahun'    => 'required',
            'Semester' => 'required',
            'status' => 'required'
        ]);

        TahunAjaran::create($request->all());

        return redirect()->route('tahunajaran.index')
            ->with('success', 'Tahun ajaran berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $tahunajaran = TahunAjaran::findOrFail($id);
        return view('admin.tahunajaran.edit', compact('tahunajaran'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'Tahun'    => 'required',
            'Semester' => 'required',
            'status' => 'required'
        ]);

        TahunAjaran::findOrFail($id)->update($request->all());

        return redirect()->route('tahunajaran.index')
            ->with('success', 'Tahun ajaran berhasil diperbarui!');
    }

    public function destroy($id)
    {
        TahunAjaran::findOrFail($id)->delete();

        return redirect()->route('tahunajaran.index')
            ->with('success', 'Tahun ajaran berhasil dihapus!');
    }
}
