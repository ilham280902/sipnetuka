<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, ...$guards)
    {
        // Jika user sudah login & mencoba akses halaman login
        if (Auth::check() && $request->route()->getName() === 'login') {

            $role = strtolower(str_replace(' ', '', Auth::user()->role));

            return match ($role) {
                'admin'         => redirect()->route('admin.dashboard'),
                'guru'          => redirect()->route('guru.dashboard'),
                'walikelas'     => redirect()->route('walikelas.dashboard'),
                'kepalasekolah' => redirect()->route('kepsek.dashboard'),
                default         => redirect()->route('login')
            };
        }

        return $next($request);
    }
}
