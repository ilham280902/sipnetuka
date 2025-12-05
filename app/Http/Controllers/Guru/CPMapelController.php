<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\CPMapel;
use App\Models\Jadwal;
use App\Models\Mapel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CPMapelController extends Controller
{
    // =====================================================
    // BASE ROUTE (Guru atau WaliKelas)
    // =====================================================
    private function getBaseRoute()
    {
        $role = Auth::user()->role;

        return $role === 'WaliKelas'
            ? 'walikelas.cp.'
            : 'guru.cp.';
    }

    // =====================================================
    // REDIRECT SELECTOR
    // =====================================================
    private function redirectBasedOnRole($route, $message)
    {
        return redirect()
            ->route($this->getBaseRoute() . $route)
            ->with('success', $message);
    }

    // =====================================================
    // VIEW SELECTOR (PAKAI SATU VIEW SAJA: guru.cp)
    // =====================================================
    private function viewShared($view, $data = [])
    {
        return view("guru.cp.$view", $data);
    }

    // =====================================================
    // INDEX
    // =====================================================
    public function index(Request $request)
    {
        $user = Auth::user();
        $guru = $user->guru;

        $mapelDiampu = Jadwal::where('Id_Guru', $guru->Id_Guru)->pluck('Id_Mapel')->unique();

        $filter_mapel = $request->mapel;
        $search       = $request->search;

        $cp = CPMapel::with('mapel')
            ->whereIn('Id_Mapel', $mapelDiampu)
            ->when($search, fn($q) =>
                $q->where(function ($query) use ($search) {
                    $query->where('Kode_CP', 'like', "%$search%")
                          ->orWhere('Deskripsi_CP', 'like', "%$search%");
                })
            )
            ->when($filter_mapel, fn($q) => $q->where('Id_Mapel', $filter_mapel))
            ->orderBy('Id_Mapel')
            ->orderBy('Kode_CP')
            ->paginate(10);

        $mapelList = Mapel::whereIn('Id_Mapel', $mapelDiampu)->get();

        $baseRoute = $this->getBaseRoute();

        return $this->viewShared('index', compact('cp', 'mapelList', 'baseRoute'));
    }

    // =====================================================
    // CREATE
    // =====================================================
    public function create()
    {
        $user = Auth::user();
        $guru = $user->guru;

        $mapel = Jadwal::where('Id_Guru', $guru->Id_Guru)
            ->with('mapel')
            ->get()
            ->pluck('mapel')
            ->unique('Id_Mapel');

        if ($mapel->isEmpty()) {
            return $this->redirectBasedOnRole('index', 'Anda belum memiliki mapel yang diampu.');
        }

        $baseRoute = $this->getBaseRoute();

        return $this->viewShared('create', compact('mapel', 'baseRoute'));
    }

    // =====================================================
    // STORE
    // =====================================================
    public function store(Request $request)
    {
        $request->validate([
            'Id_Mapel'      => 'required|exists:mapel,Id_Mapel',
            'Kode_CP'       => 'required|max:50',
            'Deskripsi_CP'  => 'required',
        ]);

        CPMapel::create($request->only('Id_Mapel', 'Kode_CP', 'Deskripsi_CP'));

        return $this->redirectBasedOnRole('index', 'CP Mapel berhasil ditambahkan.');
    }

    // =====================================================
    // EDIT
    // =====================================================
    public function edit($id)
    {
        $user = Auth::user();
        $guru = $user->guru;

        $cp = CPMapel::findOrFail($id);

        $mapel = Jadwal::where('Id_Guru', $guru->Id_Guru)
            ->with('mapel')
            ->get()
            ->pluck('mapel')
            ->unique('Id_Mapel');

        $baseRoute = $this->getBaseRoute();

        return $this->viewShared('edit', compact('cp', 'mapel', 'baseRoute'));
    }

    // =====================================================
    // UPDATE
    // =====================================================
    public function update(Request $request, $id)
    {
        $request->validate([
            'Id_Mapel'      => 'required|exists:mapel,Id_Mapel',
            'Kode_CP'       => 'required|max:50',
            'Deskripsi_CP'  => 'required',
        ]);

        $cp = CPMapel::findOrFail($id);
        $cp->update($request->only('Id_Mapel', 'Kode_CP', 'Deskripsi_CP'));

        return $this->redirectBasedOnRole('index', 'CP Mapel berhasil diperbarui.');
    }

    // =====================================================
    // DELETE
    // =====================================================
    public function destroy($id)
    {
        $cp = CPMapel::findOrFail($id);
        $cp->delete();

        return $this->redirectBasedOnRole('index', 'CP Mapel berhasil dihapus.');
    }
}
