<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, $role): Response
    {
        // Cek apakah session 'role' ada isinya DAN sesuai dengan role yang diminta (admin)
        if (session('role') !== $role) {
            // Jika tidak cocok, lempar kembali ke halaman login
            return redirect()->route('login')->with('error', 'Akses ditolak! Anda harus login sebagai ' . $role);
        }

        return $next($request);
    }
}