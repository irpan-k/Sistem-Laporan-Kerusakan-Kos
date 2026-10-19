<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Mengarahkan /dashboard ke dashboard sesuai peran pengguna (SPEC.md Bagian 8.1)
     */
    public function index()
    {
        $role = Auth::user()->role;

        return match ($role) {
            'admin'    => redirect('/admin/dashboard'),
            'penghuni' => redirect('/penghuni/dashboard'),
            'teknisi'  => redirect('/teknisi/dashboard'),
            default    => redirect('/login'),
        };
    }

    /**
     * Dashboard Penghuni (SPEC.md Bagian 8.2 & 10.4 Halaman 4)
     */
    public function penghuni()
    {
        return view('penghuni.dashboard');
    }

    /**
     * Dashboard Admin (SPEC.md Bagian 8.3 & 10.4 Halaman 11)
     */
    public function admin()
    {
        return view('admin.dashboard');
    }

    /**
     * Dashboard Teknisi (SPEC.md Bagian 8.4 & 10.4 Halaman 19)
     */
    public function teknisi()
    {
        return view('teknisi.dashboard');
    }
}
