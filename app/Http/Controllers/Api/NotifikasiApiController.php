<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotifikasiApiController extends Controller
{
    // Mengambil notifikasi milik nasabah.
    public function index($id)
    {
        $notifikasi = DB::table('notifikasi_nasabah')
            ->where('id_pengguna_nasabah', $id)
            ->orderByDesc('created_at')
            ->orderByDesc('id_notifikasi')
            ->get();

        return response()->json([
            'data' => $notifikasi,
            'belum_dibaca' => $notifikasi
                ->where('dibaca', 0)
                ->count(),
        ]);
    }

    // Menandai satu notifikasi sebagai sudah dibaca.
    public function tandaiDibaca($id, $idNotifikasi)
    {
        $jumlah = DB::table('notifikasi_nasabah')
            ->where('id_pengguna_nasabah', $id)
            ->where('id_notifikasi', $idNotifikasi)
            ->update([
                'dibaca' => true,
                'updated_at' => now(),
            ]);

        if (!$jumlah) {
            return response()->json([
                'message' => 'Notifikasi tidak ditemukan atau sudah dibaca.',
            ], 404);
        }

        return response()->json([
            'message' => 'Notifikasi ditandai sudah dibaca.',
        ]);
    }

    // Menandai seluruh notifikasi sebagai sudah dibaca.
    public function tandaiSemuaDibaca($id)
    {
        DB::table('notifikasi_nasabah')
            ->where('id_pengguna_nasabah', $id)
            ->where('dibaca', false)
            ->update([
                'dibaca' => true,
                'updated_at' => now(),
            ]);

        return response()->json([
            'message' => 'Semua notifikasi sudah dibaca.',
        ]);
    }
}
