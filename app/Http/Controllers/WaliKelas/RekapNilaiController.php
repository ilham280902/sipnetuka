<?php

namespace App\Http\Controllers\WaliKelas;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Jadwal;
use App\Models\Siswa;
use App\Models\Nilai;
use App\Models\NilaiHarian;
use Barryvdh\DomPDF\Facade\Pdf;


class RekapNilaiController extends Controller
{
    public function index()
    {
        // Pastikan role sesuai enum database
        if (Auth::user()->role !== 'WaliKelas') {
            return back()->with('error', 'Anda bukan wali kelas.');
        }

        // Ambil data guru dari relasi user -> guru
        $guru = Auth::user()->guru;

        if (!$guru) {
            return back()->with('error', 'Data guru tidak ditemukan.');
        }

        // Guru hanya punya satu kelas (hasOne)
        $kelas = $guru->kelas;

        if (!$kelas) {
            return back()->with('error', 'Anda belum ditetapkan sebagai wali kelas manapun.');
        }

        // Ambil semua siswa di kelas tsb
        $siswa = Siswa::where('Id_Kelas', $kelas->Id_Kelas)
            ->orderBy('Nama')
            ->get();

        // Ambil jadwal (mapel)
        $jadwal = Jadwal::with('mapel')
            ->where('Id_Kelas', $kelas->Id_Kelas)
            ->get();

        // Ambil daftar mapel unik di kelas tsb
        $mapelList = Jadwal::with('mapel')
            ->where('Id_Kelas', $kelas->Id_Kelas)
            ->get()
            ->unique('Id_Mapel')
            ->map(fn($j) => [
                'id_mapel' => $j->Id_Mapel,
                'nama_mapel' => $j->mapel->Nama_Mapel
            ])
            ->values();

        // Hitung nilai
        $rekap = [];

        foreach ($siswa as $s) {
            $nilaiPerMapel = [];
            $total = 0;
            $count = count($mapelList);

            foreach ($mapelList as $m) {

                // Ambil semua jadwal mapel tsb (hari beda tetap dihitung)
                $jadwalIds = Jadwal::where('Id_Kelas', $kelas->Id_Kelas)
                    ->where('Id_Mapel', $m['id_mapel'])
                    ->pluck('Id_Jadwal');

                // Ambil nilai uts & uas dari salah satu jadwal (utamakan yg ada nilai)
                $nilai = Nilai::where('Id_Siswa', $s->Id_Siswa)
                    ->whereIn('Id_Jadwal', $jadwalIds)
                    ->first();

                // Hitung nilai harian dari semua jadwal yg sama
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
                'rata' => $count > 0 ? round($total / $count, 2) : 0
            ];
        }


        return view('walikelas.rekap.index', compact(
            'kelas',
            'mapelList',
            'rekap'
        ));
    }

    public function exportPdf()
    {
        if (Auth::user()->role !== 'WaliKelas') {
            return back()->with('error', 'Anda bukan wali kelas.');
        }

        $guru = Auth::user()->guru;

        if (!$guru) {
            return back()->with('error', 'Data guru tidak ditemukan.');
        }

        $kelas = $guru->kelas;

        if (!$kelas) {
            return back()->with('error', 'Anda belum ditetapkan sebagai wali kelas manapun.');
        }

        // Ambil siswa
        $siswa = Siswa::where('Id_Kelas', $kelas->Id_Kelas)
            ->orderBy('Nama')
            ->get();

        // Ambil mapel unik
        $mapelList = Jadwal::with('mapel')
            ->where('Id_Kelas', $kelas->Id_Kelas)
            ->get()
            ->unique('Id_Mapel')
            ->map(fn($j) => [
                'id_mapel' => $j->Id_Mapel,
                'nama_mapel' => $j->mapel->Nama_Mapel
            ])
            ->values();

        // Hitung nilai sama seperti index()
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
                'rata' => $count > 0 ? round($total / $count, 2) : 0
            ];
        }

        // Load PDF view
        $pdf = Pdf::loadView('walikelas.rekap.pdf', [
            'kelas' => $kelas,
            'mapelList' => $mapelList,
            'rekap' => $rekap
        ]);

        return $pdf->stream('Rekap-Nilai-Kelas-' . $kelas->Nama_Kelas . '.pdf');
    }
}
