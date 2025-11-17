<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <-- Pastikan ini ada
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles  // <-- Kita akan menerima parameter peran (e.g., 'kasir', 'manajer')
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Cek apakah user sudah login DAN punya jabatan
        if (!Auth::check() || !Auth::user()->jabatan) {
            // Jika tidak, lempar ke halaman login
            return redirect('login');
        }

        // 2. Ambil jabatan user
        $userJabatan = Auth::user()->jabatan;

        // 3. Cek apakah jabatan user ada di dalam daftar $roles yang diizinkan
        if (in_array($userJabatan, $roles)) {
            // Jabatannya cocok, izinkan user melanjutkan
            return $next($request);
        }

        // 4. Jika tidak cocok, kembalikan ke dashboard (atau halaman error)
        // Ini akan mencegah 'pelanggan' mengakses halaman 'kasir'
        return redirect('/dashboard')->with('error', 'Anda tidak memiliki hak akses.');
    }
}