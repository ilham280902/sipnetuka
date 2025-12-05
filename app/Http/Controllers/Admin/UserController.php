<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $search = request('search');
        $role = request('role');

        $users = User::with('guru')
            ->when($search, function ($query) use ($search) {
                $query->where('NIP', 'like', "%$search%")
                    ->orWhereHas('guru', function ($q) use ($search) {
                        $q->where('Nama', 'like', "%$search%");
                    });
            })
            ->when($role, fn($query) => $query->where('role', $role))
            ->paginate(10);

        return view('admin.user.index', compact('users'));
    }

    public function create()
    {
        $guru = \DB::table('guru')
            ->leftJoin('kelas', 'kelas.Id_Guru', '=', 'guru.Id_Guru') // PERBAIKAN DI SINI
            ->select('guru.*', 'kelas.Nama_Kelas')
            ->get();

        return view('admin.user.create', compact('guru'));
    }



    public function store(Request $request)
    {
        $request->validate([
            'NIP' => 'required|exists:guru,NIP|unique:users,NIP',
            'password' => 'required|min:5',
            'role' => 'required',
        ], [
            'NIP.required' => 'NIP wajib diisi!',
            'NIP.exists' => 'Guru dengan NIP tersebut tidak ditemukan!',
            'NIP.unique' => 'NIP sudah digunakan!',
            'password.required' => 'Password wajib diisi!',
            'password.min' => 'Password minimal 5 karakter!',
            'role.required' => 'Role wajib dipilih!',
        ]);

        // 🔹 Cari guru berdasarkan NIP
        $guru = Guru::where('NIP', $request->NIP)->first();

        if (!$guru) {
            return redirect()->back()->withErrors(['NIP' => 'Guru dengan NIP tersebut tidak ditemukan.']);
        }

        // 🔹 Buat user baru dengan Id_Guru dari guru yang ditemukan
        User::create([
            'Id_Guru' => $guru->Id_Guru,
            'NIP' => $request->NIP,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan!');
    }


    public function edit($id)
    {
        $user = User::findOrFail($id);
        $guru = Guru::all();
        return view('admin.user.edit', compact('user', 'guru'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'role' => 'required',
        ]);

        $user = User::findOrFail($id);
        $user->update([
            'role' => $request->role,
        ]);

        return redirect()->route('user.index')->with('success', 'User berhasil diupdate!');
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->route('user.index')->with('success', 'User berhasil dihapus!');
    }
}
