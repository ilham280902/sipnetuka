<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Siswa;
use App\Models\Nilai;
use App\Models\NilaiHarian;
use App\Models\Kelas;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanKelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::orderBy('Nama_Kelas')->get();
        return view('kepsek.laporan.kelas.index', compact('kelas'));
    }

    public function show($idKelas)
    {
        $kelas = Kelas::findOrFail($idKelas);

        $siswa = Siswa::where('Id_Kelas', $kelas->Id_Kelas)
            ->orderBy('Nama')
            ->get();

        $mapelList = Jadwal::with('mapel')
            ->where('Id_Kelas', $kelas->Id_Kelas)
            ->get()
            ->unique('Id_Mapel')
            ->map(fn($j) => [
                'id_mapel' => $j->Id_Mapel,
                'nama_mapel' => $j->mapel->Nama_Mapel
            ])
            ->values();

        $rekap = [];

        foreach ($siswa as $s) {
            $nilaiPerMapel = [];
            $total = 0;
            $count = count($mapelList);

            foreach ($mapelList as $m) {
                $jadwalIds = Jadwal::where('Id_Kelas', $kelas->Id_Kelas)
                    ->where('Id_Mapel', $m['id_mapel'])
                    ->pluck('Id_Jadwal');

                $nilai = Nilai::where('Id_Siswa', $s->Id_Siswa)
                    ->whereIn('Id_Jadwal', $jadwalIds)
                    ->first();

                $rataHarian = NilaiHarian::where('Id_Siswa', $s->Id_Siswa)
                    ->whereIn('Id_Jadwal', $jadwalIds)
                    ->avg('Nilai') ?? 0;

                $uts = $nilai->Nilai_UTS ?? 0;
                $uas = $nilai->Nilai_UAS ?? 0;

                $nilaiAkhir = ($rataHarian * 0.50) + ($uts * 0.25) + ($uas * 0.25);
                $nilaiAkhir = round($nilaiAkhir, 2);

                $nilaiPerMapel[$m['nama_mapel']] = $nilaiAkhir;
                $total += $nilaiAkhir;
            }

            $rekap[] = [
                'nama' => $s->Nama,
                'nilai' => $nilaiPerMapel,
                'total' => round($total, 2),
                'rata'  => $count > 0 ? round($total / $count, 2) : 0
            ];
        }

        return view('kepsek.laporan.kelas.show', compact(
            'kelas',
            'mapelList',
            'rekap'
        ));
    }

    // -----------------------------
    //   EXPORT PDF
    // -----------------------------
    public function exportPdf($id)
    {
        $kelas      = Kelas::findOrFail($id);
        $mapelList  = $this->getMapelList($id);
        $rekap      = $this->getRekapNilai($id);
        $kkm        = 77;

        $pdf = Pdf::loadView('kepsek.laporan.kelas.pdf', [
            'kelas'     => $kelas,
            'rekap'     => $rekap,
            'mapelList' => $mapelList,
            'kkm'       => $kkm,
        ])->setPaper('a4', 'landscape');

        return $pdf->stream("Laporan_Kelas_{$kelas->Nama_Kelas}.pdf");
    }

    // ------------------------------------------------
    //  METHOD YANG TADI ERROR KARENA BELUM DIBUAT
    // ------------------------------------------------
    private function getMapelList($idKelas)
    {
        return Jadwal::with('mapel')
            ->where('Id_Kelas', $idKelas)
            ->get()
            ->unique('Id_Mapel')
            ->map(fn($j) => [
                'id_mapel'   => $j->Id_Mapel,
                'nama_mapel' => $j->mapel->Nama_Mapel
            ])
            ->values();
    }

    private function getRekapNilai($idKelas)
    {
        $kelas = Kelas::findOrFail($idKelas);

        $siswa = Siswa::where('Id_Kelas', $kelas->Id_Kelas)
            ->orderBy('Nama')
            ->get();

        $mapelList = $this->getMapelList($idKelas);

        $rekap = [];

        foreach ($siswa as $s) {
            $nilaiPerMapel = [];
            $total = 0;
            $count = count($mapelList);

            foreach ($mapelList as $m) {
                $jadwalIds = Jadwal::where('Id_Kelas', $kelas->Id_Kelas)
                    ->where('Id_Mapel', $m['id_mapel'])
                    ->pluck('Id_Jadwal');

                $nilai = Nilai::where('Id_Siswa', $s->Id_Siswa)
                    ->whereIn('Id_Jadwal', $jadwalIds)
                    ->first();

                $rataHarian = NilaiHarian::where('Id_Siswa', $s->Id_Siswa)
                    ->whereIn('Id_Jadwal', $jadwalIds)
                    ->avg('Nilai') ?? 0;

                $uts = $nilai->Nilai_UTS ?? 0;
                $uas = $nilai->Nilai_UAS ?? 0;

                $nilaiAkhir = ($rataHarian * 0.50) + ($uts * 0.25) + ($uas * 0.25);
                $nilaiAkhir = round($nilaiAkhir, 2);

                $nilaiPerMapel[$m['nama_mapel']] = $nilaiAkhir;
                $total += $nilaiAkhir;
            }

            $rekap[] = [
                'nama' => $s->Nama,
                'nilai' => $nilaiPerMapel,
                'total' => round($total, 2),
                'rata'  => $count > 0 ? round($total / $count, 2) : 0
            ];
        }

        return $rekap;
    }
}
