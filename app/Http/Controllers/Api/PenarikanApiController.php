<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Nasabah;
use App\Models\Penarikan;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PenarikanApiController extends Controller
{
    /**
     * Menampilkan seluruh riwayat penarikan.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'bulan' => ['nullable', 'integer', 'between:1,12'],
            'tahun' => ['nullable', 'integer', 'digits:4'],
            'status' => ['nullable', 'string', 'max:50'],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:20'],
        ]);

        $query = Penarikan::with(['nasabah', 'petugas'])
            ->when($validated['bulan'] ?? null, fn ($query, $bulan) => $query->whereMonth('tgl_pengajuan', $bulan))
            ->when($validated['tahun'] ?? null, fn ($query, $tahun) => $query->whereYear('tgl_pengajuan', $tahun))
            ->when($validated['status'] ?? null, fn ($query, $status) => $query->whereRaw('LOWER(status) = ?', [strtolower($status)]))
            ->orderByDesc('tgl_pengajuan')
            ->orderByDesc('id_penarikan');

        $paginator = $query->paginate(
            $validated['per_page'] ?? 20,
            ['*'],
            'page',
            $validated['page'] ?? 1
        );

        $data = $paginator->getCollection()->map(function ($item) {
            return [
                'id_penarikan' => $item->id_penarikan,
                'id_pengguna_nasabah' => $item->id_pengguna_nasabah,
                'nama_nasabah' => $item->nasabah?->nama_lengkap ?? '-',
                'no_telepon' => $item->nasabah?->no_telepon ?? '-',
                'saldo' => (float) ($item->nasabah?->saldo ?? 0),
                'nominal' => (float) $item->nominal,
                'tgl_pengajuan' => $item->tgl_pengajuan?->format('Y-m-d'),
                'kode_penarikan' => $item->kode_penarikan,
                'kode_verifikasi' => $item->kode_verifikasi,
                'status' => $item->status,
                'id_petugas' => $item->id_petugas,
                'tanggal_verifikasi' => $item->tanggal_verifikasi?->toDateTimeString(),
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

    /**
     * Mencari pengajuan menggunakan kode verifikasi.
     */
    public function cari(Request $request)
    {
        $validated = $request->validate([
            'kode_verifikasi' => ['required', 'string'],
        ]);

        $penarikan = Penarikan::with('nasabah')
            ->where('kode_verifikasi', $validated['kode_verifikasi'])
            ->first();

        if (! $penarikan) {
            return response()->json([
                'message' => 'Pengajuan penarikan tidak ditemukan.',
            ], 404);
        }

        $nasabah = $penarikan->nasabah;
        $saldo = (float) ($nasabah?->saldo ?? 0);
        $nominal = (float) $penarikan->nominal;

        return response()->json([
            'data' => [
                'id_penarikan' => $penarikan->id_penarikan,
                'id_pengguna_nasabah' => $penarikan->id_pengguna_nasabah,
                'nama_nasabah' => $nasabah?->nama_lengkap ?? '-',
                'no_telepon' => $nasabah?->no_telepon ?? '-',
                'saldo' => $saldo,
                'nominal' => $nominal,
                'tgl_pengajuan' => $penarikan->tgl_pengajuan?->format('Y-m-d'),
                'kode_penarikan' => $penarikan->kode_penarikan,
                'kode_verifikasi' => $penarikan->kode_verifikasi,
                'status' => $penarikan->status,
                'saldo_cukup' => $saldo >= $nominal,
            ],
        ]);
    }

    /**
     * Menyetujui atau menolak pengajuan penarikan.
     */
    public function proses(Request $request, $id)
    {
        $petugas = $request->user()->petugas;

        if (! $petugas) {
            return response()->json([
                'message' => 'Profil petugas tidak ditemukan.',
            ], 403);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:Disetujui,Ditolak'],
        ]);

        try {
            $hasil = DB::transaction(function () use ($validated, $id, $petugas) {
                $penarikan = Penarikan::where('id_penarikan', $id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (strtolower($penarikan->status) !== 'pending') {
                    return [
                        'success' => false,
                        'status_code' => 422,
                        'message' => 'Pengajuan ini sudah diproses.',
                    ];
                }

                $nasabah = Nasabah::where(
                    'id_pengguna_nasabah',
                    $penarikan->id_pengguna_nasabah
                )->lockForUpdate()->first();

                if (! $nasabah) {
                    return [
                        'success' => false,
                        'status_code' => 404,
                        'message' => 'Data nasabah tidak ditemukan.',
                    ];
                }

                $nominal = (float) $penarikan->nominal;
                $saldo = (float) $nasabah->saldo;

                if (
                    $validated['status'] === 'Disetujui'
                    && $saldo < $nominal
                ) {
                    return [
                        'success' => false,
                        'status_code' => 422,
                        'message' => 'Saldo nasabah tidak mencukupi.',
                    ];
                }

                if ($validated['status'] === 'Disetujui') {
                    $nasabah->saldo = $saldo - $nominal;
                    $nasabah->save();
                }

                $penarikan->status = $validated['status'];
                $penarikan->id_petugas = $petugas->user_id;
                $penarikan->tanggal_verifikasi = now();
                $penarikan->save();

                $judulNotifikasi = $validated['status'] === 'Disetujui'
                    ? 'Penarikan sebesar Rp'
                    : 'Penarikan Ditolak';

                $pesanNotifikasi = $validated['status'] === 'Disetujui'
                    ? 'Penarikan sebesar Rp'
                        .number_format($nominal, 0, ',', '.')
                        .'telah disetujui petugas.'
                    : 'Pengajuan penarikan sebesar Rp'
                        .number_format($nominal, 0, ',', '.')
                        .'ditolak oleh petugas.';

                DB::table('notifikasi_nasabah')->insert([
                    'id_pengguna_nasabah' => $nasabah->id_pengguna_nasabah,
                    'judul' => $judulNotifikasi,
                    'pesan' => $pesanNotifikasi,
                    'tipe' => 'penarikan',
                    'dibaca' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                if ($validated['status'] === 'Disetujui') {
                    DB::table('notifikasi_nasabah')->insert([
                        'id_pengguna_nasabah' => $nasabah->id_pengguna_nasabah,
                        'judul' => 'Saldo Berkurang',
                        'pesan' => 'Saldo Anda telah berkurang sebesar Rp'
                            .number_format($nominal, 0, ',', '.')
                            .'karena penarikan disetujui.',
                        'tipe' => 'saldo',
                        'dibaca' => false,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                return [
                    'success' => true,
                    'status' => $penarikan->status,
                    'saldo_baru' => (float) $nasabah->saldo,
                    'id_penarikan' => $penarikan->id_penarikan,
                ];
            });

            if (! $hasil['success']) {
                return response()->json([
                    'message' => $hasil['message'],
                ], $hasil['status_code']);
            }

            return response()->json([
                'message' => $hasil['status'] === 'Disetujui'
                    ? 'Penarikan berhasil disetujui.'
                    : 'Pengajuan penarikan berhasil ditolak.',
                'data' => [
                    'id_penarikan' => $hasil['id_penarikan'],
                    'status' => $hasil['status'],
                    'saldo_baru' => $hasil['saldo_baru'],
                ],
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Pengajuan penarikan tidak ditemukan.',
            ], 404);
        }
    }

    /**
     * Nasabah mengajukan penarikan saldo.
     */
    public function storeNasabah(Request $request)
    {
        $validated = $request->validate([
            'id_pengguna_nasabah' => [
                'required',
                'integer',
                'exists:nasabah,id_pengguna_nasabah',
            ],
            'nominal' => [
                'required',
                'numeric',
                'min:1000',
            ],
        ]);

        $hasil = DB::transaction(function () use ($validated) {
            $nasabah = Nasabah::where(
                'id_pengguna_nasabah',
                $validated['id_pengguna_nasabah']
            )->lockForUpdate()->firstOrFail();

            $nominal = (float) $validated['nominal'];
            $saldo = (float) $nasabah->saldo;

            // Hitung pengajuan yang masih menunggu agar saldo
            // tidak diajukan untuk penarikan berkali-kali.
            $totalMenunggu = (float) Penarikan::where(
                'id_pengguna_nasabah',
                $nasabah->id_pengguna_nasabah
            )
                ->whereRaw('LOWER(status) = ?', ['pending'])
                ->sum('nominal');

            $saldoTersedia = $saldo - $totalMenunggu;

            if ($nominal > $saldoTersedia) {
                return [
                    'success' => false,
                    'message' => 'Saldo tersedia tidak mencukupi.',
                ];
            }

            // Buat kode pengajuan unik.
            do {
                $kodePenarikan = 'TRX-'.strtoupper(Str::random(10));
            } while (
                Penarikan::where('kode_penarikan', $kodePenarikan)->exists()
            );

            // Buat kode verifikasi enam digit.
            do {
                $kodeVerifikasi = (string) random_int(100000, 999999);
            } while (
                Penarikan::where('kode_verifikasi', $kodeVerifikasi)->exists()
            );

            $penarikan = Penarikan::create([
                'id_pengguna_nasabah' => $nasabah->id_pengguna_nasabah,
                'nominal' => $nominal,
                'tgl_pengajuan' => now()->toDateString(),
                'kode_penarikan' => $kodePenarikan,
                'kode_verifikasi' => $kodeVerifikasi,
                'status' => 'pending',
            ]);

            DB::table('notifikasi_nasabah')->insert([
                'id_pengguna_nasabah' => $nasabah->id_pengguna_nasabah,
                'judul' => 'Pengajuan Penarikan Berhasil',
                'pesan' => 'Pengajuan penarikan sebesar Rp'
                    .number_format($nominal, 0, ',', '.')
                    .' berhasil dibuat dan sedang menunggu verifikasi petugas.',
                'tipe' => 'penarikan',
                'dibaca' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return [
                'success' => true,
                'data' => [
                    'id_penarikan' => $penarikan->id_penarikan,
                    'nominal' => (float) $penarikan->nominal,
                    'tgl_pengajuan' => $penarikan->tgl_pengajuan->format('Y-m-d'),
                    'kode_penarikan' => $penarikan->kode_penarikan,
                    'kode_verifikasi' => $penarikan->kode_verifikasi,
                    'status' => $penarikan->status,
                    'saldo' => $saldo,
                    'saldo_tersedia' => $saldoTersedia - $nominal,
                ],
            ];
        });

        if (! $hasil['success']) {
            return response()->json([
                'message' => $hasil['message'],
            ], 422);
        }

        return response()->json([
            'message' => 'Pengajuan penarikan berhasil dibuat.',
            'data' => $hasil['data'],
        ], 201);
    }

    /**
     * Menampilkan riwayat penarikan milik satu nasabah.
     */
    public function riwayatNasabah($id)
    {
        $nasabah = Nasabah::findOrFail($id);

        $penarikan = Penarikan::where(
            'id_pengguna_nasabah',
            $nasabah->id_pengguna_nasabah
        )
            ->orderByDesc('tgl_pengajuan')
            ->orderByDesc('id_penarikan')
            ->get();

        return response()->json([
            'data' => $penarikan->map(function ($item) {
                return [
                    'id_penarikan' => $item->id_penarikan,
                    'nominal' => (float) $item->nominal,
                    'tgl_pengajuan' => $item->tgl_pengajuan->format('Y-m-d'),
                    'kode_penarikan' => $item->kode_penarikan,
                    'kode_verifikasi' => $item->kode_verifikasi,
                    'status' => $item->status,
                    'tanggal_verifikasi' => $item->tanggal_verifikasi?->toDateTimeString(),
                ];
            }),
        ]);
    }

    // ===== Membatalkan pengajuan penarikan oleh nasabah. =====
    public function batalkan($id, $idPenarikan)
    {
        try {
            $hasil = DB::transaction(function () use ($id, $idPenarikan) {
                // Kunci pengajuan agar tidak diproses bersamaan.
                $penarikan = Penarikan::where(
                    'id_penarikan',
                    $idPenarikan
                )
                    ->lockForUpdate()
                    ->first();

                if (! $penarikan) {
                    return [
                        'success' => false,
                        'status_code' => 404,
                        'message' => 'Pengajuan penarikan tidak ditemukan.',
                    ];
                }

                // Pastikan pengajuan milik nasabah yang meminta.
                if ((int) $penarikan->id_pengguna_nasabah !== (int) $id) {
                    return [
                        'success' => false,
                        'status_code' => 403,
                        'message' => 'Pengajuan ini bukan milik Anda.',
                    ];
                }

                // Hanya pengajuan pending yang boleh dibatalkan.
                if (strtolower(trim($penarikan->status)) !== 'pending') {
                    return [
                        'success' => false,
                        'status_code' => 422,
                        'message' => 'Hanya pengajuan yang menunggu verifikasi yang bisa dibatalkan.',
                    ];
                }

                $penarikan->status = 'Dibatalkan';
                $penarikan->tanggal_verifikasi = now();
                $penarikan->save();

                DB::table('notifikasi_nasabah')->insert([
                    'id_pengguna_nasabah' => $penarikan->id_pengguna_nasabah,
                    'judul' => 'Penarikan Dibatalkan',
                    'pesan' => 'Pengajuan penarikan sebesar Rp'
                        .number_format((float) $penarikan->nominal, 0, ',', '.')
                        .' berhasil dibatalkan.',
                    'tipe' => 'penarikan',
                    'dibaca' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                return [
                    'success' => true,
                    'message' => 'Pengajuan penarikan berhasil dibatalkan.',
                ];
            });

            if (! $hasil['success']) {
                return response()->json([
                    'message' => $hasil['message'],
                ], $hasil['status_code']);
            }

            return response()->json([
                'message' => $hasil['message'],
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan saat membatalkan pengajuan.',
            ], 500);
        }
    }
}
