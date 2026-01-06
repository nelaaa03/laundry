<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleManager
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, $role): Response
    {
        // 1. Pastikan user sudah login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $userRole = Auth::user()->role;

        // 2. Jika role user sesuai dengan yang diminta rute, izinkan lewat
        if ($userRole === $role) {
            return $next($request);
        }

        // 3. JIKA TIDAK SESUAI (User nyasar ke rute Admin atau sebaliknya):
        
        // Jika dia Admin tapi mencoba akses rute User, paksa balik ke Dashboard Admin
        if ($userRole === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // Jika dia User tapi mencoba akses rute Admin, paksa balik ke Dashboard User
        if ($userRole === 'user') {
            return redirect()->route('dashboard'); // Sesuaikan dengan nama rute di web.php
        }

        // Jika role tidak dikenal
        Auth::logout();
        return redirect()->route('login')->with('error', 'Akses ditolak.');
    }
}