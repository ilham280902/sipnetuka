<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\NilaiHarian;
use App\Models\Jadwal;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\CpMapel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NilaiHarianController extends Controller
{
    // ===============================
    // BASE ROUTE SELECTOR
    // ===============================
    private function getBaseRoute()
    {
        return Auth::user()->role === 'WaliKelas'
            ? 'nilai_harian.'     // walikelas → names('nilai_harian')
            : 'nilai-harian.';    // guru → names('nilai-harian')
    }

    // ===============================
    // VIEW SELECTOR
    // (gunakan view guru.nilai-harian)
    // ===============================
    private function viewShared($view, $data = [])
    {
        return view("guru.nilai-harian.$view", $data);
    }

    // ===============================
    // GET ID_GURU DARI USER
    // ===============================
    private function getGuru()
    {
        $guru = Auth::user()->guru;

        if (!$guru) {
            abort(403, "Akun ini tidak terhubung ke data guru.");
        }

        return $guru;
    }

    // ===============================
    // INDEX
    // ===============================
    public function index(Request $request)
    {
        $guru = $this->getGuru();

        $jadwalGuru = Jadwal::where('Id_Guru', $guru->Id_Guru)->pluck('Id_Jadwal');

        $query = NilaiHarian::whereIn('Id_Jadwal', $jadwalGuru);

        if ($request->kelas) {
            $query->whereHas('siswa', fn($q) => $q->where('Id_Kelas', $request->kelas));
        }
        if ($request->siswa)
            $query->where('Id_Siswa', $request->siswa);
        if ($request->cp)
            $query->where('Id_CP', $request->cp);
        if ($request->jenis)
            $query->where('Jenis', $request->jenis);

        $nilai = $query->get();

        $kelasList = Kelas::whereHas('jadwal', fn($q) => $q->where('Id_Guru', $guru->Id_Guru))->get();
        $siswaList = $request->kelas ? Siswa::where('Id_Kelas', $request->kelas)->get() : collect();
        $mapelGuru = Jadwal::where('Id_Guru', $guru->Id_Guru)->pluck('Id_Mapel');
        $cpList = CPMapel::whereIn('Id_Mapel', $mapelGuru)->get();
        $jenisList = ['Tugas', 'PR', 'Kuis', 'Ulangan Harian', 'Remedial'];

        $baseRoute = $this->getBaseRoute();

        return $this->viewShared('index', compact(
            'nilai',
            'kelasList',
            'siswaList',
            'cpList',
            'jenisList',
            'baseRoute'
        ));
    }

    // ===============================
    // CREATE
    // ===============================
    public function create(Request $request)
    {
        $guru = $this->getGuru();
        $baseRoute = $this->getBaseRoute();

        $jadwal = Jadwal::where('Id_Guru', $guru->Id_Guru)
            ->with(['mapel', 'kelas'])
            ->get()
            ->unique(fn($j) => $j->Id_Mapel . '-' . $j->Id_Kelas)
            ->values();

        $cpList = collect();
        $siswaList = collect();

        if ($request->has('jadwal_id') && $request->jadwal_id != '') {
            $selectedJadwal = Jadwal::with('mapel', 'kelas')->find($request->jadwal_id);

            if ($selectedJadwal) {
                $cpList = CpMapel::where('Id_Mapel', $selectedJadwal->Id_Mapel)->get();
                $siswaList = Siswa::where('Id_Kelas', $selectedJadwal->Id_Kelas)->get();
            }
        }

        return $this->viewShared('create', compact(
            'jadwal',
            'cpList',
            'siswaList',
            'baseRoute'
        ));
    }


    // ===============================
    // STORE
    // ===============================
    public function store(Request $request)
    {
        $guru = $this->getGuru();

        $request->validate([
            'Id_Jadwal' => 'required',
            'Id_Siswa' => 'required',
            'Id_CP' => 'required',
            'Jenis' => 'required',
            'Nilai' => 'required|integer|min:0|max:100',
            'Tanggal' => 'required|date',
            'Keterangan' => 'nullable'
        ]);

        $valid = Jadwal::where('Id_Jadwal', $request->Id_Jadwal)
            ->where('Id_Guru', $guru->Id_Guru)
            ->exists();

        if (!$valid)
            abort(403, "Anda tidak mengajar jadwal ini.");

        NilaiHarian::create($request->all());

        return redirect()
            ->route($this->getBaseRoute() . 'index')
            ->with('success', 'Nilai berhasil ditambahkan.');
    }

    // ===============================
    // EDIT
    // ===============================
    public function edit($id)
    {
        $guru = $this->getGuru();

        $nilai = NilaiHarian::findOrFail($id);

        if ($nilai->jadwal->Id_Guru !== $guru->Id_Guru) {
            abort(403, 'Anda tidak mengajar jadwal ini.');
        }

        $jadwal = Jadwal::where('Id_Guru', $guru->Id_Guru)
            ->with(['mapel', 'kelas'])
            ->get()
            ->unique(fn($j) => $j->Id_Mapel . '-' . $j->Id_Kelas)
            ->values();

        $baseRoute = $this->getBaseRoute();

        return $this->viewShared('edit', compact('nilai', 'jadwal', 'baseRoute'));
    }

    // ===============================
    // UPDATE
    // ===============================
    public function update(Request $request, $id)
    {
        $guru = $this->getGuru();

        $nilai = NilaiHarian::findOrFail($id);

        if ($nilai->jadwal->Id_Guru !== $guru->Id_Guru) {
            abort(403);
        }

        $request->validate([
            'Id_Jadwal' => 'required',
            'Id_Siswa' => 'required',
            'Id_CP' => 'required',
            'Jenis' => 'required',
            'Nilai' => 'required|integer|min:0|max:100',
            'Tanggal' => 'required|date',
            'Keterangan' => 'nullable'
        ]);

        $nilai->update($request->all());

        return redirect()
            ->route($this->getBaseRoute() . 'index')
            ->with('success', 'Nilai berhasil diperbarui.');
    }

    // ===============================
    // DELETE
    // ===============================
    public function destroy($id)
    {
        $guru = $this->getGuru();

        $nilai = NilaiHarian::findOrFail($id);

        if ($nilai->jadwal->Id_Guru !== $guru->Id_Guru) {
            abort(403);
        }

        $nilai->delete();

        return redirect()
            ->route($this->getBaseRoute() . 'index')
            ->with('success', 'Nilai berhasil dihapus.');
    }


}
