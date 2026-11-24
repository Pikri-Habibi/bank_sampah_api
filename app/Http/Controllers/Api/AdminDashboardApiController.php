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
        $saldoKas = (float) (DB::table('saldo_kas')->where('id', 1)->value('saldo_terkini') ?? 0);
        $totalSaldoNasabah = (float) DB::table('nasabah')->sum('saldo');

        // ============================================================
        // NASABAH AKTIF
        // ============================================================

        $nasabahAktif = DB::table('users')
            ->where('role', 'nasabah')
            ->where('status', 'active')
            ->count();

        // ============================================================
        // TOTAL SAMPAH TERKUMPUL
        // ============================================================
        $totalSampahTerkumpul = DB::table('detail_setoran')
            ->join(
                'setoran',
                'detail_setoran.id_setoran',
                '=',
                'setoran.id_setoran'
            )
            ->whereIn(
                DB::raw('LOWER(setoran.status)'),
                ['approved', 'disetujui', 'selesai', 'completed']
            )
            ->sum('detail_setoran.total_berat') * 1000;

        // ============================================================
        // TOTAL PETUGAS AKTIF
        // ============================================================
        $totalPetugasAktif = DB::table('users')
            ->where('role', 'petugas')
            ->where('status', 'active')
            ->count();

        // ============================================================
        // NILAI SETORAN
        // ============================================================

        $nilaiSetoran = DB::table('detail_setoran')
            ->selectRaw(
                'COALESCE(SUM(total_berat * 1000 * harga_per_gram), 0) as total'
            )
            ->value('total');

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
                        1000 *
                        detail_setoran.harga_per_gram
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
        // GRAFIK BERAT SAMPAH PER JENIS
        // ============================================================
        $grafikBeratJenis = DB::table('detail_setoran')
            ->join(
                'jenis_sampah',
                'detail_setoran.id_jenis_sampah',
                '=',
                'jenis_sampah.id_jenis_sampah'
            )
            ->join(
                'setoran',
                'detail_setoran.id_setoran',
                '=',
                'setoran.id_setoran'
            )
            ->whereIn(
                DB::raw('LOWER(setoran.status)'),
                ['approved', 'disetujui', 'selesai', 'completed']
            )
            ->where('jenis_sampah.status', 1)
            ->select(
                'jenis_sampah.id_jenis_sampah',
                'jenis_sampah.nama_sampah'
            )
            ->selectRaw(
                'COALESCE(SUM(detail_setoran.total_berat), 0) * 1000 as total_berat'
            )
            ->groupBy(
                'jenis_sampah.id_jenis_sampah',
                'jenis_sampah.nama_sampah'
            )
            ->orderBy('jenis_sampah.nama_sampah')
            ->get();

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
                        1000 *
                        detail_setoran.harga_per_gram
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
                'kas_bank_sampah' => $saldoKas,
                'total_saldo_nasabah' => $totalSaldoNasabah,
                'nasabah_aktif' => $nasabahAktif,

                'total_sampah_terkumpul' => (float) $totalSampahTerkumpul,

                'total_petugas_aktif' => $totalPetugasAktif,

                'nilai_setoran' => (float) $nilaiSetoran,

                'penarikan_pending' => $penarikanPending,

                'transaksi_disetujui' => $setoranDisetujui,

                'grafik_setoran' => $grafikSetoran,

                'grafik_berat_jenis' => $grafikBeratJenis,

                'transaksi_terbaru' => $transaksiTerbaru,
            ],
        ]);
    }
}
