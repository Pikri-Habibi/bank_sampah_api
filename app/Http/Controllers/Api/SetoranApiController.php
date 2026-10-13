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
            $detail = $item->detailSetoran->first();

            $berat = $detail
                ? (float) $detail->total_berat
                : 0;

            $harga = $detail
                ? (float) $detail->harga_per_kg
                : 0;

            return [
                'id_setoran' => $item->id_setoran,
                'id_pengguna_nasabah' => $item->id_pengguna_nasabah,
                'id_pengguna_petugas' => $item->id_pengguna_petugas,
                'id_jenis_sampah' => $detail?->id_jenis_sampah,
                'nama_nasabah' => $item->nasabah?->nama_lengkap ?? '-',
                'nama_sampah' => $detail?->jenisSampah?->nama_sampah ?? '-',
                'nama_petugas' => $item->petugas?->nama_lengkap ?? '-',
                'total_berat' => $berat,
                'harga_per_kg' => $harga,
                'total_nilai' => $berat * $harga,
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
                'id_jenis_sampah' => [
                    'required',
                    'integer',
                    'exists:jenis_sampah,id_jenis_sampah',
                ],
                'total_berat' => [
                    'required',
                    'numeric',
                    'min:0.01',
                ],
            ]);

            $hasil = DB::transaction(function () use ($validated) {
                // Cari harga sampah terbaru.
                $hargaSampah = HargaSampah::where(
                    'id_jenis_sampah',
                    $validated['id_jenis_sampah']
                )
                    ->orderByDesc('id_harga')
                    ->first();

                if (!$hargaSampah) {
                    throw new \Exception(
                        'Harga sampah untuk jenis tersebut belum tersedia.'
                    );
                }

                $berat = (float) $validated['total_berat'];
                $hargaPerKg = (float) $hargaSampah->harga_per_kg;
                $totalNilai = $berat * $hargaPerKg;

                // Simpan data setoran.
                $setoran = Setoran::create([
                    'id_pengguna_nasabah' =>
                        $validated['id_pengguna_nasabah'],
                    'id_pengguna_petugas' =>
                        $validated['id_pengguna_petugas'],
                    'id_harga' => $hargaSampah->id_harga,
                    'tgl_setoran' => now()->toDateString(),
                    'status' => 'selesai',
                ]);

                // Simpan detail setoran.
                $detail = DetailSetoran::create([
                    'id_setoran' => $setoran->id_setoran,
                    'id_jenis_sampah' =>
                        $validated['id_jenis_sampah'],
                    'total_berat' => $berat,
                    'harga_per_kg' => $hargaPerKg,
                ]);

                // Cari nasabah berdasarkan ID yang dikirim.
                $nasabah = Nasabah::where(
                    'id_pengguna_nasabah',
                    $validated['id_pengguna_nasabah']
                )
                    ->lockForUpdate()
                    ->firstOrFail();

                // Tambahkan saldo nasabah.
                $saldoLama = (float) $nasabah->saldo;
                $nasabah->saldo = $saldoLama + $totalNilai;
                $nasabah->save();

                Log::info('AKAN MENYIMPAN NOTIFIKASI SETORAN', [
                    'id_nasabah' => $nasabah->id_pengguna_nasabah,
                    'total_nilai' => $totalNilai,
                ]);

                // Buat dua notifikasi otomatis untuk nasabah.
                $waktuSekarang = now();

                DB::table('notifikasi_nasabah')->insert([
                    [
                        'id_pengguna_nasabah' =>
                            $nasabah->id_pengguna_nasabah,
                        'judul' => 'Setoran Berhasil',
                        'pesan' =>
                            'Setoran sampah Anda berhasil diproses dengan nilai Rp'
                            . number_format($totalNilai, 0, ',', '.')
                            . '.',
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
                            . number_format($totalNilai, 0, ',', '.')
                            . '.',
                        'tipe' => 'saldo',
                        'dibaca' => false,
                        'created_at' => $waktuSekarang,
                        'updated_at' => $waktuSekarang,
                    ],
                ]);

                Log::info('NOTIFIKASI SETORAN BERHASIL DISIMPAN', [
                    'id_nasabah' => $nasabah->id_pengguna_nasabah,
                    'jumlah_notifikasi' => 2,
                ]);

                return [
                    'setoran' => $setoran,
                    'detail' => $detail,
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
                    'id_jenis_sampah' =>
                        $hasil['detail']->id_jenis_sampah,
                    'total_berat' =>
                        (float) $hasil['detail']->total_berat,
                    'harga_per_kg' =>
                        (float) $hasil['detail']->harga_per_kg,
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
