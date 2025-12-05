<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Http\Request;
use App\Exports\SiswaExport;
use Maatwebsite\Excel\Facades\Excel;

class SiswaController extends Controller
{
    /**
     * Tampilkan semua siswa + filter + search
     */
    public function index(Request $request)
    {
        $query = Siswa::with('kelas');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('NIS', 'like', "%{$search}%")
                    ->orWhere('Nama', 'like', "%{$search}%");
            });
        }

        // Filter by Kelas
        if ($request->filled('kelas')) {
            $query->where('Id_Kelas', $request->kelas);
        }

        // Sorting
        $sortField = $request->get('sort', 'NIS');
        $sortDirection = $request->get('direction', 'asc');

        $allowedSorts = ['NIS', 'Nama', 'Gender', 'Agama', 'Kelas'];

        if ($sortField == 'Kelas') {
            $query->join('kelas', 'kelas.Id_Kelas', '=', 'siswa.Id_Kelas')
                ->orderBy('kelas.Nama_Kelas', $sortDirection)
                ->select('siswa.*'); // jangan lupa reset select agar data siswa tetap lengkap
        } elseif (in_array($sortField, $allowedSorts)) {
            $query->orderBy($sortField, $sortDirection);
        }


        $siswa = $query->paginate(10);
        $kelas = Kelas::all();

        return view('admin.siswa.index', compact('siswa', 'kelas'));
    }

    public function create()
    {
        $kelas = Kelas::orderBy('Nama_Kelas', 'asc')->get();
        return view('admin.siswa.create', compact('kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'NIS' => 'required|unique:siswa,NIS',
            'Nama' => 'required',
            'Gender' => 'required',
            'Agama' => 'required',
            'Id_Kelas' => 'nullable|exists:kelas,Id_Kelas',
        ]);

        Siswa::create($request->all());

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);
        $kelas = Kelas::orderBy('Nama_Kelas', 'asc')->get();

        return view('admin.siswa.edit', compact('siswa', 'kelas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'NIS' => 'required|unique:siswa,NIS,' . $id . ',Id_Siswa',
            'Nama' => 'required',
            'Gender' => 'required',
            'Agama' => 'required',
            'Id_Kelas' => 'nullable|exists:kelas,Id_Kelas',
        ]);

        $siswa = Siswa::findOrFail($id);
        $siswa->update($request->all());

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Siswa::destroy($id);

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil dihapus!');
    }

    /**
     * ✅ Export hanya siswa sesuai kelas yang dipilih
     */
    public function export($kelas)
    {
        return Excel::download(new SiswaExport($kelas), 'data_siswa_kelas.xlsx');
    }
}
