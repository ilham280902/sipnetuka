<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->get('perPage', 10);
        $search = $request->input('search');
        $sort = $request->get('sort', 'Nama'); // default urut nama
        $direction = $request->get('direction', 'asc');

        $guru = \App\Models\Guru::query()
            ->when($search, function ($q) use ($search) {
                $q->where('Nama', 'LIKE', "%{$search}%")
                    ->orWhere('NIP', 'LIKE', "%{$search}%");
            })
            // Jika sorting bukan Jabatan → Kepala Sekolah tetap paling atas
            ->orderByRaw(
                $sort !== 'Jabatan'
                ? "CASE WHEN Jabatan = 'Kepala Sekolah' THEN 1 ELSE 2 END"
                : "CASE WHEN Jabatan = 'Kepala Sekolah' THEN 1 ELSE 2 END"
            )
            ->orderBy($sort, $direction)
            ->paginate($perPage)
            ->appends($request->all()); // search dan sorting tetap terbawa saat pindah halaman

        return view('admin.guru.index', compact('guru', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('admin.guru.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'NIP' => 'required|unique:guru,NIP',
            'Nama' => 'required',
            'Jabatan' => 'required|in:Guru,Kepala Sekolah',
        ]);

        Guru::create([
            'NIP' => $request->NIP,
            'Nama' => $request->Nama,
            'Jabatan' => $request->Jabatan,
        ]);

        return redirect()->route('guru.index')->with('success', 'Data guru berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $guru = Guru::findOrFail($id);
        return view('admin.guru.edit', compact('guru'));
    }

    public function update(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);

        $request->validate([
            'NIP' => 'required|unique:guru,NIP,' . $id . ',Id_Guru',
            'Nama' => 'required',
            'Jabatan' => 'required|in:Guru,Kepala Sekolah',
        ]);

        $guru->update([
            'NIP' => $request->NIP,
            'Nama' => $request->Nama,
            'Jabatan' => $request->Jabatan,
        ]);

        // Update NIP juga di tabel users jika guru punya akun
        \App\Models\User::where('Id_Guru', $guru->Id_Guru)->update([
            'NIP' => $request->NIP
        ]);

        return redirect()->route('guru.index')->with('success', 'Data guru berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Guru::destroy($id);

        return redirect()->route('guru.index')->with('success', 'Data guru berhasil dihapus!');
    }
}
