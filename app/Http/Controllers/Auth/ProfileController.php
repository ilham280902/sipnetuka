<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Jadwal;
use App\Models\Mapel;
use App\Models\Kelas;
use App\Models\Guru;

class ProfileController extends Controller
{
    // Halaman profil
    public function index()
    {
        $user = Auth::user();
        $guru = $user->guru;

        $data = [
            'nip' => $user->NIP,
            'role' => $user->role,
            'nama' => $guru->Nama ?? '-',
            'mapel' => null,
            'kelas' => null,
        ];

        if ($guru) {
            // Ambil semua mapel dari tabel jadwal
            $mapelList = Jadwal::where('Id_Guru', $guru->Id_Guru)
                ->with('mapel')
                ->get()
                ->pluck('mapel.Nama_Mapel')
                ->unique()
                ->toArray();

            if (count($mapelList) > 0) {
                $data['mapel'] = implode(' & ', $mapelList);
            }

            // Cek apakah dia wali kelas
            $waliKelas = Kelas::where('Id_Guru', $guru->Id_Guru)->first();
            if ($waliKelas) {
                $data['kelas'] = $waliKelas->Nama_Kelas;
            }
        }

        return view('profile.index', compact('data'));
    }

    // Form ubah password
    public function editPassword()
    {
        return view('profile.password');
    }

    // Update password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:6|confirmed'
        ]);

        $user = Auth::user();
        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('success', 'Password berhasil diperbarui.');
    }
}
