<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DetailSetoran;
use App\Models\HargaSampah;
use App\Models\Nasabah;
use App\Models\Setoran;
use App\Models\NotifikasiPetugas;
use App\Models\Petugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;

class SetoranApiController extends Controller
{
    // ============================================================
    // DAFTAR SETORAN
    // ============================================================
    public function index(Request $request)
    {
        $validated = $request->validate([
            'bulan' => ['nullable', 'integer', 'between:1,12'],
            'tahun' => ['nullable', 'integer', 'digits:4'],
            'id_nasabah' => ['nullable', 'string', 'exists:nasabah,id_pengguna_nasabah'],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:20'],
        ]);

        $query = Setoran::with([
            'nasabah',
            'petugas',
            'detailSetoran.jenisSampah',
        ])
            ->when($validated['bulan'] ?? null, fn ($query, $bulan) => $query->whereMonth('tgl_setoran', $bulan))
            ->when($validated['tahun'] ?? null, fn ($query, $tahun) => $query->whereYear('tgl_setoran', $tahun))
            ->when($validated['id_nasabah'] ?? null, fn ($query, $idNasabah) => $query->where('id_pengguna_nasabah', $idNasabah))
            ->orderByDesc('tgl_setoran')
            ->orderByDesc('id_setoran');

        $paginator = $query->paginate(
            $validated['per_page'] ?? 20,
            ['*'],
            'page',
            $validated['page'] ?? 1
        );

        $data = $paginator->getCollection()->map(function ($item) {
            $detail = $item->detailSetoran;

            $totalBerat = $detail->sum(
                fn ($d) => (float) $d->total_berat
            );

            $totalNilai = $detail->sum(
                fn ($d) => (float) $d->total_berat
                    * 1000
                    * (float) $d->harga_per_gram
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
                'nama_nasabah' => $item->nasabah?->nama_lengkap ?? '-',
                'nama_petugas' => $item->petugas?->nama_lengkap ?? '-',
                'nama_sampah' => $jenisSampah->implode(', '),

                'jenis_sampah' => $detail->map(fn ($d) => [
                    'id_jenis_sampah' => $d->id_jenis_sampah,
                    'nama_sampah' => $d->jenisSampah?->nama_sampah ?? '-',
                    'total_berat' => (float) $d->total_berat * 1000,
                    'harga_per_gram' => (float) $d->harga_per_gram,
                    'total_nilai' => (float) $d->total_berat
                        * 1000
                        * (float) $d->harga_per_gram,
                ])->values(),

                'total_berat' => $totalBerat * 1000,
                'harga_per_gram' => $totalBerat > 0
                    ? $totalNilai / ($totalBerat * 1000)
                    : 0,
                'total_nilai' => $totalNilai,
                'tgl_setoran' => $item->tgl_setoran,
                'status' => $item->status,
            ];
        });

        return response()->json([
            'data' => $data,
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'has_more_pages' => $paginator->hasMorePages(),
            ],
        ]);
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
            ? (float) $detail->harga_per_gram
            : 0;

