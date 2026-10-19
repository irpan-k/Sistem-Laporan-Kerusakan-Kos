<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekRole
{
    /**
     * Memeriksa peran (role) pengguna yang sedang login.
     * Sesuai SPEC.md Bagian 8.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Jika belum login, arahkan ke login
        if (! $request->user()) {
            return redirect()->route('login');
        }

        // Jika peran pengguna tidak cocok dengan peran yang diizinkan, kembalikan 403
        if (! in_array($request->user()->role, $roles, true)) {
            abort(403, 'Anda tidak berhak mengakses halaman ini.');
        }

        return $next($request);
    }
}
