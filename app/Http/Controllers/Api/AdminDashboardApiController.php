<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class AdminDashboardApiController extends Controller
{
    // ============================================================
    // DASHBOARD ADMIN
    // ============================================================

    public function dashboard()
    {
        // ============================================================
        // NASABAH AKTIF
        // ============================================================

        $nasabahAktif = DB::table('users')
            ->where('role', 'nasabah')
            ->where('status', 'active')
            ->count();

        // ============================================================
        // NILAI SETORAN
        // ============================================================

        $nilaiSetoran = DB::table('detail_setoran')
            ->selectRaw(
                'COALESCE(SUM(total_berat * harga_per_kg), 0) as total'
            )
            ->value('total');

        // ============================================================
        // SALDO NASABAH
        // ============================================================

        $saldoNasabah = DB::table('nasabah')
            ->sum('saldo');

        // ============================================================
        // MENUNGGU VALIDASI
        // ============================================================

        $menungguValidasi = DB::table('setoran')
            ->whereIn(
                DB::raw('LOWER(status)'),
                ['pending', 'menunggu', 'menunggu validasi']
            )
            ->count();

        // ============================================================
        // PENARIKAN PENDING
        // ============================================================

        $penarikanPending = DB::table('penarikan')
            ->whereIn(
                DB::raw('LOWER(status)'),
                ['pending', 'menunggu', 'menunggu verifikasi']
            )
            ->count();

        // ============================================================
        // TRANSAKSI DISETUJUI
        // ============================================================

        $setoranDisetujui = DB::table('setoran')
            ->whereIn(
                DB::raw('LOWER(status)'),
                ['approved', 'disetujui', 'selesai', 'completed']
            )
            ->count();

        // ============================================================
        // GRAFIK SETORAN TAHUN BERJALAN
        // ============================================================

        $tahun = now()->year;

        $grafikData = DB::table('setoran')
            ->join(
                'detail_setoran',
                'setoran.id_setoran',
                '=',
                'detail_setoran.id_setoran'
            )
            ->whereYear('setoran.tgl_setoran', $tahun)
            ->selectRaw(
                'MONTH(setoran.tgl_setoran) as bulan,
                 COALESCE(
                    SUM(
                        detail_setoran.total_berat *
                        detail_setoran.harga_per_kg
                    ),
                    0
                 ) as nilai'
            )
            ->groupBy(
                DB::raw('MONTH(setoran.tgl_setoran)')
            )
            ->orderBy(
                DB::raw('MONTH(setoran.tgl_setoran)')
            )
            ->get()
            ->keyBy('bulan');

        $grafikSetoran = [];

        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $item = $grafikData->get($bulan);

            $grafikSetoran[] = [
                'bulan' => $bulan,
                'nilai' => $item ? (float) $item->nilai : 0,
            ];
        }

        // ============================================================
        // TRANSAKSI TERBARU
        // ============================================================

        $transaksiTerbaru = DB::table('setoran')
            ->join(
                'nasabah',
                'setoran.id_pengguna_nasabah',
                '=',
                'nasabah.id_pengguna_nasabah'
            )
            ->leftJoin(
                'detail_setoran',
                'setoran.id_setoran',
                '=',
                'detail_setoran.id_setoran'
            )
            ->select(
                'setoran.id_setoran',
                'setoran.tgl_setoran',
                'setoran.status',
                'nasabah.nama_lengkap'
            )
            ->selectRaw(
                'COALESCE(
                    SUM(
                        detail_setoran.total_berat *
                        detail_setoran.harga_per_kg
                    ),
                    0
                ) as nominal'
            )
            ->groupBy(
                'setoran.id_setoran',
                'setoran.tgl_setoran',
                'setoran.status',
                'nasabah.nama_lengkap'
            )
            ->orderByDesc('setoran.tgl_setoran')
            ->orderByDesc('setoran.id_setoran')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                $tanggal = date(
                    'd M Y',
                    strtotime($item->tgl_setoran)
                );

                $kode = 'TRX-' .
                    date(
                        'Ymd',
                        strtotime($item->tgl_setoran)
                    ) .
                    '-' .
                    str_pad(
                        $item->id_setoran,
                        3,
                        '0',
                        STR_PAD_LEFT
                    );

                $status = strtolower(
                    trim($item->status)
                );

                if (in_array($status, [
                    'approved',
                    'disetujui',
                    'selesai',
                    'completed',
                ])) {
                    $statusTampil = 'Selesai';
                } elseif (in_array($status, [
                    'pending',
                    'menunggu',
                    'menunggu validasi',
                ])) {
                    $statusTampil = 'Menunggu';
                } else {
                    $statusTampil = ucfirst(
                        $item->status
                    );
                }

                return [
                    'kode' => $kode,
                    'nama' => $item->nama_lengkap,
                    'tanggal' => $tanggal,
                    'nominal' => (float) $item->nominal,
                    'status' => $statusTampil,
                ];
            })
            ->values();

        // ============================================================
        // RESPONSE
        // ============================================================

        return response()->json([
            'success' => true,

            'data' => [
                'nasabah_aktif' => $nasabahAktif,

                'nilai_setoran' => (float) $nilaiSetoran,

                'saldo_nasabah' => (float) $saldoNasabah,

                'menunggu_validasi' => $menungguValidasi,

                'penarikan_pending' => $penarikanPending,

                'transaksi_disetujui' => $setoranDisetujui,

                'grafik_setoran' => $grafikSetoran,

                'transaksi_terbaru' => $transaksiTerbaru,
            ],
        ]);
    }
}
