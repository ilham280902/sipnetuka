<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mapel;
use Illuminate\Http\Request;

class MapelController extends Controller
{
    public function index()
    {
        $mapel = Mapel::latest()->paginate(11);
        return view('admin.mapel.index', compact('mapel'));
    }

    public function create()
    {
        return view('admin.mapel.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'Nama_Mapel' => 'required|unique:mapel,Nama_Mapel',
        ]);

        Mapel::create($request->all());

        return redirect()->route('mapel.index')->with('success', 'Mapel berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $mapel = Mapel::findOrFail($id);
        return view('admin.mapel.edit', compact('mapel'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'Nama_Mapel' => 'required|unique:mapel,Nama_Mapel,' . $id . ',Id_Mapel',
        ]);

        $mapel = Mapel::findOrFail($id);
        $mapel->update($request->all());

        return redirect()->route('mapel.index')->with('success', 'Mapel berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Mapel::destroy($id);
        return redirect()->route('mapel.index')->with('success', 'Mapel berhasil dihapus!');
    }
}
