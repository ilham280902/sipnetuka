<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use App\Models\Nilai;
use App\Models\NilaiHarian;
use App\Models\Jadwal;
use App\Models\TahunAjaran;
use App\Models\Kelas;
use App\Models\Mapel;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanNilaiController extends Controller
{
    private function hitungRataHarian($id_siswa, $id_jadwal)
    {
        return NilaiHarian::where('Id_Siswa', $id_siswa)
            ->where('Id_Jadwal', $id_jadwal)
            ->avg('Nilai') ?? 0;
    }

    private function hitungNilaiAkhir($nilai)
    {
        $rata = $this->hitungRataHarian($nilai->Id_Siswa, $nilai->Id_Jadwal);

        return round(($rata * 0.50)
            + ($nilai->Nilai_UTS * 0.25)
            + ($nilai->Nilai_UAS * 0.25), 2);
    }

    public function index()
    {
        $taAktif = TahunAjaran::where('status', 'Aktif')->first();

        if (!$taAktif) {
            return view('kepsek.laporan.nilai.index', [
                'kelas' => [],
                'mapel' => [],
                'taAktif' => null,
            ])->with('error', 'Tidak ada Tahun Ajaran Aktif.');
        }

        $jadwalAktif = Jadwal::where('Id_TA', $taAktif->Id_TA)->get();
        $kelas = Kelas::whereIn('Id_Kelas', $jadwalAktif->pluck('Id_Kelas'))->get();
        $mapel = Mapel::whereIn('Id_Mapel', $jadwalAktif->pluck('Id_Mapel'))->get();

        return view('kepsek.laporan.nilai.index', compact('kelas', 'mapel', 'taAktif'));
    }

    public function show($kelas_id, $mapel_id)
    {
        $kelas = Kelas::find($kelas_id);
        $mapel = Mapel::find($mapel_id);

        if (!$kelas || !$mapel) {
            return back()->with('error', 'Data kelas atau mapel tidak ditemukan.');
        }

        $taAktif = TahunAjaran::where('status', 'Aktif')->firstOrFail();

        $nilai = Nilai::whereHas('jadwal', function ($q) use ($kelas_id, $mapel_id, $taAktif) {
            $q->where('Id_TA', $taAktif->Id_TA)
              ->where('Id_Kelas', $kelas_id)
              ->where('Id_Mapel', $mapel_id);
        })
        ->with(['siswa'])
        ->get();

        foreach ($nilai as $n) {
            $n->rata_harian = $this->hitungRataHarian($n->Id_Siswa, $n->Id_Jadwal);
            $n->nilai_akhir = $this->hitungNilaiAkhir($n);
        }

        return view('kepsek.laporan.nilai.show', compact(
            'nilai', 'kelas', 'mapel', 'taAktif'
        ));
    }

    public function exportPDF($kelas_id, $mapel_id)
    {
        $kelas = Kelas::find($kelas_id);
        $mapel = Mapel::find($mapel_id);

        if (!$kelas || !$mapel) {
            return back()->with('error', 'Data kelas atau mapel tidak ditemukan.');
        }

        $taAktif = TahunAjaran::where('status', 'Aktif')->firstOrFail();

        $nilai = Nilai::whereHas('jadwal', function ($q) use ($kelas_id, $mapel_id, $taAktif) {
            $q->where('Id_TA', $taAktif->Id_TA)
              ->where('Id_Kelas', $kelas_id)
              ->where('Id_Mapel', $mapel_id);
        })
        ->with(['siswa'])
        ->get();

        foreach ($nilai as $n) {
            $n->rata_harian = $this->hitungRataHarian($n->Id_Siswa, $n->Id_Jadwal);
            $n->nilai_akhir = $this->hitungNilaiAkhir($n);
        }

        $logo = public_path('images/logo-sekolah.png');

        $pdf = Pdf::loadView('kepsek.laporan.nilai.pdf', compact(
            'nilai', 'kelas', 'mapel', 'taAktif', 'logo'
        ))->setPaper('A4', 'portrait');

        return $pdf->download("Laporan-Nilai-{$kelas->Nama_Kelas}-{$mapel->Nama_Mapel}.pdf");
    }
}
