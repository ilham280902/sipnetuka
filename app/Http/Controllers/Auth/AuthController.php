<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function loginPage()
    {
        // Kalau user sudah login, langsung redirect ke dashboard sesuai role
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user()->role);
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'NIP' => 'required',
            'password' => 'required',
        ]);

        // Coba login
        if (Auth::attempt($request->only('NIP', 'password'))) {
            $request->session()->regenerate(); // Amankan session baru
            return $this->redirectByRole(Auth::user()->role);
        }

        // Jika gagal login
        return back()->withErrors([
            'NIP' => 'NIP atau Password salah.',
        ])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Fungsi helper untuk redirect sesuai role
     */
    private function redirectByRole($role)
    {
        $role = strtolower(str_replace(' ', '', $role)); // normalisasi teks

        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'guru' => redirect()->route('guru.dashboard'),
            'walikelas' => redirect()->route('walikelas.dashboard'),
            'kepalasekolah' => redirect()->route('kepsek.dashboard'),
            default => redirect()->route('login')->with('error', 'Role tidak dikenali'),
        };
    }
}
