<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\Nilai;
use App\Models\NilaiHarian;
use App\Models\Mapel;
use App\Models\Kelas;

class KepsekDashboardController extends Controller
{
    private int $KKM = 77;

    public function index()
    {
        // Role check
        if (Auth::user()->role !== 'KepalaSekolah') {
            return redirect()->route('dashboard')->with('error', 'Anda tidak memiliki akses.');
        }

        // Data dasar
        $totalSiswa = Siswa::count();
        $totalGuru = Guru::count();
        $totalKelas = Kelas::count();
        $totalMapel = Mapel::count();

        // Ambil semua jadwal lengkap mapel dan kelas
        $jadwal = Jadwal::with(['mapel', 'kelas'])->get();

        $mapelList = $jadwal
            ->unique('Id_Mapel')
            ->map(fn($j) => [
                'Id_Mapel' => $j->Id_Mapel,
                'Nama_Mapel' => $j->mapel->Nama_Mapel ?? '-'
            ])
            ->values();

        $kelasList = $jadwal
            ->unique('Id_Kelas')
            ->map(fn($j) => [
                'Id_Kelas' => $j->Id_Kelas,
                'Nama_Kelas' => $j->kelas->Nama_Kelas ?? '-'
            ])
            ->values();


        // ─────────────────── HITUNG RATA MAPEL SELURUH SEKOLAH ───────────────────
        $nilaiMapel = [];
        $labelMapel = [];

        foreach ($mapelList as $m) {
            $jadwalIds = Jadwal::where('Id_Mapel', $m['Id_Mapel'])->pluck('Id_Jadwal');

            $nilaiAkhir = Nilai::whereIn('Id_Jadwal', $jadwalIds)->get()
                ->map(function ($n) {
                    $rataHarian = NilaiHarian::where('Id_Siswa', $n->Id_Siswa)
                        ->where('Id_Jadwal', $n->Id_Jadwal)
                        ->avg('Nilai') ?? 0;

                    return ($rataHarian * 0.50)
                        + ($n->Nilai_UTS * 0.25)
                        + ($n->Nilai_UAS * 0.25);
                });

            $avgMapel = count($nilaiAkhir) ? round($nilaiAkhir->avg(), 2) : 0;

            $labelMapel[] = $m['Nama_Mapel'];
            $nilaiMapel[] = $avgMapel;
        }


        // ─────────────────── HITUNG RATA PER KELAS ───────────────────
        $nilaiKelas = [];
        $labelKelas = [];

        foreach ($kelasList as $k) {
            $siswaIds = Siswa::where('Id_Kelas', $k['Id_Kelas'])->pluck('Id_Siswa');

            $nilaiAkhir = Nilai::whereIn('Id_Siswa', $siswaIds)->get()
                ->map(function ($n) {
                    $rataHarian = NilaiHarian::where('Id_Siswa', $n->Id_Siswa)
                        ->where('Id_Jadwal', $n->Id_Jadwal)
                        ->avg('Nilai') ?? 0;

                    return ($rataHarian * 0.50)
                        + ($n->Nilai_UTS * 0.25)
                        + ($n->Nilai_UAS * 0.25);
                });

            $avgKelas = count($nilaiAkhir) ? round($nilaiAkhir->avg(), 2) : 0;

            $labelKelas[] = $k['Nama_Kelas'];
            $nilaiKelas[] = $avgKelas;
        }


        // ─────────────────── STATISTIK MONITORING AKADEMIK ───────────────────
        $jumlahDiBawahKKM = Nilai::get()->filter(function ($n) {
            $rataHarian = NilaiHarian::where('Id_Siswa', $n->Id_Siswa)
                ->where('Id_Jadwal', $n->Id_Jadwal)
                ->avg('Nilai') ?? 0;

            $nilaiAkhir = ($rataHarian * 0.50)
                + ($n->Nilai_UTS * 0.25)
                + ($n->Nilai_UAS * 0.25);

            return $nilaiAkhir < $this->KKM;
        })->count();


        $guruBelumInput = Jadwal::get()->filter(function ($j) {
            return !Nilai::where('Id_Jadwal', $j->Id_Jadwal)->exists()
                && !NilaiHarian::where('Id_Jadwal', $j->Id_Jadwal)->exists();
        })->count();


        $mapelRendah = collect($nilaiMapel)->filter(fn($v) => $v < $this->KKM)->count();


        return view('kepsek.dashboard', compact(
            'totalSiswa',
            'totalGuru',
            'totalKelas',
            'totalMapel',
            'labelMapel',
            'nilaiMapel',
            'labelKelas',
            'nilaiKelas',
            'jumlahDiBawahKKM',
            'guruBelumInput',
            'mapelRendah'
        ));
    }
}
