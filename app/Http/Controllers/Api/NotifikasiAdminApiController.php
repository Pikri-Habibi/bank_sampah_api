<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotifikasiAdminApiController extends Controller
{
    // Mengambil seluruh notifikasi admin.
    public function index()
    {
        $notifikasi = DB::table('notifikasi_admin')
            ->orderBy('created_at', 'desc')
            ->orderBy('id_notifikasi', 'desc')
            ->get();

        return response()->json([
            'data' => $notifikasi,
            'belum_dibaca' => $notifikasi
                ->where('dibaca', 0)
                ->count(),
        ]);
    }

    // Menandai satu notifikasi sudah dibaca.
    public function tandaiDibaca($idNotifikasi)
    {
        $notifikasi = DB::table('notifikasi_admin')
            ->where('id_notifikasi', $idNotifikasi)
            ->first();

        if (!$notifikasi) {
            return response()->json([
                'message' => 'Notifikasi tidak ditemukan.',
            ], 404);
        }

        DB::table('notifikasi_admin')
            ->where('id_notifikasi', $idNotifikasi)
            ->update([
                'dibaca' => true,
                'updated_at' => now(),
            ]);

        return response()->json([
            'message' => 'Notifikasi ditandai sudah dibaca.',
        ]);
    }

    // Menandai seluruh notifikasi sudah dibaca.
    public function tandaiSemuaDibaca()
    {
        DB::table('notifikasi_admin')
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
