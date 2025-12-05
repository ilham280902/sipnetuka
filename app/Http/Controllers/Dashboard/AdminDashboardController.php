<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\NilaiHarian;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalSiswa = Siswa::count();
        $totalGuru = Guru::count();
        $totalKelas = Kelas::count();
        $totalMapel = Mapel::count();

        /// Ambil 5 nilai terbaru dari kedua tabel
        $nilaiUjian = Nilai::with(['siswa.kelas', 'jadwal.mapel', 'jadwal.guru'])
            ->selectRaw("Id_Nilai as id, Id_Siswa, Id_Jadwal, 'UTS/UAS' as jenis, created_at")
            ->latest()
            ->take(5)
            ->get();

        $nilaiHarian = NilaiHarian::with(['siswa.kelas', 'jadwal.mapel', 'jadwal.guru'])
            ->selectRaw("Id_NH as id, Id_Siswa, Id_Jadwal, 'Harian' as jenis, created_at")
            ->latest()
            ->take(5)
            ->get();


        // Gabungkan, urutkan, dan ambil 5 teratas
        $latestNilai = $nilaiUjian
            ->merge($nilaiHarian)
            ->sortByDesc('created_at')
            ->take(5);

        // Chart jumlah siswa per kelas
        $kelas = Kelas::withCount('siswa')
            ->orderByRaw("CAST(SUBSTRING(Nama_Kelas, 1, 1) AS UNSIGNED)")
            ->orderByRaw("SUBSTRING(Nama_Kelas, 2, 1)")
            ->get();

        $namaKelas = $kelas->pluck('Nama_Kelas');
        $jumlahSiswa = $kelas->pluck('siswa_count');

        return view('admin.dashboard', compact(
            'totalSiswa',
            'totalGuru',
            'totalKelas',
            'totalMapel',
            'latestNilai',
            'namaKelas',
            'jumlahSiswa'
        ));
    }
}
