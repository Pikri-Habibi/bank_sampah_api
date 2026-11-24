<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Nasabah;
use App\Models\Penarikan;
use App\Models\Setoran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

        // ==========================================
        // RINGKASAN DASHBOARD
        // ==========================================

        $totalNasabah = Nasabah::count();
        $totalSaldoNasabah = (float) Nasabah::sum('saldo');
        $saldoKas = (float) (\Illuminate\Support\Facades\DB::table('saldo_kas')->where('id', 1)->value('saldo_terkini') ?? 0);

        $setoranHariIni = Setoran::whereDate(
            'tgl_setoran',
            today()
        )->count();

        $penarikanHariIni = Penarikan::whereDate(
            'created_at',
            today()
        )->count();

        $pendingPenarikan = Penarikan::where(
            'status',
            'pending'
        )->count();

        $beratSampahHariIni = DB::table('setoran as s')
            ->join(
                'detail_setoran as ds',
                'ds.id_setoran',
                '=',
                's.id_setoran'
            )
            ->whereDate('s.tgl_setoran', today())
            ->sum('ds.total_berat');

        $nilaiSetoranHariIni = DB::table('setoran as s')
            ->join(
                'detail_setoran as ds',
                'ds.id_setoran',
                '=',
                's.id_setoran'
            )
            ->whereDate('s.tgl_setoran', today())
            ->sum(DB::raw(
                'ds.total_berat * 1000 * ds.harga_per_gram'
            ));

        // ==========================================
        // GRAFIK SETORAN 7 HARI TERAKHIR
        // ==========================================

        $dataSetoran7Hari = DB::table('setoran as s')
            ->join(
                'detail_setoran as ds',
                'ds.id_setoran',
                '=',
                's.id_setoran'
            )
            ->selectRaw("
                DATE(s.tgl_setoran) as tanggal,
                SUM(ds.total_berat) as total_berat
            ")
            ->whereBetween('s.tgl_setoran', [
                now()->subDays(6)->startOfDay(),
                now()->endOfDay(),
            ])
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get()
            ->keyBy('tanggal');

        $setoran7Hari = collect();

        for ($i = 6; $i >= 0; $i--) {
            $tanggal = now()->subDays($i)->toDateString();

            $setoran7Hari->push([
                'tanggal' => $tanggal,
                'total_berat' => (float) (
                    $dataSetoran7Hari[$tanggal]->total_berat ?? 0
                ),
            ]);
        }

        // ==========================================
        // KOMPOSISI JENIS SAMPAH
        // ==========================================

        $bulanKomposisi = $request->input(
            'bulan',
            now()->format('Y-m')
        );

        $komposisiSampah = DB::table('detail_setoran as ds')
            ->join('setoran as s', 's.id_setoran', '=', 'ds.id_setoran')
            ->join(
                'jenis_sampah as js',
                'js.id_jenis_sampah',
                '=',
                'ds.id_jenis_sampah'
            )
            ->selectRaw("
                js.nama_sampah,
                SUM(ds.total_berat) as total_berat
            ")
            ->whereRaw(
                "DATE_FORMAT(s.tgl_setoran, '%Y-%m') = ?",
                [$bulanKomposisi]
            )
            ->groupBy(
                'js.id_jenis_sampah',
                'js.nama_sampah'
            )
            ->orderByDesc('total_berat')
            ->get()
            ->map(function ($item) {
                return [
                    'nama_sampah' => $item->nama_sampah,
                    'total_berat' => (float) $item->total_berat,
                ];
            });

        // ==========================================
        // RESPONSE API
        // ==========================================

        return response()->json([
            'success' => true,
            'data' => [
                'total_nasabah' => $totalNasabah,
                'total_saldo_nasabah' => $totalSaldoNasabah,
                'kas_bank_sampah' => $saldoKas,

                'total_setoran' => Setoran::count(),
                'total_penarikan' => Penarikan::count(),
                'setoran_hari_ini' => $setoranHariIni,
                'penarikan_hari_ini' => $penarikanHariIni,

                'nilai_setoran_hari_ini' => (float) $nilaiSetoranHariIni,
                'berat_sampah_hari_ini' => (float) $beratSampahHariIni,

                'total_pending' => $pendingPenarikan,

                'setoran_7_hari' => $setoran7Hari,
                'komposisi_sampah' => $komposisiSampah,

                'bulan_komposisi' => $bulanKomposisi,

                'id_pengguna_petugas' => $petugas->id_pengguna_petugas,
            ],
        ]);
    }
}
