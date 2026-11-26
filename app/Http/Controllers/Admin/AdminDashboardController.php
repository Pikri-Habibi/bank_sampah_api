<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Setoran;
use App\Models\Penarikan;
use App\Models\DetailSetoran;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $saldoKas = (float) (DB::table('saldo_kas')->where('id', 1)->value('saldo_terkini') ?? 0);
        $totalSaldoNasabah = (float) DB::table('nasabah')->sum('saldo');

        // ==================================================
        // CARD DASHBOARD
        // ==================================================

        // Total nasabah yang statusnya aktif
        $totalNasabahAktif = User::where('role', 'nasabah')
            ->where('status', 'active')
            ->count();

        // Total petugas yang statusnya aktif
        $totalPetugasAktif = User::where('role', 'petugas')
            ->where('status', 'active')
            ->count();

        // Total transaksi setoran yang sudah disetujui
        $transaksiDisetujui = Setoran::count();

        // Total penarikan yang masih menunggu verifikasi
        $penarikanMenunggu = Penarikan::where('status', 'pending')
            ->count();


        // ==================================================
        // DATA UNTUK "MENUNGGU PERHATIAN"
        // ==================================================

        $penarikanTerbaru = Penarikan::with('nasabah.user')
            ->where('status', 'pending')
            ->latest('tgl_pengajuan')
            ->take(5)
            ->get();

        
        // ==================================================
        // DATA GRAFIK PER BULAN
        // ==================================================

        $labelBulan = [
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'Mei',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Agu',
            9 => 'Sep',
            10 => 'Okt',
            11 => 'Nov',
            12 => 'Des',
        ];

        $tahunSekarang = now()->year;

        $dataBulanan = collect(range(1, 12))->map(function ($bulan) use ($tahunSekarang, $labelBulan) {

            $setoran = Setoran::with('detailSetoran')
                ->whereYear('tgl_setoran', $tahunSekarang)
                ->whereMonth('tgl_setoran', $bulan)
                ->get();

            $jumlahTransaksi = $setoran->count();

            // Menghitung total nilai setoran dalam rupiah
            $nilaiSetoran = $setoran->sum(function ($item) {
                return $item->detailSetoran->sum(function ($detail) {
                    return (float) $detail->total_berat
                        * 1000
                        * (float) $detail->harga_per_gram;
                });
            });

            // Menghitung total berat sampah dalam gram
            $totalBerat = $setoran->sum(function ($item) {
                return $item->detailSetoran->sum(function ($detail) {
                    return (float) $detail->total_berat * 1000;
                });
            });

            return [
                'bulan' => $bulan,
                'label' => $labelBulan[$bulan],
                'jumlah_transaksi' => $jumlahTransaksi,
                'nilai_setoran' => $nilaiSetoran,
                'total_berat' => $totalBerat,
            ];
        });

        $grafikBulan = $dataBulanan
            ->pluck('label')
            ->values()
            ->toArray();

        $grafikTransaksi = $dataBulanan
            ->pluck('jumlah_transaksi')
            ->values()
            ->toArray();

        $grafikNilaiSetoran = $dataBulanan
            ->pluck('nilai_setoran')
            ->map(fn ($nilai) => round($nilai, 2))
            ->values()
            ->toArray();

        // Data khusus grafik berat sampah per bulan
        $grafikBeratBulanan = $dataBulanan
            ->pluck('total_berat')
            ->map(fn ($berat) => round($berat, 0))
            ->values()
            ->toArray();

        // ==================================================
        // GRAFIK JENIS SAMPAH TERBANYAK
        // ==================================================

        $statistikSampah = DetailSetoran::select(
            'id_jenis_sampah',
            DB::raw('SUM(detail_setoran.total_berat) as total_berat')
        )
        ->join('setoran', 'detail_setoran.id_setoran', '=', 'setoran.id_setoran')
        ->whereYear('setoran.tgl_setoran', now()->year)
        ->with('jenisSampah')
        ->groupBy('id_jenis_sampah')
        ->orderByDesc('total_berat')
        ->get();

        $namaSampah = [];
        $beratSampah = [];

        foreach ($statistikSampah as $item) {

            $namaSampah[] =
                $item->jenisSampah->nama_sampah ?? 'Tidak diketahui';

            $beratSampah[] = round(
                (float) $item->total_berat * 1000,
                2
            );
        }


        // ==================================================
        // TOTAL BERAT SAMPAH
        // ==================================================

        $totalBeratSampah = DetailSetoran::sum('total_berat') * 1000;


        // ==================================================
        // TOTAL NOMINAL SETORAN
        // ==================================================

        $totalPendapatan = DetailSetoran::select(
                DB::raw('SUM(total_berat * 1000 * harga_per_gram) as total')
            )
            ->value('total') ?? 0;

        // ==================================================
        // DATA TERBARU
        // ==================================================

        $setoranTerbaru = Setoran::with([
            'nasabah.user',
            'petugas.user',
            'detailSetoran.jenisSampah'
        ])
            ->latest('tgl_setoran')
            ->take(5)
            ->get();


        // ==================================================
        // KIRIM DATA KE VIEW
        // ==================================================

        return view('admin.dashboard-admin', compact(
            'saldoKas',
            'totalSaldoNasabah',
            'totalNasabahAktif',
            'totalPetugasAktif',
            'transaksiDisetujui',
            'penarikanMenunggu',
            'penarikanTerbaru',
            'grafikBulan',
            'grafikTransaksi',
            'grafikNilaiSetoran',
            'namaSampah',
            'beratSampah',
            'totalBeratSampah',
            'totalPendapatan',
            'setoranTerbaru',
            'grafikNilaiSetoran',
            'grafikBeratBulanan',
            'namaSampah',
        ));
    }
}