<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\Laporan;
use App\Support\StatusLaporan;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    /**
     * Simpan feedback dari penghuni (SPEC.md Bagian 6.7, 8.2, 11).
     */
    public function simpan(Request $request, Laporan $laporan)
    {
        $penghuni = auth()->user()->penghuni;

        // Kepemilikan laporan: hanya untuk pelapor asli
        if (! $penghuni || $laporan->penghuni_id !== $penghuni->id) {
            abort(403, 'Anda tidak berhak memberikan feedback untuk laporan ini.');
        }

        // Syarat Bagian 6.7: Hanya untuk laporan berstatus Selesai
        if ($laporan->status !== StatusLaporan::SELESAI) {
            return back()->with('gagal', 'Feedback hanya untuk laporan yang sudah selesai.');
        }

        // Syarat Bagian 6.7: Belum pernah diberi feedback
        if ($laporan->feedback) {
            return back()->with('gagal', 'Feedback untuk laporan ini sudah pernah dikirimkan.');
        }

        // Validasi Bagian 11
        $validated = $request->validate([
            'rating'   => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string|max:500',
        ], [
            'rating.required' => 'Penilaian rating bintang wajib dipilih.',
            'rating.integer'  => 'Rating harus berupa angka.',
            'rating.min'      => 'Rating minimal 1 bintang.',
            'rating.max'      => 'Rating maksimal 5 bintang.',
            'komentar.max'    => 'Komentar maksimal 500 karakter.',
        ]);

        Feedback::create([
            'laporan_id' => $laporan->id,
            'rating'     => $validated['rating'],
            'komentar'   => $validated['komentar'] ?? null,
        ]);

        return back()->with('sukses', 'Feedback berhasil disimpan.');
    }
}
