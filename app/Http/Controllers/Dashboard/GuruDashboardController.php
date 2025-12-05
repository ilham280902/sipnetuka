<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Jadwal;
use App\Models\Nilai;

class GuruDashboardController extends Controller
{
    public function index()
    {
        $guru = Auth::user()->guru;

        if (!$guru) {
            return view('guru.dashboard')->with('error', 'Data guru tidak ditemukan.');
        }

        /*
        |--------------------------------------------------------------------------
        | Ambil semua jadwal guru (mapel + kelas + TA)
        |--------------------------------------------------------------------------
        */
        $jadwal = Jadwal::with(['kelas.siswa', 'mapel', 'tahunAjaran'])
            ->where('Id_Guru', $guru->Id_Guru)
            ->orderBy('Id_TA', 'desc')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Tahun Ajaran Aktif = TA terbaru dari jadwal yang dimiliki guru
        |--------------------------------------------------------------------------
        */
        $tahunAjaranAktif = $jadwal->first()?->tahunAjaran;


        /*
        |--------------------------------------------------------------------------
        | Hitung total siswa & total siswa dinilai per jadwal
        |--------------------------------------------------------------------------
        */
        $jadwal->map(function ($item) {

            // Total siswa di kelas
            $item->total_siswa = $item->kelas->siswa->count();

            // Total siswa yang sudah memiliki nilai akhir
            $item->total_dinilai = Nilai::where('Id_Jadwal', $item->Id_Jadwal)->count();

            return $item;
        });

        /*
        |--------------------------------------------------------------------------
        | Statistik Ringkas untuk Card di Dashboard
        |--------------------------------------------------------------------------
        */

        // Total Kelas yang diajar guru (distinct)
        $totalKelas = $jadwal->unique('Id_Kelas')->count();

        // Total CP Mapel / Mapel yang diajar guru (distinct)
        $totalMapel = $jadwal->unique('Id_Mapel')->count();

        // Total seluruh siswa dari semua kelas yang diajar (tanpa duplikat)
        $totalSiswa = $jadwal
            ->pluck('kelas.siswa')   // kumpulan siswa per kelas
            ->flatten()              // gabungkan jadi satu list
            ->unique('Id_Siswa')     // hilangkan duplikasi
            ->count();


        return view('guru.dashboard', compact(
            'guru',
            'jadwal',
            'tahunAjaranAktif',
            'totalSiswa',
            'totalKelas',
            'totalMapel'
        ));
    }
}