        return response()->json([
            'id_setoran' => $setoran->id_setoran,
            'id_pengguna_nasabah' => $setoran->id_pengguna_nasabah,
            'id_pengguna_petugas' => $setoran->id_pengguna_petugas,
            'nama_nasabah' => $setoran->nasabah?->nama_lengkap ?? '-',
            'nama_petugas' => $setoran->petugas?->nama_lengkap ?? '-',
            'id_jenis_sampah' => $detail?->id_jenis_sampah,
            'nama_sampah' => $detail?->jenisSampah?->nama_sampah ?? '-',
            'total_berat' => $berat * 1000,
            'harga_per_gram' => $harga,
            'total_nilai' => $berat * 1000 * $harga,
            'tgl_setoran' => $setoran->tgl_setoran,
            'status' => $setoran->status,
        ]);
    }

    // ============================================================
    // TAMBAH SETORAN
    // ============================================================

    public function store(Request $request)
    {
        $petugas = $request->user()->petugas;

        if (! $petugas) {
            return response()->json([
                'message' => 'Profil petugas tidak ditemukan.',
            ], 403);
        }

        Log::info('METHOD SETORAN API DIPANGGIL', [
            'input' => $request->all(),
        ]);

        if (! $request->has('items')) {
            $request->merge([
                'items' => [[
                    'id_jenis_sampah' => $request->input('id_jenis_sampah'),
                    'berat_gram' => $request->input('berat_gram'),
                ]],
            ]);
        }

        try {
            $validated = $request->validate([
                'id_pengguna_nasabah' => [
                    'required',
                    'string',
                    'exists:nasabah,id_pengguna_nasabah',
                ],
                'items' => ['required', 'array', 'min:1'],
                'items.*.id_jenis_sampah' => [
                    'required',
                    'string',
                    'distinct',
                    'exists:jenis_sampah,id_jenis_sampah',
                ],
                'items.*.berat_gram' => [
                    'required',
                    'numeric',
                    'min:1',
                ],
            ]);

            $hasil = DB::transaction(function () use ($validated, $petugas) {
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

                    if (! $hargaSampah) {
                        throw new \Exception(
                            'Harga sampah untuk jenis ID '
                            .$item['id_jenis_sampah']
                            .' belum tersedia.'
                        );
                    }

                    // Input dari aplikasi menggunakan gram.
                    $beratGram = (float) $item['berat_gram'];

                    // Konversi gram menjadi kilogram untuk penyimpanan.
                    $berat = $beratGram / 1000;

                    $hargaPerGram = (float) $hargaSampah->harga_per_gram;

                    // Perhitungan nominal menggunakan gram.
                    $subtotal = round($beratGram * $hargaPerGram, 2);

                    $totalBerat += $berat;
                    $totalNilai += $subtotal;

                    if ($idHargaPertama === null) {
                        $idHargaPertama = $hargaSampah->id_harga;
                    }

                    $detailData[] = [
                        'id_jenis_sampah' => $item['id_jenis_sampah'],
                        'total_berat' => $berat,
                        'harga_per_gram' => $hargaPerGram,
                        'subtotal' => $subtotal,
                    ];
                }

                $totalNilai = round($totalNilai, 2);

                // Buat satu transaksi utama.
                $setoran = Setoran::create([
                    'id_pengguna_nasabah' => $validated['id_pengguna_nasabah'],
                    'id_pengguna_petugas' => $petugas->id_pengguna_petugas,
                    'id_harga' => $idHargaPertama,
                    'tgl_setoran' => now()->toDateString(),
                    'status' => 'approved',
                ]);

                // Simpan semua jenis sampah ke transaksi yang sama.
                foreach ($detailData as $item) {
                    DetailSetoran::create([
                        'id_setoran' => $setoran->id_setoran,
                        'id_jenis_sampah' => $item['id_jenis_sampah'],
                        'total_berat' => $item['total_berat'],
                        'harga_per_gram' => $item['harga_per_gram'],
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
                        'id_notifikasi' => (string) \Illuminate\Support\Str::ulid(),
                        'id_pengguna_nasabah' => $nasabah->id_pengguna_nasabah,
                        'judul' => 'Setoran Berhasil',
                        'pesan' => 'Setoran sampah berhasil dicatat sebanyak '
                            .count($detailData)
                            .' jenis dengan total nilai Rp'
                            .$nominalFormat
                            .'. Saldo Anda telah bertambah',
                        'tipe' => 'setoran',
                        'dibaca' => false,
                        'created_at' => $waktuSekarang,
                        'updated_at' => $waktuSekarang,
                    ],
                    [
                        'id_notifikasi' => (string) \Illuminate\Support\Str::ulid(),
                        'id_pengguna_nasabah' => $nasabah->id_pengguna_nasabah,
                        'judul' => 'Saldo Bertambah',
                        'pesan' => 'Saldo Anda bertambah sebesar Rp'
                            .$nominalFormat.'.',
                        'tipe' => 'saldo',
                        'dibaca' => false,
                        'created_at' => $waktuSekarang,
                        'updated_at' => $waktuSekarang,
                    ],
                ]);

                // Kirim notifikasi setoran kepada seluruh Petugas
                $semuaPetugas = Petugas::all();

                foreach ($semuaPetugas as $petugas) {
                    NotifikasiPetugas::create([
                        'id_pengguna_petugas' => $petugas->id_pengguna_petugas,
                        'judul' => 'Setoran Sampah Baru',
                        'pesan' => 'Nasabah ' . $nasabah->nama_lengkap .
                            ' telah melakukan setoran sampah sebanyak ' .
                            count($detailData) .
                            ' jenis dengan total berat ' .
                            number_format($totalBerat * 1000, 0, ',', '.') .
                            ' gram dan nilai Rp' .
                            number_format($totalNilai, 0, ',', '.') .
                            '.',
                        'tipe' => 'setoran',
                        'dibaca' => false,
                    ]);
                }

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

                    'id_setoran' => $hasil['setoran']->id_setoran,
                    'id_pengguna_nasabah' => $hasil['setoran']->id_pengguna_nasabah,
                    'id_pengguna_petugas' => $hasil['setoran']->id_pengguna_petugas,
                    'items' => array_map(function ($item) {
                        return [
                            'id_jenis_sampah' => $item['id_jenis_sampah'],
                            'total_berat' => (float) $item['total_berat'] * 1000,
                            'harga_per_gram' => (float) $item['harga_per_gram'],
                            'total_nilai' => (float) $item['subtotal'],
                        ];
                    }, $hasil['items']),

                    'jumlah_jenis_sampah' => count($hasil['items']),
                    'total_berat' => $hasil['total_berat'] * 1000,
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
                'id_pengguna_nasabah' => $request->input('id_pengguna_nasabah'),
            ]);

            // Error validasi tetap mengikuti respons Laravel.
            if ($e instanceof ValidationException) {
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

    // ============================================================
    // RIWAYAT SETORAN NASABAH
    // ============================================================

    public function riwayatNasabah(Request $request, $id)
    {
        $user = $request->user();
        $nasabah = $user?->nasabah;

        // Pastikan nasabah hanya dapat melihat riwayat miliknya sendiri.
        if (
            ! $nasabah ||
            (string) $nasabah->id_pengguna_nasabah !== (string) $id
        ) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses ke data ini.',
            ], 403);
        }

        $validated = $request->validate([
            'bulan' => ['nullable', 'integer', 'between:1,12'],
            'tahun' => ['nullable', 'integer', 'min:2000'],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $paginator = Setoran::with([
            'nasabah',
            'petugas',
            'detailSetoran.jenisSampah',
        ])
            ->where('id_pengguna_nasabah', $nasabah->id_pengguna_nasabah)
            ->when($validated['bulan'] ?? null, function ($query, $bulan) {
                $query->whereMonth('tgl_setoran', $bulan);
            })
            ->when($validated['tahun'] ?? null, function ($query, $tahun) {
                $query->whereYear('tgl_setoran', $tahun);
            })
            ->orderByDesc('tgl_setoran')
            ->orderByDesc('id_setoran')
            ->paginate(
                $validated['per_page'] ?? 20,
                ['*'],
                'page',
                $validated['page'] ?? 1
            );

        $data = $paginator->getCollection()->map(function ($item) {
            $detail = $item->detailSetoran;

            // Berat database dalam kilogram.
            $totalBerat = $detail->sum(
                fn ($d) => (float) $d->total_berat
            );

            $totalNilai = $detail->sum(
                fn ($d) => (float) $d->total_berat
                    * 1000
                    * (float) $d->harga_per_gram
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
                'nama_nasabah' => $item->nasabah?->nama_lengkap ?? '-',
                'nama_petugas' => $item->petugas?->nama_lengkap ?? '-',
                'nama_sampah' => $jenisSampah->implode(', '),

                'jenis_sampah' => $detail->map(fn ($d) => [
                    'id_jenis_sampah' => $d->id_jenis_sampah,
                    'nama_sampah' => $d->jenisSampah?->nama_sampah ?? '-',
                    'total_berat' => (float) $d->total_berat * 1000,
                    'harga_per_gram' => (float) $d->harga_per_gram,
                    'total_nilai' => (float) $d->total_berat
                        * 1000
                        * (float) $d->harga_per_gram,
                ])->values(),

                // Respons API menggunakan gram.
                'total_berat' => $totalBerat * 1000,

                'harga_per_gram' => $totalBerat > 0
                    ? $totalNilai / ($totalBerat * 1000)
                    : 0,

                'total_nilai' => $totalNilai,
                'tgl_setoran' => $item->tgl_setoran,
                'status' => $item->status,
            ];
        })->values();

        return response()->json([
            'data' => $data,
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'has_more_pages' => $paginator->hasMorePages(),
            ],
        ]);
    }
}
