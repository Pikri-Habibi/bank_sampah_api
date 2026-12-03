<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\DetailSetoran;
use App\Models\HargaSampah;
use App\Models\JenisSampah;
use App\Models\Nasabah;
use App\Models\Notifikasi;
use App\Models\Penarikan;
use App\Models\Setoran;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Exports\RekapSetoranNasabahExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RekapPenarikanExport;
use App\Exports\RekapSemuaTransaksiExport;

class PetugasSetoranController extends Controller
{
    protected function getActiveHarga(int|string $idJenisSampah): ?HargaSampah
    {
        return HargaSampah::where('id_jenis_sampah', $idJenisSampah)
            ->where(function ($query) {
                $query->where('status', true)
                    ->orWhere('status', 1)
                    ->orWhere('status', 'aktif')
                    ->orWhere('status', 'active');
            })
            ->latest('tanggal_berlaku')
            ->first();
    }

    public function nasabah()
    {
        $user = Auth::user();

        if (! $user || $user->role !== 'petugas') {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak.',
            ], 403);
        }

        $nasabahList = Nasabah::with('user')
            ->orderBy('id_pengguna_nasabah')
            ->get()
            ->map(function ($nasabah) {
                return [
                    'id_pengguna_nasabah' => $nasabah->id_pengguna_nasabah,
                    'nama_lengkap' => $nasabah->nama_lengkap
                        ?? $nasabah->user?->name
                        ?? '-',
                    'email' => $nasabah->user?->email ?? '-',
                    'saldo' => (float) ($nasabah->saldo ?? 0),
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $nasabahList,
        ]);
    }

    public function create()
    {
        $user = Auth::user();

        if (! $user || $user->role !== 'petugas') {
            abort(403, 'Akses ditolak.');
        }

        $nasabahList = Nasabah::with('user')->get();

        $jenisSampah = JenisSampah::with(['harga' => function ($query) {
            $query->where('status', 1)
                ->latest('tanggal_berlaku');
        }])
            ->where('status', 1)
            ->get();

        return view('petugas.setoran.create', compact('nasabahList', 'jenisSampah'));
    }

    public function preview(Request $request)
    {
        $request->validate([
            'id_pengguna_nasabah' => 'required|exists:nasabah,id_pengguna_nasabah',
            'id_jenis_sampah' => 'required|exists:jenis_sampah,id_jenis_sampah',
            'berat_gram' => 'required|numeric|min:1',
        ]);

        $harga = $this->getActiveHarga($request->id_jenis_sampah);

        if (! $harga) {
            return back()->withErrors(['id_jenis_sampah' => 'Harga sampah belum tersedia untuk jenis ini.']);
        }

        $nasabah = Nasabah::findOrFail($request->id_pengguna_nasabah);
        $beratGram = (float) $request->berat_gram;

        $total = $beratGram * (float) $harga->harga_per_gram;

        return view('petugas.setoran.preview', [
            'nasabah' => $nasabah,
            'harga' => $harga,
            'total' => $total,
        ]);
    }

    public function history(Request $request)
    {
        $user = Auth::user();

        $role = strtolower(trim((string) ($user?->role ?? '')));

        if (! in_array($role, ['admin', 'superadmin', 'petugas'], true)) {
            abort(403, 'Akses ditolak.');
        }

        $request->validate([
            'tanggal_mulai' => ['nullable', 'date_format:Y-m-d'],
            'tanggal_akhir' => [
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:tanggal_mulai',
            ],
        ]);

        $setoran = Setoran::with(['nasabah.user', 'petugas.user', 'detailSetoran.jenisSampah'])
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($item) {
                $details = $item->detailSetoran ?? collect();

                return [
                    'id' => $item->id_setoran,
                    'jenis_transaksi' => 'Setoran',
                    'nasabah' => $item->nasabah?->nama_lengkap ?? $item->nasabah?->user?->name ?? '-',
                    'petugas' => $item->petugas?->nama_lengkap ?? $item->petugas?->user?->name ?? '-',

                    // Rincian setiap jenis sampah
                    'detail_sampah' => $details->map(function ($detail) {
                        return [
                            'nama_sampah' => $detail->jenisSampah?->nama_sampah ?? '-',
                            'berat' => (float) $detail->total_berat * 1000,
                            'harga_per_gram' => (float) $detail->harga_per_gram,
                            'nominal' => (float) $detail->total_berat
                                * 1000
                                * (float) $detail->harga_per_gram,
                        ];
                    })->values(),

                    'jenis_sampah' => $details->pluck('jenisSampah.nama_sampah')->filter()->implode(', ') ?: '-',
                    'berat' => $details->sum('total_berat') * 1000,
                    'nominal' => $details->sum(
                        fn ($detail) => (float) $detail->total_berat
                            * 1000
                            * (float) $detail->harga_per_gram
                    ),
                    'waktu' => Carbon::parse($item->created_at ?? $item->tgl_setoran ?? now()),
                    'status' => ucfirst($item->status ?? 'approved'),
                ];
            });

        $penarikan = Penarikan::with(['nasabah.user', 'petugas'])
            ->where('status', 'approved')
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id_penarikan,
                    'jenis_transaksi' => 'Penarikan',
                    'nasabah' => $item->nasabah?->nama_lengkap ?? $item->nasabah?->user?->name ?? '-',
                    'petugas' => $item->petugas?->name ?? '-',
                    'detail_sampah' => collect(),
                    'jenis_sampah' => '-',
                    'berat' => '-',
                    'nominal' => (float) $item->nominal,
                    'waktu' => Carbon::parse($item->created_at ?? $item->tgl_pengajuan ?? now()),
                    'status' => ucfirst($item->status ?? 'pending'),
                ];
            });

            $transactions = $setoran->concat($penarikan)
                ->sortByDesc(fn ($item) => $item['waktu'])
                ->filter(function ($item) use ($request) {

                    // Filter berdasarkan nama nasabah
                    if ($request->filled('nama_nasabah')) {
                        if (!str_contains(
                            mb_strtolower($item['nasabah']),
                            mb_strtolower(trim($request->nama_nasabah))
                        )) {
                            return false;
                        }
                    }

                    // Filter berdasarkan nama petugas
                    if ($request->filled('nama_petugas')) {
                        if (!str_contains(
                            mb_strtolower($item['petugas']),
                            mb_strtolower(trim($request->nama_petugas))
                        )) {
                            return false;
                        }
                    }

                    // Filter berdasarkan rentang tanggal lengkap
                    if ($request->filled('tanggal_mulai')) {
                        $tanggalMulai = Carbon::parse($request->tanggal_mulai)->startOfDay();

                        if ($item['waktu']->lt($tanggalMulai)) {
                            return false;
                        }
                    }

                    if ($request->filled('tanggal_akhir')) {
                        $tanggalAkhir = Carbon::parse($request->tanggal_akhir)->endOfDay();

                        if ($item['waktu']->gt($tanggalAkhir)) {
                            return false;
                        }
                    }

                    // Filter berdasarkan jenis transaksi
                    if ($request->filled('jenis_transaksi')) {
                        if (strtolower($item['jenis_transaksi']) !==
                            strtolower($request->jenis_transaksi)) {
                            return false;
                        }
                    }

                    return true;
                })
                ->values();

                // Pagination setelah setoran dan penarikan digabung
                $perPage = 10;
                $currentPage = $request->integer('page', 1);

                $transactions = new LengthAwarePaginator(
                    $transactions->forPage($currentPage, $perPage),
                    $transactions->count(),
                    $perPage,
                    $currentPage,
                    [
                        'path' => $request->url(),
                        'query' => $request->query(),
                    ]
                );

        $role = strtolower((string) $user->role);

        $view = in_array($role, ['admin', 'superadmin'], true)
            ? 'admin.transaksi.history'
            : 'petugas.transaksi.history';

        return view($view, compact('transactions'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        if (! $user || $user->role !== 'petugas') {
            abort(403, 'Akses ditolak.');
        }

        $legacySingleItem = $request->filled('id_jenis_sampah')
            && $request->filled('berat_gram');

        $items = $request->input('items', []);

        if (empty($items) && $legacySingleItem) {
            $items = [[
                'id_jenis_sampah' => $request->id_jenis_sampah,
                'berat_gram' => $request->berat_gram,
            ]];
        }

        $request->merge(['items' => $items]);

        $request->validate([
            'id_pengguna_nasabah' => 'required|exists:nasabah,id_pengguna_nasabah',
            'items' => 'required|array|min:1',
            'items.*.id_jenis_sampah' => 'required|distinct|exists:jenis_sampah,id_jenis_sampah',
            'items.*.berat_gram' => 'required|numeric|min:1|max:100000',
        ], [
            'items.*.id_jenis_sampah.distinct' => 'Jenis sampah yang sama tidak boleh dipilih lebih dari satu kali dalam satu setoran.',
            'items.*.berat_gram.max' => 'Berat sampah maksimal adalah 100.000 gram (100 kg) per jenis sampah.',
        ]);

        $petugas = $user->petugas;

        if (! $petugas) {
            abort(403, 'Akun ini belum terdaftar sebagai petugas.');
        }

        DB::transaction(function () use ($request, $petugas) {
            $setoran = Setoran::create([
                'id_pengguna_nasabah' => $request->id_pengguna_nasabah,
                'id_pengguna_petugas' => $petugas->id_pengguna_petugas,
                'tgl_setoran' => now()->toDateString(),
                'status' => 'approved',
            ]);

            $totalSaldo = 0;

            foreach ($request->items as $detail) {
                $jenisSampah = JenisSampah::where('id_jenis_sampah', $detail['id_jenis_sampah'])
                    ->where(function ($query) {
                        $query->where('status', true)
                            ->orWhere('status', 1)
                            ->orWhere('status', 'aktif')
                            ->orWhere('status', 'active');
                    })
                    ->first();

                if (! $jenisSampah) {
                    throw new \Exception('Jenis sampah tidak aktif atau tidak ditemukan.');
                }

                $harga = $this->getActiveHarga($detail['id_jenis_sampah']);

                if (! $harga) {
                    throw new \Exception('Harga sampah belum tersedia untuk salah satu jenis sampah.');
                }

                // Input berat menggunakan gram.
                $beratGram = (float) $detail['berat_gram'];

                $beratKg = $beratGram / 1000;

                $subtotal = $beratGram * (float) $harga->harga_per_gram;

                // Simpan berat dalam kilogram ke database.
                DetailSetoran::create([
                    'id_setoran' => $setoran->id_setoran,
                    'id_jenis_sampah' => $detail['id_jenis_sampah'],
                    'total_berat' => $beratKg,
                    'harga_per_gram' => $harga->harga_per_gram,
                ]);

                $totalSaldo += $subtotal;
            }

            $nasabah = Nasabah::findOrFail($request->id_pengguna_nasabah);
            $nasabah->saldo = (float) ($nasabah->saldo ?? 0) + $totalSaldo;
            $nasabah->save();

            Notifikasi::create([
                'id_pengguna_nasabah' => $nasabah->id_pengguna_nasabah,
                'judul' => 'Setoran Berhasil',
                'pesan' => 'Setoran sampah berhasil dicatat. Saldo bertambah sebesar Rp ' . number_format($totalSaldo, 0, ',', '.'),
                'tipe' => 'setoran',
                'dibaca' => false,
            ]);
        });

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Setoran berhasil diproses dan saldo nasabah bertambah.',
            ], 201);
        }

        return redirect()
            ->route('petugas.dashboard')
            ->with('success', 'Setoran berhasil diproses dan saldo nasabah bertambah.');
    }

    public function exportRekapSetoran(Request $request)
    {
        $user = Auth::user();
        $role = strtolower(trim((string) ($user?->role ?? '')));

        if (! in_array($role, ['admin', 'superadmin', 'petugas'], true)) {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'nama_nasabah' => ['nullable', 'string', 'max:255'],
            'nama_petugas' => ['nullable', 'string', 'max:255'],
            'tanggal_mulai' => ['nullable', 'date_format:Y-m-d'],
            'tanggal_akhir' => [
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:tanggal_mulai',
            ],
            'jenis_transaksi' => ['nullable', 'in:Setoran,Penarikan'],
        ]);

        $namaNasabah = $validated['nama_nasabah'] ?? null;
        $namaPetugas = $validated['nama_petugas'] ?? null;
        $tanggalMulai = $validated['tanggal_mulai'] ?? null;
        $tanggalAkhir = $validated['tanggal_akhir'] ?? null;
        $jenisTransaksi = $validated['jenis_transaksi'] ?? null;

        // Export penarikan
        if ($jenisTransaksi === 'Penarikan') {
            return Excel::download(
                new RekapPenarikanExport(
                    $namaNasabah,
                    $tanggalMulai,
                    $tanggalAkhir,
                    $namaPetugas
                ),
                'Rekap_Penarikan_SIRAYA_' . now()->format('Ymd_His') . '.xlsx'
            );
        }

        // Export setoran
        if ($jenisTransaksi === 'Setoran') {
            return Excel::download(
                new RekapSetoranNasabahExport(
                    $tanggalMulai,
                    $tanggalAkhir,
                    $namaNasabah,
                    $namaPetugas
                ),
                'Rekap_Setoran_SIRAYA_' . now()->format('Ymd_His') . '.xlsx'
            );
        }

        // Export semua transaksi
        return Excel::download(
            new RekapSemuaTransaksiExport(
                $namaNasabah,
                $tanggalMulai,
                $tanggalAkhir,
                $namaPetugas
            ),
            'Rekap_Semua_Transaksi_SIRAYA_' . now()->format('Ymd_His') . '.xlsx'
        );
    }

    public function historyApi(Request $request)
    {
        $user = Auth::user();

        $role = strtolower(trim((string) ($user?->role ?? '')));

        if (! in_array($role, ['admin', 'superadmin'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak.',
            ], 403);
        }

        $request->validate([
            'tanggal_mulai' => ['nullable', 'date_format:Y-m-d'],
            'tanggal_akhir' => [
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:tanggal_mulai',
            ],
            'nama_nasabah' => ['nullable', 'string'],
            'nama_petugas' => ['nullable', 'string'],
            'jenis_transaksi' => ['nullable', 'in:Setoran,Penarikan'],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $setoran = Setoran::with([
            'nasabah.user',
            'petugas.user',
            'detailSetoran.jenisSampah',
        ])
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($item) {
                $details = $item->detailSetoran ?? collect();

                return [
                    'id' => $item->id_setoran,
                    'jenis_transaksi' => 'Setoran',
                    'nasabah' => $item->nasabah?->nama_lengkap
                        ?? $item->nasabah?->user?->name
                        ?? '-',
                    'petugas' => $item->petugas?->nama_lengkap
                        ?? $item->petugas?->user?->name
                        ?? '-',
                    'detail_sampah' => $details->map(function ($detail) {
                        return [
                            'nama_sampah' => $detail->jenisSampah?->nama_sampah ?? '-',
                            'berat' => (float) $detail->total_berat * 1000,
                            'harga_per_gram' => (float) $detail->harga_per_gram,
                            'nominal' => (float) $detail->total_berat
                                * 1000
                                * (float) $detail->harga_per_gram,
                        ];
                    })->values(),
                    'jenis_sampah' => $details
                        ->pluck('jenisSampah.nama_sampah')
                        ->filter()
                        ->implode(', ') ?: '-',
                    'berat' => (float) $details->sum('total_berat') * 1000,
                    'nominal' => (float) $details->sum(
                        fn ($detail) =>
                            (float) $detail->total_berat
                            * 1000
                            * (float) $detail->harga_per_gram
                    ),
                    'waktu' => Carbon::parse(
                        $item->created_at ?? $item->tgl_setoran ?? now()
                    )->toIso8601String(),
                    'status' => ucfirst($item->status ?? 'approved'),
                ];
            });

        $penarikan = Penarikan::with(['nasabah.user', 'petugas'])
            ->where('status', 'approved')
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id_penarikan,
                    'jenis_transaksi' => 'Penarikan',
                    'nasabah' => $item->nasabah?->nama_lengkap
                        ?? $item->nasabah?->user?->name
                        ?? '-',
                    'petugas' => $item->petugas?->name ?? '-',
                    'detail_sampah' => [],
                    'jenis_sampah' => '-',
                    'berat' => null,
                    'nominal' => (float) $item->nominal,
                    'waktu' => Carbon::parse(
                        $item->created_at ?? $item->tgl_pengajuan ?? now()
                    )->toIso8601String(),
                    'status' => ucfirst($item->status ?? 'pending'),
                ];
            });

        $transactions = $setoran->concat($penarikan)
            ->sortByDesc('waktu')
            ->filter(function ($item) use ($request) {
                if ($request->filled('nama_nasabah')) {
                    if (!str_contains(
                        mb_strtolower($item['nasabah']),
                        mb_strtolower(trim($request->nama_nasabah))
                    )) {
                        return false;
                    }
                }

                if ($request->filled('nama_petugas')) {
                    if (!str_contains(
                        mb_strtolower($item['petugas']),
                        mb_strtolower(trim($request->nama_petugas))
                    )) {
                        return false;
                    }
                }

                if ($request->filled('tanggal_mulai')) {
                    $mulai = Carbon::parse($request->tanggal_mulai)->startOfDay();

                    if (Carbon::parse($item['waktu'])->lt($mulai)) {
                        return false;
                    }
                }

                if ($request->filled('tanggal_akhir')) {
                    $akhir = Carbon::parse($request->tanggal_akhir)->endOfDay();

                    if (Carbon::parse($item['waktu'])->gt($akhir)) {
                        return false;
                    }
                }

                if ($request->filled('jenis_transaksi')) {
                    if (strtolower($item['jenis_transaksi']) !==
                        strtolower($request->jenis_transaksi)) {
                        return false;
                    }
                }

                return true;
            })
            ->values();

        $perPage = $request->integer('per_page', 10);
        $currentPage = $request->integer('page', 1);

        $paginator = new LengthAwarePaginator(
            $transactions->forPage($currentPage, $perPage)->values(),
            $transactions->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return response()->json([
            'success' => true,
            'data' => $paginator->items(),
            'current_page' => $paginator->currentPage(),
            'last_page' => $paginator->lastPage(),
            'per_page' => $paginator->perPage(),
            'total' => $paginator->total(),
        ]);
    }
}
