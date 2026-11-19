<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Nasabah;
use App\Models\Penarikan;
use App\Models\Setoran;
use Illuminate\Http\Request;

class PetugasApiController extends Controller
{
    // ============================================================
    // DASHBOARD PETUGAS
    // ============================================================

    public function dashboard(Request $request)
    {
        $petugas = $request->user()->petugas;

        if (! $petugas) {
            return response()->json([
                'message' => 'Profil petugas tidak ditemukan.',
            ], 403);
        }

        $totalNasabah = Nasabah::count();
        $totalSaldoNasabah = (float) Nasabah::sum('saldo');
        $saldoKas = (float) (\Illuminate\Support\Facades\DB::table('saldo_kas')->where('id', 1)->value('saldo_terkini') ?? 0);

        $totalSetoran = Setoran::count();

        $totalPenarikan = Penarikan::count();

        $setoranHariIni = Setoran::whereDate(
            'created_at',
            now()->toDateString()
        )->count();

        $penarikanHariIni = Penarikan::whereDate(
            'created_at',
            now()->toDateString()
        )->count();

        return response()->json([
            'success' => true,
            'data' => [
                'total_nasabah' => $totalNasabah,
                'total_saldo_nasabah' => $totalSaldoNasabah,
                'kas_bank_sampah' => $saldoKas,
                'total_setoran' => $totalSetoran,
                'total_penarikan' => $totalPenarikan,
                'setoran_hari_ini' => $setoranHariIni,
                'penarikan_hari_ini' => $penarikanHariIni,
                'id_pengguna_petugas' => $petugas->id_pengguna_petugas,
            ],
        ]);
    }
}
