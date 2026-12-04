<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Nasabah;
use App\Models\Notifikasi;
use App\Models\Penarikan;
use App\Services\KeuanganService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Models\NotifikasiPetugas;
use App\Models\Petugas;

class PenarikanApiController extends Controller
{
    /**
     * Menampilkan seluruh data penarikan untuk petugas/admin.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'bulan' => ['nullable', 'integer', 'between:1,12'],
            'tahun' => ['nullable', 'integer', 'digits:4'],
            'status' => ['nullable', 'string', 'max:50'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_akhir' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:20'],
        ]);

        $query = Penarikan::with(['nasabah', 'petugas'])
            ->when(
                $validated['bulan'] ?? null,
                fn ($query, $bulan) => $query->whereMonth('tgl_pengajuan', $bulan)
            )
            ->when(
                $validated['tahun'] ?? null,
                fn ($query, $tahun) => $query->whereYear('tgl_pengajuan', $tahun)
            )
            ->when(
                $validated['status'] ?? null,
                fn ($query, $status) => $query->whereRaw(
                    'LOWER(status) = ?',
                    [strtolower($status)]
                )
            )
            -> when(
                $validated['tanggal_mulai'] ?? null,
                fn ($query, $tanggal) => $query->whereDate(
                    'tanggal_verifikasi',
                    '>=',
                    $tanggal
                )
            )
            ->when(
                $validated['tanggal_akhir'] ?? null,
                fn ($query, $tanggal) => $query->whereDate(
                    'tanggal_verifikasi',
                    '<=',
                    $tanggal
                )
            )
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
     * Mencari pengajuan berdasarkan kode verifikasi.
     */
    public function cari(Request $request)
    {
        $validated = $request->validate([
            'kode_verifikasi' => ['required', 'string'],
        ]);

        $penarikan = Penarikan::with('nasabah')
            ->where('kode_verifikasi', $validated['kode_verifikasi'])
            ->first();

        if (!$penarikan) {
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
     * Petugas menyetujui atau menolak pengajuan.
     */
    public function proses(Request $request, $id)
    {
        $user = $request->user();

        if (!$user || strtolower($user->role) !== 'petugas') {
            return response()->json(['message' => 'Akses hanya untuk petugas.'], 403);
        }

        $petugas = $user->petugas;
        if (!$petugas) {
            return response()->json(['message' => 'Profil petugas tidak ditemukan.'], 403);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
            'kode_verifikasi' => ['required_if:status,approved', 'nullable', 'digits:6'],
        ]);

        try {
            $hasil = DB::transaction(function () use ($validated, $id, $petugas) {
                $penarikan = Penarikan::where('id_penarikan', $id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (strtolower(trim($penarikan->status)) !== 'pending') {
                    return ['success' => false, 'status_code' => 422, 'message' => 'Pengajuan ini sudah diproses.'];
                }

                $nasabah = Nasabah::where('id_pengguna_nasabah', $penarikan->id_pengguna_nasabah)
                    ->lockForUpdate()
                    ->first();

                if (!$nasabah) {
                    return ['success' => false, 'status_code' => 404, 'message' => 'Data nasabah tidak ditemukan.'];
                }

                $disetujui = $validated['status'] === 'approved';
                $nominal = (float) $penarikan->nominal;

                if ($disetujui) {
                    if (!hash_equals((string) $penarikan->kode_verifikasi, (string) $validated['kode_verifikasi'])) {
                        return ['success' => false, 'status_code' => 422, 'message' => 'Kode verifikasi salah.'];
                    }

                    if ((float) $nasabah->saldo < $nominal) {
                        return ['success' => false, 'status_code' => 422, 'message' => 'Saldo nasabah tidak mencukupi.'];
                    }

                    KeuanganService::catat([
                        'jenis_transaksi' => 'pengeluaran',
                        'kategori' => 'penarikan_nasabah',
                        'nominal' => $nominal,
                        'tanggal_transaksi' => today(),
                        'keterangan' => 'Pembayaran penarikan saldo - ' . ($nasabah->nama_lengkap ?? 'Nasabah'),
                        'id_user' => $petugas->user_id,
                        'id_penarikan' => $penarikan->id_penarikan,
                    ]);

                    $nasabah->saldo = (float) $nasabah->saldo - $nominal;
                    $nasabah->save();
                }

                $penarikan->status = $validated['status'];
                $penarikan->id_petugas = $petugas->user_id;
                $penarikan->tanggal_verifikasi = now();
                $penarikan->save();

                Notifikasi::create([
                    'id_pengguna_nasabah' => $nasabah->id_pengguna_nasabah,
                    'judul' => $disetujui ? 'Penarikan Berhasil' : 'Penarikan Ditolak',
                    'pesan' => $disetujui
                        ? 'Penarikan sebesar Rp' . number_format($nominal, 0, ',', '.') . ' telah dibayarkan oleh petugas.'
                        : 'Pengajuan penarikan sebesar Rp' . number_format($nominal, 0, ',', '.') . ' ditolak oleh petugas.',
                    'tipe' => 'penarikan',
                    'dibaca' => false,
                ]);

                if ($disetujui) {
                    Notifikasi::create([
                        'id_pengguna_nasabah' => $nasabah->id_pengguna_nasabah,
                        'judul' => 'Saldo Berkurang',
                        'pesan' => 'Saldo Anda telah berkurang sebesar Rp' . number_format($nominal, 0, ',', '.') . ' karena penarikan berhasil dibayarkan.',
                        'tipe' => 'saldo',
                        'dibaca' => false,
                    ]);
                }

                return [
                    'success' => true,
                    'status' => $penarikan->status,
                    'saldo_baru' => (float) $nasabah->saldo,
                    'id_penarikan' => $penarikan->id_penarikan,
                    'kas_baru' => (float) DB::table('saldo_kas')->where('id', 1)->value('saldo_terkini'),
                ];
            });

            if (!$hasil['success']) {
                return response()->json(['message' => $hasil['message']], $hasil['status_code']);
            }

            return response()->json([
                'message' => $hasil['status'] === 'approved'
                    ? 'Penarikan berhasil diverifikasi dan dicatat sebagai pengeluaran kas.'
                    : 'Pengajuan penarikan berhasil ditolak.',
                'data' => [
                    'id_penarikan' => $hasil['id_penarikan'],
                    'status' => $hasil['status'],
                    'saldo_baru' => $hasil['saldo_baru'],
                    'kas_baru' => $hasil['kas_baru'],
                ],
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Pengajuan penarikan tidak ditemukan.'], 404);
        }
    }

    /**
     * Nasabah mengajukan penarikan saldo.
     */
    public function storeNasabah(Request $request)
    {
        $user = $request->user();

        if (!$user || strtolower($user->role) !== 'nasabah') {
            return response()->json([
                'message' => 'Akses hanya untuk nasabah.',
            ], 403);
        }

        $nasabahLogin = $user->nasabah;

        if (!$nasabahLogin) {
            return response()->json([
                'message' => 'Profil nasabah tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'nominal' => ['required', 'numeric', 'min:1000'],
        ]);

        $hasil = DB::transaction(function () use (
            $validated,
            $nasabahLogin
        ) {
            $nasabah = Nasabah::where(
                'id_pengguna_nasabah',
                $nasabahLogin->id_pengguna_nasabah
            )->lockForUpdate()->firstOrFail();

            $nominal = (float) $validated['nominal'];
            $saldo = (float) $nasabah->saldo;

            $totalMenunggu = (float) Penarikan::where(
                'id_pengguna_nasabah',
                $nasabah->id_pengguna_nasabah
            )
                ->whereRaw("LOWER(TRIM(status)) = ?", ['pending'])
                ->sum('nominal');

            $saldoTersedia = $saldo - $totalMenunggu;

            if ($nominal > $saldoTersedia) {
                return [
                    'success' => false,
                    'message' => 'Saldo tersedia tidak mencukupi.',
                ];
            }

            do {
                $kodePenarikan = 'TRX-' . strtoupper(Str::random(10));
            } while (
                Penarikan::where('kode_penarikan', $kodePenarikan)->exists()
            );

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

            Notifikasi::create([
                'id_pengguna_nasabah' => $nasabah->id_pengguna_nasabah,
                'judul' => 'Pengajuan Penarikan Berhasil',
                'pesan' => 'Pengajuan penarikan sebesar Rp'
                    . number_format($nominal, 0, ',', '.')
                    . ' berhasil dibuat dan sedang menunggu verifikasi petugas.',
                'tipe' => 'penarikan',
                'dibaca' => false,
            ]);

            // Kirim notifikasi kepada seluruh Petugas
            $semuaPetugas = Petugas::all();

            foreach ($semuaPetugas as $petugas) {
                NotifikasiPetugas::create([
                    'id_pengguna_petugas' => $petugas->id_pengguna_petugas,
                    'judul' => 'Pengajuan Penarikan Baru',
                    'pesan' => 'Nasabah ' . $nasabah->nama_lengkap .
                        ' mengajukan penarikan saldo sebesar Rp' .
                        number_format($penarikan->nominal, 0, ',', '.') .
                        '. Silakan periksa pengajuan tersebut.',
                    'tipe' => 'pengajuan_penarikan',
                    'dibaca' => false,
                ]);
            }

            return [
                'success' => true,
                'data' => [
                    'id_penarikan' => $penarikan->id_penarikan,
                    'nominal' => (float) $penarikan->nominal,
                    'tgl_pengajuan' => $penarikan->tgl_pengajuan?->format('Y-m-d'),
                    'kode_penarikan' => $penarikan->kode_penarikan,
                    'kode_verifikasi' => $penarikan->kode_verifikasi,
                    'status' => $penarikan->status,
                    'saldo' => $saldo,
                    'saldo_tersedia' => $saldoTersedia - $nominal,
                ],
            ];
        });

        if (!$hasil['success']) {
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
     * Menampilkan riwayat penarikan milik nasabah yang login.
     */

    public function riwayatNasabah(Request $request, $id)
    {
        $user = $request->user();

        if (!$user || strtolower($user->role) !== 'nasabah') {
            return response()->json([
                'message' => 'Akses hanya untuk nasabah.',
            ], 403);
        }

        $nasabah = $user->nasabah;

        if (
            !$nasabah ||
            (string) $nasabah->id_pengguna_nasabah !== (string) $id
        ) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses ke riwayat penarikan ini.',
            ], 403);
        }

        // Hitung saldo tertahan dari SEMUA pengajuan pending.
        // Tidak terpengaruh halaman riwayat yang sedang dibuka.
        $saldoTertahan = Penarikan::where(
            'id_pengguna_nasabah',
            $nasabah->id_pengguna_nasabah
        )
            ->where('status', 'pending')
            ->sum('nominal');

        // Ambil riwayat dengan pagination 10 data per halaman.
        $penarikan = Penarikan::where(
            'id_pengguna_nasabah',
            $nasabah->id_pengguna_nasabah
        )
            ->orderByDesc('tgl_pengajuan')
            ->orderByDesc('id_penarikan')
            ->paginate(10);

        $data = $penarikan->getCollection()->map(function ($item) {
            return [
                'id_penarikan' => $item->id_penarikan,
                'nominal' => (float) $item->nominal,
                'tgl_pengajuan' => $item->tgl_pengajuan?->format('Y-m-d'),
                'kode_penarikan' => $item->kode_penarikan,
                'kode_verifikasi' => $item->kode_verifikasi,
                'status' => $item->status,
                'tanggal_verifikasi' => $item->tanggal_verifikasi?->toDateTimeString(),
            ];
        })->values();

        return response()->json([
            'data' => $data,
            'saldo_tertahan' => (float) $saldoTertahan,
            'meta' => [
                'current_page' => $penarikan->currentPage(),
                'last_page' => $penarikan->lastPage(),
                'per_page' => $penarikan->perPage(),
                'total' => $penarikan->total(),
            ],
        ]);
    }

    // EDIT NOMINAL
    public function updateNasabah(Request $request, $id, $idPenarikan)
    {
        $user = $request->user();

        if (!$user || strtolower($user->role) !== 'nasabah') {
            return response()->json([
                'message' => 'Akses hanya untuk nasabah.',
            ], 403);
        }

        $nasabahLogin = $user->nasabah;

        if (
            !$nasabahLogin ||
            (string) $nasabahLogin->id_pengguna_nasabah !== (string) $id
        ) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses ke data ini.',
            ], 403);
        }

        $validated = $request->validate([
            'nominal' => ['required', 'numeric', 'min:1000'],
        ]);

        try {
            $hasil = DB::transaction(function () use (
                $nasabahLogin,
                $idPenarikan,
                $validated
            ) {
                $nasabah = Nasabah::where(
                    'id_pengguna_nasabah',
                    $nasabahLogin->id_pengguna_nasabah
                )->lockForUpdate()->first();

                if (!$nasabah) {
                    return [
                        'success' => false,
                        'status_code' => 404,
                        'message' => 'Data nasabah tidak ditemukan.',
                    ];
                }

                $penarikan = Penarikan::where(
                    'id_penarikan',
                    $idPenarikan
                )
                    ->lockForUpdate()
                    ->first();

                if (!$penarikan) {
                    return [
                        'success' => false,
                        'status_code' => 404,
                        'message' => 'Pengajuan penarikan tidak ditemukan.',
                    ];
                }

                if (
                    (string) $penarikan->id_pengguna_nasabah !==
                    (string) $nasabah->id_pengguna_nasabah
                ) {
                    return [
                        'success' => false,
                        'status_code' => 403,
                        'message' => 'Pengajuan ini bukan milik Anda.',
                    ];
                }

                if (strtolower(trim($penarikan->status)) !== 'pending') {
                    return [
                        'success' => false,
                        'status_code' => 422,
                        'message' => 'Hanya pengajuan yang menunggu verifikasi yang bisa diedit.',
                    ];
                }

                $nominalBaru = (float) $validated['nominal'];
                $saldo = (float) $nasabah->saldo;

                // Total pengajuan pending lainnya, tanpa pengajuan yang diedit.
                $totalMenungguLainnya = (float) Penarikan::where(
                    'id_pengguna_nasabah',
                    $nasabah->id_pengguna_nasabah
                )
                    ->whereRaw('LOWER(TRIM(status)) = ?', ['pending'])
                    ->where('id_penarikan', '!=', $penarikan->id_penarikan)
                    ->sum('nominal');

                $saldoTersedia = $saldo - $totalMenungguLainnya;

                if ($nominalBaru > $saldoTersedia) {
                    return [
                        'success' => false,
                        'status_code' => 422,
                        'message' => 'Saldo tersedia tidak mencukupi.',
                    ];
                }

                $penarikan->nominal = $nominalBaru;
                $penarikan->save();

                return [
                    'success' => true,
                    'data' => [
                        'id_penarikan' => $penarikan->id_penarikan,
                        'nominal' => (float) $penarikan->nominal,
                        'status' => $penarikan->status,
                        'saldo' => $saldo,
                        'saldo_tersedia' => $saldoTersedia - $nominalBaru,
                    ],
                ];
            });

            if (!$hasil['success']) {
                return response()->json([
                    'message' => $hasil['message'],
                ], $hasil['status_code']);
            }

            return response()->json([
                'message' => 'Nominal penarikan berhasil diubah.',
                'data' => $hasil['data'],
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan saat mengubah nominal penarikan.',
            ], 500);
        }
    }


    /**
     * Nasabah membatalkan pengajuan yang masih pending.
     */
    public function batalkan(Request $request, $id, $idPenarikan)
    {
        $user = $request->user();

        if (!$user || strtolower($user->role) !== 'nasabah') {
            return response()->json([
                'message' => 'Akses hanya untuk nasabah.',
            ], 403);
        }

        $nasabahLogin = $user->nasabah;

        if (
            !$nasabahLogin ||
            (string) $nasabahLogin->id_pengguna_nasabah !== (string) $id
        ) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses ke data ini.',
            ], 403);
        }

        try {
            $hasil = DB::transaction(function () use (
                $nasabahLogin,
                $idPenarikan
            ) {
                $penarikan = Penarikan::where(
                    'id_penarikan',
                    $idPenarikan
                )
                    ->lockForUpdate()
                    ->first();

                if (!$penarikan) {
                    return [
                        'success' => false,
                        'status_code' => 404,
                        'message' => 'Pengajuan penarikan tidak ditemukan.',
                    ];
                }

                if (
                    (string) $penarikan->id_pengguna_nasabah !==
                    (string) $nasabahLogin->id_pengguna_nasabah
                ) {
                    return [
                        'success' => false,
                        'status_code' => 403,
                        'message' => 'Pengajuan ini bukan milik Anda.',
                    ];
                }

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

                DB::table('notifikasi_nasabah')
                    ->where('id_pengguna_nasabah', $nasabahLogin->id_pengguna_nasabah)
                    ->where('judul', 'Pengajuan Penarikan Berhasil')
                    ->where('tipe', 'penarikan')
                    ->where('dibaca', 0)
                    ->where('pesan', 'Pengajuan Penarikan Sebesar Rp'
                        . number_format((float) $penarikan->nominal, 0, ',', '.')
                        . ' berhasil dibuat dan sedang menunggu verifikasi petugas.')
                    ->delete();

                Notifikasi::create([
                    'id_pengguna_nasabah' => $nasabahLogin->id_pengguna_nasabah,
                    'judul' => 'Penarikan Dibatalkan',
                    'pesan' => 'Pengajuan penarikan sebesar Rp'
                        . number_format((float) $penarikan->nominal, 0, ',', '.')
                        . ' berhasil dibatalkan.',
                    'tipe' => 'penarikan',
                    'dibaca' => false,
                ]);

                return [
                    'success' => true,
                    'message' => 'Pengajuan penarikan berhasil dibatalkan.',
                ];
            });

            if (!$hasil['success']) {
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
