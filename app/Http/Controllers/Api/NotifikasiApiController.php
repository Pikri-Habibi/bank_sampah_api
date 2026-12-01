<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotifikasiApiController extends Controller
{
    /**
     * Memastikan nasabah hanya mengakses notifikasi miliknya.
     */
    private function cekAkses(Request $request, $id)
    {
        $user = $request->user();

        if (!$user || strtolower($user->role) !== 'nasabah') {
            return false;
        }

        $nasabah = $user->nasabah;

        return $nasabah &&
            (string) $nasabah->id_pengguna_nasabah === (string) $id;
    }

    /**
     * Mengambil notifikasi nasabah.
     */
    public function index(Request $request, $id)
    {
        if (!$this->cekAkses($request, $id)) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses ke notifikasi ini.',
            ], 403);
        }

        $notifikasi = DB::table('notifikasi_nasabah')
            ->where('id_pengguna_nasabah', $id)
            ->orderByDesc('created_at')
            ->orderByDesc('id_notifikasi')
            ->get();

        return response()->json([
            'data' => $notifikasi,
            'belum_dibaca' => $notifikasi->where('dibaca', 0)->count(),
        ]);
    }

    /**
     * Menandai satu notifikasi sebagai sudah dibaca.
     */
    public function tandaiDibaca(Request $request, $id, $idNotifikasi)
    {
        if (!$this->cekAkses($request, $id)) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses ke notifikasi ini.',
            ], 403);
        }

        $jumlah = DB::table('notifikasi_nasabah')
            ->where('id_pengguna_nasabah', $id)
            ->where('id_notifikasi', $idNotifikasi)
            ->where('dibaca', false)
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

    /**
     * Menandai seluruh notifikasi sebagai sudah dibaca.
     */
    public function tandaiSemuaDibaca(Request $request, $id)
    {
        if (!$this->cekAkses($request, $id)) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses ke notifikasi ini.',
            ], 403);
        }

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
