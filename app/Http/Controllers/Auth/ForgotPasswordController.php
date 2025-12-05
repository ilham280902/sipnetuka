<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ForgotPasswordController extends Controller
{
    // Form input NIP & Nama
    public function requestForm()
    {
        return view('auth.forgot-password');
    }

    // Cek apakah user valid
    public function checkUser(Request $request)
    {
        $request->validate([
            'NIP' => 'required',
            'nama' => 'required',
        ]);

        $user = User::with('guru')->where('NIP', $request->NIP)->first();

        if (!$user || !$user->guru || strtolower($user->guru->Nama) != strtolower($request->nama)) {
            return back()->withErrors(['NIP' => 'Data tidak cocok dengan sistem'])->withInput();
        }

        return redirect()->route('password.resetForm', $user->Id_User)
            ->with('success', 'Silahkan buat password baru');
    }

    // Tampilkan form reset password
    public function resetForm(User $user)
    {
        return view('auth.reset-password', compact('user'));
    }

    // Simpan password baru
    public function resetPassword(Request $request, User $user)
    {
        $request->validate([
            'password' => 'required|min:6|confirmed',
        ]);

        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('login')->with('success', 'Password berhasil direset, silahkan login.');
    }
}
