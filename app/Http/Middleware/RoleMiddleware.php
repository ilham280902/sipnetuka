<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (! auth()->check()) {
            return redirect()->route('login')->with('error', 'Harap login dulu.');
        }

        // Normalisasi role user: lowercase + hapus spasi
        $userRole = strtolower(str_replace(' ', '', auth()->user()->role));

        // Normalisasi semua role yg dikirim dari route
        $roles = array_map(function ($role) {
            return strtolower(str_replace(' ', '', $role));
        }, $roles);

        // Cocokkan
        if (! in_array($userRole, $roles)) {
            abort(403, 'Akses ditolak.');
        }

        return $next($request);
    }
}
