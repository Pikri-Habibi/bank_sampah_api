<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\NotifikasiPetugas;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    public function baca(Request $request)
    {
        $user = auth()->user();

        if (!$user || $user->role !== 'petugas') {
            abort(403, 'Akses ditolak.');
        }

        $petugas = $user->petugas;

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
        ]);
    }
}
