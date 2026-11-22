<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DetailPenjualanInduk;
use App\Models\JenisSampah;
use App\Models\TransaksiKeuangan;
use App\Services\KeuanganService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class AdminKeuanganApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'jenis_transaksi' => ['nullable', 'in:pemasukan,pengeluaran'],
            'kategori' => [
                'nullable',
                'in:saldo_awal,tambahan_modal,penjualan_induk,operasional,lainnya',
            ],
            'tanggal_dari' => ['nullable', 'date'],
            'tanggal_sampai' => ['nullable', 'date', 'after_or_equal:tanggal_dari'],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $awalBulan = now()->startOfMonth()->toDateString();
        $akhirBulan = now()->endOfMonth()->toDateString();

        $summary = [
            'kas_bank_sampah' => (float) (
                DB::table('saldo_kas')->where('id', 1)->value('saldo_terkini') ?? 0
            ),
            'total_saldo_nasabah' => (float) DB::table('nasabah')->sum('saldo'),
            'pemasukan_bulan_ini' => (float) TransaksiKeuangan::query()
                ->where('jenis_transaksi', 'pemasukan')
                ->whereBetween('tanggal_transaksi', [$awalBulan, $akhirBulan])
                ->sum('nominal'),
            'pengeluaran_bulan_ini' => (float) TransaksiKeuangan::query()
                ->where('jenis_transaksi', 'pengeluaran')
                ->whereBetween('tanggal_transaksi', [$awalBulan, $akhirBulan])
                ->sum('nominal'),
        ];

        $query = TransaksiKeuangan::query()->with([
            'pencatat:id,name',
            'detailPenjualan.jenisSampah:id_jenis_sampah,nama_sampah',
        ]);

        if (! empty($validated['q'])) {
            $keyword = $validated['q'];

            $query->where(function (Builder $transactionQuery) use ($keyword): void {
                $transactionQuery
                    ->where('kode_transaksi', 'like', "%{$keyword}%")
                    ->orWhere('keterangan', 'like', "%{$keyword}%")
                    ->orWhereHas('pencatat', function (Builder $userQuery) use ($keyword): void {
                        $userQuery->where('name', 'like', "%{$keyword}%");
                    });
            });
        }

        if (! empty($validated['jenis_transaksi'])) {
            $query->where('jenis_transaksi', $validated['jenis_transaksi']);
        }

        if (! empty($validated['kategori'])) {
            $query->where('kategori', $validated['kategori']);
        }

        if (! empty($validated['tanggal_dari'])) {
            $query->whereDate('tanggal_transaksi', '>=', $validated['tanggal_dari']);
        }

        if (! empty($validated['tanggal_sampai'])) {
            $query->whereDate('tanggal_transaksi', '<=', $validated['tanggal_sampai']);
        }

        $paginator = $query
            ->latest('tanggal_transaksi')
            ->latest('id_transaksi_keuangan')
            ->paginate(
                $validated['per_page'] ?? 10,
                ['*'],
                'page',
                $validated['page'] ?? 1
            );

        return response()->json([
            'success' => true,
            'data' => $paginator->getCollection()
                ->map(fn (TransaksiKeuangan $transaction): array => $this->formatTransaction($transaction))
                ->values(),
            'summary' => $summary,
            'jenis_sampah' => JenisSampah::query()
                ->where('status', true)
                ->orderBy('nama_sampah')
                ->get(['id_jenis_sampah', 'nama_sampah'])
                ->map(fn (JenisSampah $jenisSampah): array => [
                    'id_jenis_sampah' => $jenisSampah->id_jenis_sampah,
                    'nama_sampah' => $jenisSampah->nama_sampah,
                ])
                ->values(),
            'saldo_awal_sudah_ada' => TransaksiKeuangan::query()
                ->where('kategori', 'saldo_awal')
                ->exists(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'has_more_pages' => $paginator->hasMorePages(),
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'jenis_transaksi' => ['required', 'in:pemasukan,pengeluaran'],
            'kategori' => [
                'required',
                'in:saldo_awal,tambahan_modal,penjualan_induk,operasional,lainnya',
            ],
            'tanggal_transaksi' => ['required', 'date'],
            'keterangan' => ['nullable', 'string', 'max:2000'],
            'nominal' => [
                'required_unless:kategori,penjualan_induk',
                'nullable',
                'numeric',
                'gt:0',
            ],
            'bukti_transaksi' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'detail_penjualan' => [
                'required_if:kategori,penjualan_induk',
                'array',
                'min:1',
                'prohibited_unless:kategori,penjualan_induk',
            ],
            'detail_penjualan.*.id_jenis_sampah' => [
                'required_with:detail_penjualan',
                'integer',
                Rule::exists('jenis_sampah', 'id_jenis_sampah')->where('status', true),
            ],
            'detail_penjualan.*.berat_kg' => [
                'required_with:detail_penjualan',
                'numeric',
                'gt:0',
            ],
            'detail_penjualan.*.harga_per_kg' => [
                'required_with:detail_penjualan',
                'numeric',
                'gt:0',
            ],
        ], [
            'detail_penjualan.required_if' => 'Detail jenis sampah wajib diisi untuk penjualan ke induk.',
        ]);

        if ($validated['kategori'] === 'penjualan_induk' && $validated['jenis_transaksi'] !== 'pemasukan') {
            throw ValidationException::withMessages([
                'jenis_transaksi' => 'Penjualan ke bank sampah induk harus dicatat sebagai pemasukan.',
            ]);
        }

        if (
            in_array($validated['kategori'], ['saldo_awal', 'tambahan_modal', 'penjualan_induk'], true)
            && $validated['jenis_transaksi'] !== 'pemasukan'
        ) {
            throw ValidationException::withMessages([
                'jenis_transaksi' => 'Kategori tersebut hanya boleh menjadi pemasukan.',
            ]);
        }

        if ($validated['kategori'] === 'operasional' && $validated['jenis_transaksi'] !== 'pengeluaran') {
            throw ValidationException::withMessages([
                'jenis_transaksi' => 'Operasional harus dicatat sebagai pengeluaran.',
            ]);
        }

        if ($validated['kategori'] === 'saldo_awal') {
            $this->ensureInitialBalanceIsAvailable();
        }

        if (
            in_array($validated['kategori'], ['penjualan_induk', 'operasional'], true)
            && ! $request->hasFile('bukti_transaksi')
        ) {
            throw ValidationException::withMessages([
                'bukti_transaksi' => 'Bukti transaksi wajib diunggah untuk kategori ini.',
            ]);
        }

        $buktiPath = $request->file('bukti_transaksi')?->store('bukti-keuangan', 'public');

        try {
            $transaction = DB::transaction(function () use ($validated, $request, $buktiPath): TransaksiKeuangan {
                $nominal = (float) ($validated['nominal'] ?? 0);
                $detailPenjualan = $validated['detail_penjualan'] ?? [];

                if ($validated['kategori'] === 'saldo_awal') {
                    DB::table('saldo_kas')->where('id', 1)->lockForUpdate()->first();
                    $this->ensureInitialBalanceIsAvailable();
                }

                if ($validated['kategori'] === 'penjualan_induk') {
                    $nominal = 0;

                    foreach ($detailPenjualan as $detail) {
                        $hargaPerKg = (float) $detail['harga_per_kg'] * 1000;
                        $nominal += round((float) $detail['berat_kg'] * $hargaPerKg, 2);
                    }
                }

                $transaction = KeuanganService::catat([
                    'jenis_transaksi' => $validated['jenis_transaksi'],
                    'kategori' => $validated['kategori'],
                    'nominal' => $nominal,
                    'tanggal_transaksi' => $validated['tanggal_transaksi'],
                    'keterangan' => $validated['keterangan'] ?? null,
                    'bukti_transaksi' => $buktiPath,
                    'id_user' => $request->user()->id,
                ]);

                if ($validated['kategori'] === 'penjualan_induk') {
                    foreach ($detailPenjualan as $detail) {
                        $hargaPerKg = (float) $detail['harga_per_kg'] * 1000;
                        $berat = (float) $detail['berat_kg'];

                        DetailPenjualanInduk::query()->create([
                            'id_transaksi_keuangan' => $transaction->id_transaksi_keuangan,
                            'id_jenis_sampah' => $detail['id_jenis_sampah'],
                            'berat_kg' => $berat,
                            'harga_per_kg' => $hargaPerKg,
                            'subtotal' => round($berat * $hargaPerKg, 2),
                        ]);
                    }
                }

                return $transaction->load([
                    'pencatat:id,name',
                    'detailPenjualan.jenisSampah:id_jenis_sampah,nama_sampah',
                ]);
            });
        } catch (Throwable $exception) {
            if ($buktiPath) {
                Storage::disk('public')->delete($buktiPath);
            }

            throw $exception;
        }

        return response()->json([
            'success' => true,
            'message' => 'Transaksi keuangan berhasil dicatat.',
            'data' => $this->formatTransaction($transaction),
        ], 201);
    }

    /**
     * @return array<string, mixed>
     */
    private function formatTransaction(TransaksiKeuangan $transaction): array
    {
        return [
            'id_transaksi_keuangan' => $transaction->id_transaksi_keuangan,
            'kode_transaksi' => $transaction->kode_transaksi,
            'jenis_transaksi' => $transaction->jenis_transaksi,
            'kategori' => $transaction->kategori,
            'nominal' => (float) $transaction->nominal,
            'tanggal_transaksi' => $transaction->tanggal_transaksi?->format('Y-m-d'),
            'keterangan' => $transaction->keterangan,
            'bukti_url' => $transaction->bukti_transaksi
                ? Storage::disk('public')->url($transaction->bukti_transaksi)
                : null,
            'pencatat' => $transaction->pencatat?->name,
            'detail_penjualan' => $transaction->detailPenjualan
                ->map(fn (DetailPenjualanInduk $detail): array => [
                    'nama_sampah' => $detail->jenisSampah?->nama_sampah,
                    'berat_kg' => (float) $detail->berat_kg,
                    'harga_per_kg' => (float) $detail->harga_per_kg,
                    'subtotal' => (float) $detail->subtotal,
                ])
                ->values(),
        ];
    }

    private function ensureInitialBalanceIsAvailable(): void
    {
        if (TransaksiKeuangan::query()->where('kategori', 'saldo_awal')->exists()) {
            throw ValidationException::withMessages([
                'kategori' => 'Saldo awal hanya boleh dicatat satu kali. Untuk dana berikutnya, gunakan Tambahan Modal.',
            ]);
        }
    }
}
