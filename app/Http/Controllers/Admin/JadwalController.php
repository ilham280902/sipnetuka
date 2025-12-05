<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Guru;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class JadwalController extends Controller
{
    // ================================
    // INDEX
    // ================================
    public function index(Request $request)
    {
        $search = $request->search;
        $filter_kelas = $request->kelas;
        $filter_mapel = $request->mapel;
        $filter_hari = $request->hari;
        $filter_tahun = $request->tahun_ajaran;
        $filter_semester = $request->semester;

        $jadwal = Jadwal::with(['kelas', 'mapel', 'guru', 'tahunAjaran'])
            ->join('kelas', 'kelas.Id_Kelas', '=', 'jadwal.Id_Kelas') // ⬅️ JOIN UNTUK SORTING
            ->when(
                $search,
                fn($q) =>
                $q->whereHas('guru', fn($x) =>
                    $x->where('Nama', 'like', "%$search%"))
                    ->orWhereHas('mapel', fn($m) =>
                        $m->where('Nama_Mapel', 'like', "%$search%"))
            )
            ->when($filter_kelas, fn($q) => $q->where('jadwal.Id_Kelas', $filter_kelas))
            ->when($filter_mapel, fn($q) => $q->where('Id_Mapel', $filter_mapel))
            ->when($filter_hari, fn($q) => $q->where('Hari', $filter_hari))

            ->when(
                $filter_tahun,
                fn($q) =>
                $q->whereHas(
                    'tahunAjaran',
                    fn($t) =>
                    $t->where('Tahun', $filter_tahun)
                )
            )
            ->when(
                $filter_semester,
                fn($q) =>
                $q->whereHas(
                    'tahunAjaran',
                    fn($t) =>
                    $t->where('Semester', $filter_semester)
                )
            )

            ->orderBy('kelas.Nama_Kelas', 'asc')
            ->orderBy('jadwal.Hari', 'asc')
            ->orderBy('jadwal.Jam_Mulai', 'asc')

            ->select('jadwal.*')
            ->paginate(10);

        $kelas = Kelas::all();
        $mapel = Mapel::all();
        $guru = Guru::all();
        $tahun_ajaran = TahunAjaran::select('Tahun')
            ->groupBy('Tahun')
            ->orderBy('Tahun', 'desc')
            ->get();

        return view('admin.jadwal.index', compact(
            'jadwal',
            'kelas',
            'mapel',
            'guru',
            'tahun_ajaran'
        ));
    }



    // ================================
    // CREATE
    // ================================
    public function create()
    {
        $kelas = Kelas::all();
        $mapel = Mapel::all();
        $guru = Guru::all();
        $tahun_ajaran = TahunAjaran::all();

        return view('admin.jadwal.create', compact(
            'kelas',
            'mapel',
            'guru',
            'tahun_ajaran'
        ));
    }

    // ================================
    // STORE
    // ================================
    public function store(Request $request)
    {
        $request->validate([
            'Id_Kelas' => 'required',
            'Id_Mapel' => 'required',
            'Id_Guru' => 'required',
            'Id_TA' => 'required',
            'Hari' => 'required',
            'Jam_Mulai' => 'required',
            'Jam_Selesai' => 'required',
        ]);

        Jadwal::create([
            'Id_Kelas' => $request->Id_Kelas,
            'Id_Mapel' => $request->Id_Mapel,
            'Id_Guru' => $request->Id_Guru,
            'Id_TA' => $request->Id_TA,
            'Hari' => $request->Hari,
            'Jam_Mulai' => $request->Jam_Mulai,
            'Jam_Selesai' => $request->Jam_Selesai,
        ]);

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    // ================================
    // EDIT
    // ================================
    public function edit($id)
    {
        $jadwal = Jadwal::findOrFail($id);
        $kelas = Kelas::all();
        $mapel = Mapel::all();
        $guru = Guru::all();
        $tahun_ajaran = TahunAjaran::all();

        return view('admin.jadwal.edit', compact(
            'jadwal',
            'kelas',
            'mapel',
            'guru',
            'tahun_ajaran'
        ));
    }

    // ================================
    // UPDATE
    // ================================
    public function update(Request $request, $id)
    {
        $request->validate([
            'Id_Kelas' => 'required',
            'Id_Mapel' => 'required',
            'Id_Guru' => 'required',
            'Id_TA' => 'required',
            'Hari' => 'required',
            'Jam_Mulai' => 'required',
            'Jam_Selesai' => 'required',
        ]);

        $jadwal = Jadwal::findOrFail($id);

        $jadwal->update([
            'Id_Kelas' => $request->Id_Kelas,
            'Id_Mapel' => $request->Id_Mapel,
            'Id_Guru' => $request->Id_Guru,
            'Id_TA' => $request->Id_TA,
            'Hari' => $request->Hari,
            'Jam_Mulai' => $request->Jam_Mulai,
            'Jam_Selesai' => $request->Jam_Selesai,
        ]);

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    // ================================
    // DELETE
    // ================================
    public function destroy($id)
    {
        $jadwal = Jadwal::findOrFail($id);
        $jadwal->delete();

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil dihapus.');
    }

    public function exportPdf()
    {
        $jadwal = Jadwal::with(['kelas', 'mapel', 'guru'])
            ->orderBy('Hari')
            ->orderBy('Jam_Mulai')
            ->get();

        $kelas = Kelas::orderBy('Nama_Kelas')->get();
        $tahun_ajaran = TahunAjaran::orderBy('Tahun', 'desc')->first();

        // Jam unik sesuai input di DB
        $jam = Jadwal::select('Jam_Mulai', 'Jam_Selesai')
            ->groupBy('Jam_Mulai', 'Jam_Selesai')
            ->orderBy('Jam_Mulai')
            ->get();

        // Hari unik
        $hariList = Jadwal::select('Hari')
            ->groupBy('Hari')
            ->orderBy('Hari')
            ->pluck('Hari')
            ->toArray();

        // Legend: daftar jadwal unik utk tabel bawah
        $legend = $jadwal->unique('Id_Jadwal')->sortBy('Id_Jadwal');

        $pdf = Pdf::loadView('admin.jadwal.pdf', compact(
            'jadwal',
            'kelas',
            'jam',
            'tahun_ajaran',
            'hariList',
            'legend'
        ))->setPaper('a4', 'landscape');

        return $pdf->stream('Jadwal-Pelajaran.pdf');
    }

}
