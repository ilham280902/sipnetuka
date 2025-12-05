<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Guru;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->tingkat;

        $kelas = Kelas::with('guru')
            ->withCount('siswa')
            ->when($filter, function ($query) use ($filter) {
                return $query->where('Nama_Kelas', 'LIKE', $filter . '%');
            })
            ->orderBy('Nama_Kelas', 'asc') // ⬅ urutkan berdasarkan nama kelas
            ->paginate(10);

        return view('admin.kelas.index', compact('kelas', 'filter'));
    }

    public function create()
    {
        // ✅ ambil semua guru untuk dropdown wali kelas
        $guru = Guru::orderBy('Nama', 'asc')->get();
        return view('admin.kelas.create', compact('guru'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'Nama_Kelas' => 'required|unique:kelas,Nama_Kelas',
            'Id_Guru' => 'nullable|exists:guru,Id_Guru',
        ]);

        Kelas::create([
            'Nama_Kelas' => $request->Nama_Kelas,
            'Id_Guru' => $request->Id_Guru ?? null, // ✅ aman tidak error kalau kosong
        ]);

        return redirect()->route('kelas.index')->with('success', 'Data kelas berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $kelas = Kelas::findOrFail($id);
        $guru = Guru::orderBy('Nama', 'asc')->get();

        return view('admin.kelas.edit', compact('kelas', 'guru'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'Nama_Kelas' => 'required|unique:kelas,Nama_Kelas,' . $id . ',Id_Kelas',
            'Id_Guru' => 'nullable|exists:guru,Id_Guru',
        ]);

        $kelas = Kelas::findOrFail($id);

        $kelas->update([
            'Nama_Kelas' => $request->Nama_Kelas,
            'Id_Guru' => $request->Id_Guru ?? null,
        ]);

        return redirect()->route('kelas.index')->with('success', 'Data kelas berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Kelas::destroy($id);
        return redirect()->route('kelas.index')->with('success', 'Data kelas berhasil dihapus!');
    }
}
