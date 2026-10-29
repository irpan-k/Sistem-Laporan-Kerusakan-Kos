<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    /**
     * Tandai notifikasi dibaca dan arahkan ke laporan terkait (SPEC.md Bagian 8.5).
     */
    public function baca(Notifikasi $notifikasi)
    {
        if ($notifikasi->user_id !== auth()->id()) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $notifikasi->update(['status_baca' => true]);

        if ($notifikasi->laporan_id) {
            $role = auth()->user()->role;
            if ($role === 'penghuni') {
                return redirect()->route('penghuni.laporan.show', $notifikasi->laporan_id);
            } elseif ($role === 'teknisi') {
                return redirect()->route('teknisi.tugas.show', $notifikasi->laporan_id);
            } elseif ($role === 'admin') {
                return redirect()->route('admin.laporan.show', $notifikasi->laporan_id);
            }
        }

        return back();
    }
}
