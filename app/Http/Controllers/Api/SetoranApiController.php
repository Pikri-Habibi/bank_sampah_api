<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DetailSetoran;
use App\Models\HargaSampah;
use App\Models\Nasabah;
use App\Models\Setoran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class SetoranApiController extends Controller
{
    // ============================================================
    // DAFTAR SETORAN
    // ============================================================

    public function index()
    {
        $setoran = Setoran::with([
            'nasabah',
            'petugas',
            'detailSetoran.jenisSampah',
        ])
            ->orderByDesc('tgl_setoran')
            ->orderByDesc('id_setoran')
            ->get();

        $data = $setoran->map(function ($item) {
            $detail = $item->detailSetoran;

            $totalBerat = $detail->sum(
                fn ($d) => (float) $d->total_berat
            );

            $totalNilai = $detail->sum(
                fn ($d) => (float) $d->total_berat
                    * (float) $d->harga_per_kg
            );

            $jenisSampah = $detail
                ->map(fn ($d) => $d->jenisSampah?->nama_sampah)
                ->filter()
                ->unique()
                ->values();

            return [
                'id_setoran' => $item->id_setoran,
                'id_pengguna_nasabah' => $item->id_pengguna_nasabah,
                'id_pengguna_petugas' => $item->id_pengguna_petugas,
                'id_jenis_sampah' => $detail?->id_jenis_sampah,
                'nama_nasabah' => $item->nasabah?->nama_lengkap ?? '-',
                'nama_sampah' => $detail?->jenisSampah?->nama_sampah ?? '-',
                'nama_petugas' => $item->petugas?->nama_lengkap ?? '-',
                'nama_sampah' => $jenisSampah->imploed(', '),
                'jenis_sampah' => $detail->map(fn ($d) => [
                    'id_jenis_sampah' => $d->id_jenis_sampah,
                    'nama_sampah' => $d->jenisSampah?->nama_sampah ?? '-',
                    'total_berat' => (float) $d->total_berat,
                    'harga_per_kg' => (float) $d->harga_per_kg,
                    'total_nilai' => (float) $d->total_berat
                        * (float) $d->harga_per_kg,
                ])->values(),
                'total_berat' => $totalBerat,
                'harga_per_kg' => $totalBerat > 0
                    ? $totalNilai / $totalBerat
                    : 0,
                'total_nilai' => $totalNilai,
                'tgl_setoran' => $item->tgl_setoran,
                'status' => $item->status,
            ];
        });

        return response()->json($data);
    }

    // ============================================================
    // DETAIL SETORAN
    // ============================================================

    public function show($id)
    {
        $setoran = Setoran::with([
            'nasabah',
            'petugas',
            'detailSetoran.jenisSampah',
        ])->findOrFail($id);

        $detail = $setoran->detailSetoran->first();

        $berat = $detail
            ? (float) $detail->total_berat
            : 0;

        $harga = $detail
            ? (float) $detail->harga_per_kg
            : 0;

        return response()->json([
            'id_setoran' => $setoran->id_setoran,
            'id_pengguna_nasabah' => $setoran->id_pengguna_nasabah,
            'id_pengguna_petugas' => $setoran->id_pengguna_petugas,
            'nama_nasabah' => $setoran->nasabah?->nama_lengkap ?? '-',
            'nama_petugas' => $setoran->petugas?->nama_lengkap ?? '-',
            'id_jenis_sampah' => $detail?->id_jenis_sampah,
            'nama_sampah' => $detail?->jenisSampah?->nama_sampah ?? '-',
            'total_berat' => $berat,
            'harga_per_kg' => $harga,
            'total_nilai' => $berat * $harga,
            'tgl_setoran' => $setoran->tgl_setoran,
            'status' => $setoran->status,
        ]);
    }

    // ============================================================
    // TAMBAH SETORAN
    // ============================================================

    public function store(Request $request)
    {
        Log::info('METHOD SETORAN API DIPANGGIL', [
            'input' => $request->all(),
        ]);

        if (!$request->has('items')) {
            $request->merge([
                'items' => [[
                    'id_jenis_sampah' => $request->input('id_jenis_sampah'),
                    'total_berat' => $request->input('total_berat'),
                ]],
            ]);
        }

        try {
            $validated = $request->validate([
                'id_pengguna_nasabah' => [
                    'required',
                    'integer',
                    'exists:nasabah,id_pengguna_nasabah',
                ],
                'id_pengguna_petugas' => [
                    'required',
                    'integer',
                    'exists:petugas,id_pengguna_petugas',
                ],
                'items' => ['required', 'array', 'min:1'],
                'items.*.id_jenis_sampah' => [
                    'required',
                    'integer',
                    'distinct',
                    'exists:jenis_sampah,id_jenis_sampah',
                ],
                'items.*.total_berat' => [
                    'required',
                    'numeric',
                    'min:0.01',
                ],
            ]);

            $hasil = DB::transaction(function () use ($validated) {
                $nasabah = Nasabah::where(
                    'id_pengguna_nasabah',
                    $validated['id_pengguna_nasabah']
                )->lockForUpdate()->firstOrFail();

                $detailData = [];
                $totalNilai = 0;
                $totalBerat = 0;
                $idHargaPertama = null;

                // Validasi harga dan hitung seluruh item terlebih dahulu.
                foreach ($validated['items'] as $item) {
                    $hargaSampah = HargaSampah::where(
                        'id_jenis_sampah',
                        $item['id_jenis_sampah']
                    )->orderByDesc('id_harga')->first();

                    if (!$hargaSampah) {
                        throw new \Exception(
                            'Harga sampah untuk jenis ID'
                            . $item['id_jenis_sampah']
                            . ' belum tersedia.'
                        );
                    }

                    $berat = (float) $item['total_berat'];
                    $hargaPerKg = (float) $hargaSampah->harga_per_kg;
                    $subtotal = round($berat * $hargaPerKg, 2);

                    $totalBerat += $berat;
                    $totalNilai += $subtotal;

                    if ($idHargaPertama === null) {
                        $idHargaPertama = $hargaSampah->id_harga;
                    }

                    $detailData[] = [
                        'id_jenis_sampah' => $item['id_jenis_sampah'],
                        'total_berat' => $berat,
                        'harga_per_kg' => $hargaPerKg,
                        'subtotal' => $subtotal,
                    ];
                }

                $totalNilai = round($totalNilai, 2);

                // Buat satu transaksi utama.
                $setoran = Setoran::create([
                    'id_pengguna_nasabah' =>
                        $validated['id_pengguna_nasabah'],
                    'id_pengguna_petugas' =>
                        $validated['id_pengguna_petugas'],
                    'id_harga' => $idHargaPertama,
                    'tgl_setoran' => now()->toDateString(),
                    'status' => 'selesai',
                ]);

                // Simpan semua jenis sampah ke transaksi yang sama.
                foreach ($detailData as $item) {
                    DetailSetoran::create([
                        'id_setoran' => $setoran->id_setoran,
                        'id_jenis_sampah' => $item['id_jenis_sampah'],
                        'total_berat' => $item['total_berat'],
                        'harga_per_kg' => $item['harga_per_kg'],
                    ]);
                }

                // Tambahkan saldo hanya sekali, berdasarkan total transaksi.
                $nasabah->saldo =
                    (float) $nasabah->saldo + $totalNilai;
                $nasabah->save();

                $waktuSekarang = now();
                $nominalFormat = number_format($totalNilai, 0, ',', '.');

                // Dua notifikasi untuk satu transaksi.
                DB::table('notifikasi_nasabah')->insert([
                    [
                        'id_pengguna_nasabah' =>
                            $nasabah->id_pengguna_nasabah,
                        'judul' => 'Setoran Berhasil',
                        'pesan' =>
                            'Setoran sampah berhasil dicatat sebanyak '
                            . count($detailData)
                            . ' jenis dengan total nilai Rp'
                            . $nominalFormat
                            . '. Saldo Anda telah bertambah',
                        'tipe' => 'setoran',
                        'dibaca' => false,
                        'created_at' => $waktuSekarang,
                        'updated_at' => $waktuSekarang,
                    ],
                    [
                        'id_pengguna_nasabah' =>
                            $nasabah->id_pengguna_nasabah,
                        'judul' => 'Saldo Bertambah',
                        'pesan' =>
                            'Saldo Anda bertambah sebesar Rp'
                            . $nominalFormat . '.',
                        'tipe' => 'saldo',
                        'dibaca' => false,
                        'created_at' => $waktuSekarang,
                        'updated_at' => $waktuSekarang,
                    ],
                ]);

                return [
                    'setoran' => $setoran,
                    'items' => $detailData,
                    'total_berat' => $totalBerat,
                    'total_nilai' => $totalNilai,
                    'saldo_baru' => (float) $nasabah->saldo,
                ];
            });

            // Respons jika seluruh transaksi berhasil.
            return response()->json([
                'message' => 'Setoran berhasil disimpan.',
                'data' => [
                    'id_setoran' =>
                        $hasil['setoran']->id_setoran,
                    'id_pengguna_nasabah' =>
                        $hasil['setoran']->id_pengguna_nasabah,
                    'id_pengguna_petugas' =>
                        $hasil['setoran']->id_pengguna_petugas,
                    'items' => $hasil['items'],
                    'jumlah_jenis_sampah' => count($hasil['items']),
                    'total_berat' => $hasil['total_berat'],
                    'total_nilai' => $hasil['total_nilai'],
                    'saldo_baru' => $hasil['saldo_baru'],
                    'tgl_setoran' => $hasil['setoran']->tgl_setoran,
                    'status' => $hasil['setoran']->status,
                ],
            ], 201);
        } catch (Throwable $e) {
            Log::error('GAGAL MENYIMPAN SETORAN API', [
                'pesan' => $e->getMessage(),
                'file' => $e->getFile(),
                'baris' => $e->getLine(),
                'id_pengguna_nasabah' =>
                    $request->input('id_pengguna_nasabah'),
            ]);

            // Error validasi tetap mengikuti respons Laravel.
            if ($e instanceof \Illuminate\Validation\ValidationException) {
                throw $e;
            }

            return response()->json([
                'message' => 'Gagal menyimpan setoran.',
                'error' => config('app.debug')
                    ? $e->getMessage()
                    : 'Terjadi kesalahan pada server.',
            ], 500);
        }
    }
}
