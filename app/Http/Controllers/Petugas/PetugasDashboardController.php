<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Nasabah;
use App\Models\Penarikan;
use App\Models\Setoran;
use App\Models\Notifikasi;
use Illuminate\Support\Facades\DB;

class PetugasDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if (!$user || $user->role !== 'petugas') {
            abort(403, 'Akses ditolak.');
        }

        $petugas = $user->petugas;

        $notifikasi = Notifikasi::where(
            'id_pengguna_petugas',
            $petugas->id_pengguna_petugas
        )
            ->latest()
            ->get();

        $jumlahNotifikasiBelumDibaca = Notifikasi::where(
            'id_pengguna_petugas',
            $petugas->id_pengguna_petugas
        )
            ->where('dibaca', false)
            ->count();

        $totalNasabah = Nasabah::count();
        $totalSaldo = (float) Nasabah::sum('saldo');

        $pendingPenarikan = Penarikan::where('status', 'pending')->count();
        $transaksiDisetujui = Setoran::where('status', 'approved')->count();

        // ==========================================
        // DATA DASHBOARD PETUGAS
        // ==========================================

        $setoranHariIni = Setoran::whereDate('tgl_setoran', today())
            ->count();

        $beratSampahHariIni = DB::table('setoran as s')
            ->join('detail_setoran as ds', 'ds.id_setoran', '=', 's.id_setoran')
            ->whereDate('s.tgl_setoran', today())
            ->sum('ds.total_berat');

        $nilaiSetoranHariIni = DB::table('setoran as s')
            ->join('detail_setoran as ds', 'ds.id_setoran', '=', 's.id_setoran')
            ->whereDate('s.tgl_setoran', today())
            ->sum(DB::raw('ds.total_berat * ds.harga_per_kg'));
        
        // ==========================================
        // SETORAN 7 HARI TERAKHIR
        // ==========================================

        $setoran7HariData = DB::table('setoran as s')
            ->join('detail_setoran as ds', 'ds.id_setoran', '=', 's.id_setoran')
            ->selectRaw("
                DATE(s.tgl_setoran) as tanggal,
                SUM(ds.total_berat) as total_berat
            ")
            ->whereBetween('s.tgl_setoran', [
                now()->subDays(6)->toDateString(),
                now()->toDateString(),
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
                    $setoran7HariData[$tanggal]->total_berat ?? 0
                ),
            ]);
        }
        // ==========================================
        // KOMPOSISI JENIS SAMPAH BULAN BERJALAN
        // ==========================================

        $bulanKomposisi = request('bulan') ?: now()->format('Y-m');

        $komposisiSampah = DB::table('detail_setoran as ds')
            ->join('setoran as s', 's.id_setoran', '=', 'ds.id_setoran')
            ->join('jenis_sampah as js', 'js.id_jenis_sampah', '=', 'ds.id_jenis_sampah')
            ->selectRaw('
                js.nama_sampah,
                SUM(ds.total_berat) as total_berat
            ')
            ->whereRaw(
                "DATE_FORMAT(s.tgl_setoran, '%Y-%m') = ?",
                [$bulanKomposisi]
            )
            ->groupBy('js.id_jenis_sampah', 'js.nama_sampah')
            ->orderByDesc('total_berat')
            ->get();

        $setoranPerBulan = DB::table('setoran as s')
            ->join('detail_setoran as ds', 'ds.id_setoran', '=', 's.id_setoran')
            ->selectRaw("DATE_FORMAT(s.tgl_setoran, '%Y-%m') as bulan, SUM(ds.total_berat * ds.harga_per_kg) as total_nilai")
            ->groupByRaw("DATE_FORMAT(s.tgl_setoran, '%Y-%m')")
            ->orderBy('bulan', 'asc')
            ->get();

        $jumlahTransaksiPerBulan = DB::table('setoran')
            ->selectRaw("DATE_FORMAT(tgl_setoran, '%Y-%m') as bulan, COUNT(*) as total_transaksi")
            ->groupByRaw("DATE_FORMAT(tgl_setoran, '%Y-%m')")
            ->orderBy('bulan', 'asc')
            ->get();

        // ==========================================
        // TRANSAKSI SETORAN TERBARU
        // ==========================================

        $transaksiTerbaru = Setoran::with([
            'nasabah',
            'detailSetoran.jenisSampah'
        ])
            ->latest('tgl_setoran')
            ->take(5)
            ->get();

        return view('petugas.dashboard', compact(
            'totalNasabah',
            'totalSaldo',
            'pendingPenarikan',
            'transaksiDisetujui',
            'setoranPerBulan',
            'jumlahTransaksiPerBulan',
            'notifikasi',
            'jumlahNotifikasiBelumDibaca',
            'setoranHariIni',
            'beratSampahHariIni',
            'nilaiSetoranHariIni',
            'setoran7Hari',
            'komposisiSampah',
            'transaksiTerbaru'
        ));
    }
}
