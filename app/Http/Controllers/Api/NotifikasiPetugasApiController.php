<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\NotifikasiPetugas;

class NotifikasiPetugasApiController extends Controller
{
    private function getPetugas()
    {
        $user = auth()->user();

        if (!$user || $user->role !== 'petugas') {
            abort(403, 'Akses ditolak.');
        }

        $petugas = $user->petugas;

        if (!$petugas) {
            abort(404, 'Data petugas tidak ditemukan.');
        }

        return $petugas;
    }

    // Mengambil daftar notifikasi petugas
    public function index()
    {
        $petugas = $this->getPetugas();

        $notifikasi = NotifikasiPetugas::where(
            'id_pengguna_petugas',
            $petugas->id_pengguna_petugas
        )
        ->orderByDesc('created_at')
        ->get();

        return response()->json([
            'data' => $notifikasi,
        ]);
    }

    // Menandai satu notifikasi sebagai dibaca
    public function tandaiDibaca($idNotifikasi)
    {
        $petugas = $this->getPetugas();

        $notifikasi = NotifikasiPetugas::where(
            'id_pengguna_petugas',
            $petugas->id_pengguna_petugas
        )
        ->where('id', $idNotifikasi)
        ->firstOrFail();

        $notifikasi->update([
            'dibaca' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Notifikasi berhasil dibaca.',
        ]);
    }

    // Menandai semua notifikasi sebagai dibaca
    public function tandaiSemuaDibaca()
    {
        $petugas = $this->getPetugas();

        NotifikasiPetugas::where(
            'id_pengguna_petugas',
            $petugas->id_pengguna_petugas
        )
        ->where('dibaca', false)
        ->update([
            'dibaca' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Semua notifikasi berhasil dibaca.',
        ]);
    }
}
