<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Nilai;
use App\Models\Jadwal;
use App\Models\Siswa;
use App\Models\NilaiHarian;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NilaiController extends Controller
{
    /* ===============================
       BASE ROUTE SELECTOR
       =============================== */
    private function getBaseRoute()
    {
        return Auth::user()->role === 'WaliKelas'
            ? 'walikelas.nilai.'
            : 'guru.nilai.';
    }

    /* ===============================
       VIEW SELECTOR
       =============================== */
    private function viewShared($view, $data = [])
    {
        return view("guru.nilai.$view", $data);
    }

    /* ===============================
       GET GURU
       =============================== */
    private function getGuru()
    {
        $guru = Auth::user()->guru;

        if (!$guru) {
            abort(403, "Akun tidak terhubung ke data guru.");
        }

        return $guru;
    }

    /* ===============================
       INDEX
       =============================== */
    public function index(Request $request)
    {
        $guru = $this->getGuru();

        $jadwalGuru = Jadwal::where('Id_Guru', $guru->Id_Guru)
            ->with(['kelas','mapel','tahunAjaran'])
            ->get();

        if ($jadwalGuru->isEmpty()) {
            return $this->viewShared('index', [
                'nilai' => [],
                'kelas' => [],
                'mapel' => [],
                'tahun_ajaran' => [],
                'semester' => [],
            ]);
        }

        $kelas = $jadwalGuru->pluck('kelas')->filter()->unique('Id_Kelas');
        $mapel = $jadwalGuru->pluck('mapel')->filter()->unique('Id_Mapel');

        $tahunAjaranList = TahunAjaran::whereIn('Id_TA', $jadwalGuru->pluck('Id_TA'))
            ->orderBy('Tahun','desc')
            ->orderBy('Semester','asc')
            ->get();

        $tahun_ajaran = $tahunAjaranList->unique('Tahun');
        $semester = $tahunAjaranList->unique('Semester');

        // Query nilai
        $nilaiQuery = Nilai::whereIn('Id_Jadwal', $jadwalGuru->pluck('Id_Jadwal'))
            ->with(['siswa','jadwal.kelas','jadwal.mapel','jadwal.tahunAjaran']);

        if ($request->filled('kelas_id')) {
            $nilaiQuery->whereHas('jadwal', fn($q) =>
                $q->where('Id_Kelas', $request->kelas_id)
            );
        }
        if ($request->filled('mapel_id')) {
            $nilaiQuery->whereHas('jadwal', fn($q) =>
                $q->where('Id_Mapel', $request->mapel_id)
            );
        }
        if ($request->filled('tahun_id')) {
            $nilaiQuery->whereHas('jadwal.tahunAjaran', fn($t) =>
                $t->where('Tahun', $request->tahun_id)
            );
        }
        if ($request->filled('semester_id')) {
            $nilaiQuery->whereHas('jadwal.tahunAjaran', fn($t) =>
                $t->where('Semester', $request->semester_id)
            );
        }

        $nilai = $nilaiQuery->get();

        foreach ($nilai as $n) {
            if (!$n->jadwal) continue;

            $n->rata_harian = $this->hitungRataHarian($n->Id_Siswa, $n->Id_Jadwal);
            $n->nilai_akhir = $this->hitungNilaiAkhir($n);
        }

        return $this->viewShared('index', compact(
            'nilai', 'kelas', 'mapel', 'tahun_ajaran', 'semester'
        ));
    }

    /* ===============================
       CREATE
       =============================== */
    public function create()
    {
        $guru = $this->getGuru();

        $jadwal = Jadwal::where('Id_Guru', $guru->Id_Guru)
            ->with(['mapel','kelas','kelas.siswa'])
            ->get()
            ->unique(fn($j) => $j->Id_Mapel . '-' . $j->Id_Kelas)
            ->values();

        return $this->viewShared('create', compact('jadwal'));
    }

    /* ===============================
       STORE
       =============================== */
    public function store(Request $request)
    {
        $guru = $this->getGuru();

        $request->validate([
            'Id_Jadwal' => 'required|integer',
            'Id_Siswa' => 'required|integer',
            'Nilai_UTS' => 'required|integer|min:0|max:100',
            'Nilai_UAS' => 'required|integer|min:0|max:100',
        ]);

        $valid = Jadwal::where('Id_Jadwal', $request->Id_Jadwal)
            ->where('Id_Guru', $guru->Id_Guru)
            ->exists();

        if (!$valid) abort(403);

        Nilai::create($request->only([
            'Id_Jadwal','Id_Siswa','Nilai_UTS','Nilai_UAS'
        ]));

        return redirect()->route($this->getBaseRoute().'index')
            ->with('success','Nilai berhasil ditambahkan.');
    }

    /* ===============================
       EDIT
       =============================== */
    public function edit($id)
    {
        $guru = $this->getGuru();

        $nilai = Nilai::with('jadwal')->findOrFail($id);

        if ($nilai->jadwal->Id_Guru !== $guru->Id_Guru) abort(403);

        $jadwal = Jadwal::where('Id_Guru', $guru->Id_Guru)
            ->with(['kelas','mapel'])
            ->get()
            ->unique(fn($j) => $j->Id_Mapel . '-' . $j->Id_Kelas)
            ->values();

        $kelasId = $nilai->jadwal->Id_Kelas ?? null;

        $siswa = $kelasId
            ? Siswa::where('Id_Kelas', $kelasId)->orderBy('Nama')->get()
            : collect();

        return $this->viewShared('edit', compact('nilai','jadwal','siswa'));
    }

    /* ===============================
       UPDATE
       =============================== */
    public function update(Request $request, $id)
    {
        $guru = $this->getGuru();

        $request->validate([
            'Nilai_UTS' => 'required|integer|min:0|max:100',
            'Nilai_UAS' => 'required|integer|min:0|max:100',
        ]);

        $nilai = Nilai::with('jadwal')->findOrFail($id);

        if ($nilai->jadwal->Id_Guru !== $guru->Id_Guru) abort(403);

        $nilai->update($request->only(['Nilai_UTS','Nilai_UAS']));

        return redirect()->route($this->getBaseRoute().'index')
            ->with('success','Nilai berhasil diperbarui.');
    }

    /* ===============================
       DELETE
       =============================== */
    public function destroy($id)
    {
        $guru = $this->getGuru();

        $nilai = Nilai::with('jadwal')->findOrFail($id);

        if ($nilai->jadwal->Id_Guru !== $guru->Id_Guru) abort(403);

        $nilai->delete();

        return redirect()->route($this->getBaseRoute().'index')
            ->with('success','Nilai berhasil dihapus.');
    }

    /* ===============================
       PERHITUNGAN
       =============================== */
    private function hitungRataHarian($id_siswa, $id_jadwal)
    {
        return NilaiHarian::where('Id_Siswa', $id_siswa)
            ->where('Id_Jadwal', $id_jadwal)
            ->avg('Nilai') ?? 0;
    }

    private function hitungNilaiAkhir($nilai)
    {
        $rata = $this->hitungRataHarian($nilai->Id_Siswa, $nilai->Id_Jadwal);

        return ($rata * 0.50)
            + ($nilai->Nilai_UTS * 0.25)
            + ($nilai->Nilai_UAS * 0.25);
    }
}
