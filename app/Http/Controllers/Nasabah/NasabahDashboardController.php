<?php

namespace App\Http\Controllers\Nasabah;

use App\Http\Controllers\Controller;
use App\Models\Setoran;
use App\Models\Penarikan;
use App\Models\Notifikasi;

class NasabahDashboardController extends Controller
{
    /**
     * Helper untuk memastikan user adalah nasabah yang valid
     */
    private function getAuthenticatedNasabah()
    {
        $user = auth()->user();

        if (!$user || $user->role !== 'nasabah') {
            abort(403, 'Akses ditolak.');
        }

        if (!$user->nasabah) {
            abort(403, 'Akun ini belum terdaftar sebagai nasabah.');
        }

        return $user->nasabah;
    }

    public function index()
    {
        $nasabah = $this->getAuthenticatedNasabah();
        $saldo = (float) ($nasabah->saldo ?? 0);

        // Ambil semua transaksi nasabah
        $semuaTransaksi = Setoran::with('detailSetoran.jenisSampah')
            ->where('id_pengguna_nasabah', $nasabah->id_pengguna_nasabah)
            ->orderByDesc('tgl_setoran')
            ->get();

        // Total jumlah transaksi
        $totalSetoran = $semuaTransaksi->count();

        // Total berat seluruh sampah (gram)
        $totalBerat = $semuaTransaksi->sum(function ($setoran) {
            return $setoran->detailSetoran->sum('total_berat');
        }) * 1000;

        // Total pendapatan seluruh setoran
        $totalPendapatan = $semuaTransaksi->sum(function ($setoran) {
            return $setoran->detailSetoran->sum(function ($detail) {
                return (float) $detail->total_berat
                    * 1000
                    * (float) $detail->harga_per_gram;
            });
        });

        // Statistik berat sampah tahun berjalan (filter dari collection agar tidak query 2x)
        $statistikSampah = [];
        $transaksiTahunIni = $semuaTransaksi->filter(function ($setoran) {
            return \Carbon\Carbon::parse($setoran->tgl_setoran)->year === now()->year;
        });

        foreach ($transaksiTahunIni as $setoran) {
            foreach ($setoran->detailSetoran as $detail) {
                $namaSampah = $detail->jenisSampah->nama_sampah ?? 'Tidak diketahui';
                $statistikSampah[$namaSampah] = ($statistikSampah[$namaSampah] ?? 0) + ((float) $detail->total_berat * 1000);
            }
        }

        // 5 transaksi setoran terbaru (sudah urut desc dari query)
        $transaksiTerakhir = $semuaTransaksi->take(5);

        // 5 pengajuan penarikan terbaru
        $penarikanTerakhir = Penarikan::where('id_pengguna_nasabah', $nasabah->id_pengguna_nasabah)
            ->orderByDesc('tgl_pengajuan')
            ->take(5)
            ->get();

        // Notifikasi terbaru & jumlah belum dibaca
        $notifikasi = $nasabah->notifikasi()->latest()->take(10)->get();
        $jumlahNotifikasiBelumDibaca = $nasabah->notifikasi()->where('dibaca', false)->count();

        return view('nasabah.dashboard', compact(
            'nasabah',
            'saldo',
            'totalSetoran',
            'totalBerat',
            'totalPendapatan',
            'transaksiTerakhir',
            'penarikanTerakhir',
            'statistikSampah',
            'notifikasi',
            'jumlahNotifikasiBelumDibaca'
        ));
    }

    public function bacaNotifikasi()
    {
        $nasabah = $this->getAuthenticatedNasabah();

        Notifikasi::where('id_pengguna_nasabah', $nasabah->id_pengguna_nasabah)
            ->where('dibaca', false)
            ->update(['dibaca' => true]);

        return response()->json(['success' => true]);
    }

    public function riwayat()
    {
        $nasabah = $this->getAuthenticatedNasabah();

        // Hitung total keseluruhan untuk kartu summary atas
        $totalTransaksiCount = Setoran::where('id_pengguna_nasabah', $nasabah->id_pengguna_nasabah)->count();
        $totalPenarikanCount = Penarikan::where('id_pengguna_nasabah', $nasabah->id_pengguna_nasabah)->count();

        // Pagination terpisah agar perpindahan halaman tabel setoran & penarikan tidak saling bentrok
        $transaksi = Setoran::with('detailSetoran.jenisSampah')
            ->where('id_pengguna_nasabah', $nasabah->id_pengguna_nasabah)
            ->orderByDesc('tgl_setoran')
            ->orderByDesc('id_setoran')
            ->paginate(10, ['*'], 'setoran_page');

        $penarikan = Penarikan::where('id_pengguna_nasabah', $nasabah->id_pengguna_nasabah)
            ->orderByDesc('tgl_pengajuan')
            ->orderByDesc('id_penarikan')
            ->paginate(10, ['*'], 'penarikan_page');

        return view('nasabah.riwayat', compact(
            'nasabah',
            'transaksi',
            'penarikan',
            'totalTransaksiCount',
            'totalPenarikanCount'
        ));
    }

    public function detail($id)
    {
        $nasabah = $this->getAuthenticatedNasabah();

        // Pastikan $id hanya angka untuk mencegah input aneh di URL
        if (!ctype_digit((string) $id)) {
            abort(404);
        }

        $transaksi = Setoran::with('detailSetoran.jenisSampah')
            ->where('id_setoran', $id)
            ->where('id_pengguna_nasabah', $nasabah->id_pengguna_nasabah)
            ->firstOrFail();

        return view('nasabah.detail-transaksi', compact('nasabah', 'transaksi'));
    }

    public function profil()
    {
        $nasabah = $this->getAuthenticatedNasabah();

        $setoran = Setoran::with('detailSetoran')
            ->where('id_pengguna_nasabah', $nasabah->id_pengguna_nasabah)
            ->get();

        $totalSetoran = $setoran->count();

        $totalBerat = $setoran->sum(function ($transaksi) {
            return $transaksi->detailSetoran->sum('total_berat');
        }) * 1000;

        $totalPendapatan = $setoran->sum(function ($transaksi) {
            return $transaksi->detailSetoran->sum(function ($detail) {
                return (float) $detail->total_berat
                    * 1000
                    * (float) $detail->harga_per_gram;
            });
        });

        return view('nasabah.profil', compact('nasabah', 'totalSetoran', 'totalBerat', 'totalPendapatan'));
    }
}