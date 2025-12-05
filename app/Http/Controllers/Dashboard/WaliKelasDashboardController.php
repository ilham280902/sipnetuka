<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Jadwal;
use App\Models\Siswa;
use App\Models\Nilai;
use App\Models\NilaiHarian;

class WaliKelasDashboardController extends Controller
{
    private int $KKM = 77;

    public function index()
    {
        $user = Auth::user();
        $guru = $user->guru ?? null;

        if (! $guru) {
            return redirect()->route('dashboard')->with('error', 'Data guru tidak ditemukan.');
        }

        $kelas = $guru->kelas ?? null;

        if (! $kelas) {
            return view('walikelas.dashboard')->with('error', 'Anda tidak terdaftar sebagai wali kelas.');
        }

        // ─────────────────── DATA DASAR ───────────────────
        $siswa = Siswa::where('Id_Kelas', $kelas->Id_Kelas)
            ->orderBy('Nama')
            ->get();

        $jadwal = Jadwal::with('mapel')
            ->where('Id_Kelas', $kelas->Id_Kelas)
            ->get();

        $mapelList = $jadwal->map(fn($j) => [
            'Id_Jadwal'  => $j->Id_Jadwal,
            'Nama_Mapel' => $j->mapel->Nama_Mapel ?? '-'
        ]);

        // ─────────────────── HITUNG NILAI ───────────────────
        $rekapSiswa = collect();
        $classAverages = [];
        $mapelTotals = [];
        $mapelCounts = [];

        foreach ($siswa as $s) {

            $perMapel = [];
            $totalAllMapel = 0;
            $countMapel = 0;

            foreach ($mapelList as $m) {

                $idJadwal = $m['Id_Jadwal'];

                // Cek nilai harian
                $adaHarian = NilaiHarian::where('Id_Siswa', $s->Id_Siswa)
                    ->where('Id_Jadwal', $idJadwal)
                    ->exists();

                $rataHarian = NilaiHarian::where('Id_Siswa', $s->Id_Siswa)
                    ->where('Id_Jadwal', $idJadwal)
                    ->avg('Nilai') ?? 0;

                // Cek nilai UTS/UAS
                $nilaiObj = Nilai::where('Id_Siswa', $s->Id_Siswa)
                    ->where('Id_Jadwal', $idJadwal)
                    ->first();

                $adaUTSUAS = $nilaiObj ? true : false;

                $uts = $nilaiObj->Nilai_UTS ?? 0;
                $uas = $nilaiObj->Nilai_UAS ?? 0;

                // sudah dinilai kalau salah satu ada
                $isAnyRecorded = $adaHarian || $adaUTSUAS;

                // rumus nilai akhir
                $nilaiAkhir = ($rataHarian * 0.50) + ($uts * 0.25) + ($uas * 0.25);
                $nilaiAkhir = round($nilaiAkhir, 2);

                $perMapel[$m['Nama_Mapel']] = [
                    'nilaiAkhir' => $nilaiAkhir,
                    'dinilai'    => $isAnyRecorded,
                    'rataHarian' => round($rataHarian, 2),
                    'uts'        => $uts,
                    'uas'        => $uas,
                ];

                // untuk rata-rata kelas
                $mapelTotals[$m['Nama_Mapel']] = ($mapelTotals[$m['Nama_Mapel']] ?? 0) + $nilaiAkhir;
                $mapelCounts[$m['Nama_Mapel']] = ($mapelCounts[$m['Nama_Mapel']] ?? 0) + 1;

                $totalAllMapel += $nilaiAkhir;
                $countMapel++;
            }

            $rataSemuaMapel = $countMapel ? round($totalAllMapel / $countMapel, 2) : 0;

            $rekapSiswa->push([
                'Id_Siswa' => $s->Id_Siswa,
                'nama'     => $s->Nama,
                'nilai'    => $perMapel,
                'rata'     => $rataSemuaMapel,
            ]);
        }

        // ─────────────────── RATA KELAS PER MAPEL ───────────────────
        foreach ($mapelTotals as $mapelName => $total) {
            $classAverages[$mapelName] = round($total / $mapelCounts[$mapelName], 2);
        }

        // ─────────────────── RINGKASAN ───────────────────
        $totalSiswa = $siswa->count();
        $totalMapel = $mapelList->count();

        // siswa belum dinilai = semua mapel dinilai = false
        $belumDinilaiCount = $rekapSiswa->filter(function ($row) use ($mapelList) {
            foreach ($mapelList as $m) {
                if ($row['nilai'][$m['Nama_Mapel']]['dinilai']) {
                    return false;
                }
            }
            return true;
        })->count();

        // siswa bermasalah (< KKM)
        $atRisk = $rekapSiswa->filter(function ($row) {
            foreach ($row['nilai'] as $data) {
                if ($data['nilaiAkhir'] < 77) return true;
            }
            return false;
        });

        // siswa yang lulus semua mapel
        $lulusCount = $rekapSiswa->filter(function ($row) {
            foreach ($row['nilai'] as $data) {
                if ($data['nilaiAkhir'] < 77) return false;
            }
            return true;
        })->count();

        $persentaseLulus = $totalSiswa
            ? round(($lususCount = $lulusCount) / $totalSiswa * 100, 2)
            : 0;

        return view('walikelas.dashboard', compact(
            'kelas',
            'siswa',
            'mapelList',
            'rekapSiswa',
            'classAverages',
            'totalSiswa',
            'totalMapel',
            'belumDinilaiCount',
            'atRisk',
            'persentaseLulus'
        ))->with('KKM', $this->KKM);
    }
}
