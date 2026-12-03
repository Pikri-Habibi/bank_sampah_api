<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DetailPenjualanInduk;
use App\Models\JenisSampah;
use App\Models\TransaksiKeuangan;
use App\Services\KeuanganService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class KeuanganController extends Controller
{

    public function index(Request $request)
        {
            abort_unless(
                in_array(strtolower((string) auth()->user()?->role), ['admin', 'superadmin'], true),
                403
            );

            $validated = $request->validate([
                'q' => ['nullable', 'string', 'max:100'],
                'jenis_transaksi' => ['nullable', 'in:pemasukan,pengeluaran'],
                'kategori' => [
                    'nullable',
                    'in:saldo_awal,tambahan_modal,penjualan_induk,operasional,lainnya'
                ],
                'tanggal_dari' => ['nullable', 'date'],
                'tanggal_sampai' => [
                    'nullable',
                    'date',
                    'after_or_equal:tanggal_dari'
                ],
            ]);

            $saldoKas = (float) (
                DB::table('saldo_kas')
                    ->where('id', 1)
                    ->value('saldo_terkini') ?? 0
            );

            $totalSaldoNasabah = (float) DB::table('nasabah')->sum('saldo');

            $awalBulan = now()->startOfMonth()->toDateString();
            $akhirBulan = now()->endOfMonth()->toDateString();

            $pemasukanBulanIni = (float) TransaksiKeuangan::where('jenis_transaksi', 'pemasukan')
                ->whereBetween('tanggal_transaksi', [$awalBulan, $akhirBulan])
                ->sum('nominal');

            $pengeluaranBulanIni = (float) TransaksiKeuangan::where('jenis_transaksi', 'pengeluaran')
                ->whereBetween('tanggal_transaksi', [$awalBulan, $akhirBulan])
                ->sum('nominal');

            // Query dasar riwayat transaksi.
            $query = TransaksiKeuangan::with([
                'pencatat',
                'detailPenjualan.jenisSampah'
            ]);

            // Pencarian kode, keterangan, atau nama pencatat.
            if (!empty($validated['q'])) {
                $kataKunci = $validated['q'];

                $query->where(function ($q) use ($kataKunci) {
                    $q->where('kode_transaksi', 'like', "%{$kataKunci}%")
                        ->orWhere('keterangan', 'like', "%{$kataKunci}%")
                        ->orWhereHas('pencatat', function ($userQuery) use ($kataKunci) {
                            $userQuery->where('name', 'like', "%{$kataKunci}%");
                        });
                });
            }

            // Filter jenis transaksi.
            if (!empty($validated['jenis_transaksi'])) {
                $query->where(
                    'jenis_transaksi',
                    $validated['jenis_transaksi']
                );
            }

            // Filter kategori.
            if (!empty($validated['kategori'])) {
                $query->where('kategori', $validated['kategori']);
            }

            // Filter tanggal awal.
            if (!empty($validated['tanggal_dari'])) {
                $query->whereDate(
                    'tanggal_transaksi',
                    '>=',
                    $validated['tanggal_dari']
                );
            }

            // Filter tanggal akhir.
            if (!empty($validated['tanggal_sampai'])) {
                $query->whereDate(
                    'tanggal_transaksi',
                    '<=',
                    $validated['tanggal_sampai']
                );
            }

            // Pagination server-side: hanya 10 transaksi per halaman.
            $transaksi = $query
                ->latest('tanggal_transaksi')
                ->latest('id_transaksi_keuangan')
                ->paginate(10)
                ->withQueryString();

            $saldoAwalSudahAda = TransaksiKeuangan::where('kategori', 'saldo_awal')->exists();

            return view('admin.keuangan.index', compact(
                'saldoKas',
                'totalSaldoNasabah',
                'pemasukanBulanIni',
                'pengeluaranBulanIni',
                'transaksi',
                'saldoAwalSudahAda'
            ));
        }


    public function store(Request $request)
    {
        abort_unless(auth()->user()?->role === 'admin', 403);

        $validated = $request->validate([
            'jenis_transaksi' => ['required', 'in:pemasukan,pengeluaran'],
            'kategori' => ['required', 'string', 'in:saldo_awal,tambahan_modal,penjualan_induk,operasional,lainnya'],
            'tanggal_transaksi' => ['required', 'date'],
            'keterangan' => ['nullable', 'string', 'max:2000'],
            'nominal' => ['nullable', 'numeric', 'gt:0'],
            'bukti_transaksi' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'detail_penjualan' => [
                'required_if:kategori,penjualan_induk',
                'array',
                'min:1',
                function ($attribute, $value, $fail) {
                    if (!is_array($value)) {
                        return;
                    }

                    $idJenisSampah = array_column($value, 'id_jenis_sampah');

                    if (count($idJenisSampah) !== count(array_unique($idJenisSampah))) {
                        $fail('Jenis sampah yang sama tidak boleh dipilih lebih dari satu kali.');
                    }
                },
            ],

            'detail_penjualan.*.id_jenis_sampah' => [
                'required_with:detail_penjualan',
                'exists:jenis_sampah,id_jenis_sampah',
            ],
            'detail_penjualan.*.berat_kg' => ['required_with:detail_penjualan', 'numeric', 'gt:0'],
            'detail_penjualan.*.harga_per_kg' => ['required_with:detail_penjualan', 'numeric', 'gt:0'],
        ], [
            'detail_penjualan.required_if' => 'Detail jenis sampah wajib diisi untuk penjualan ke induk.',
        ]);

        if ($validated['kategori'] === 'penjualan_induk' && $validated['jenis_transaksi'] !== 'pemasukan') {
            throw ValidationException::withMessages(['jenis_transaksi' => 'Penjualan ke bank sampah induk harus dicatat sebagai pemasukan.']);
        }

        if (in_array($validated['kategori'], ['saldo_awal', 'tambahan_modal', 'penjualan_induk']) && $validated['jenis_transaksi'] !== 'pemasukan') {
            throw ValidationException::withMessages(['jenis_transaksi' => 'Kategori tersebut hanya boleh menjadi pemasukan.']);
        }

        if (in_array($validated['kategori'], ['operasional']) && $validated['jenis_transaksi'] !== 'pengeluaran') {
            throw ValidationException::withMessages(['jenis_transaksi' => 'Operasional harus dicatat sebagai pengeluaran.']);
        }

        if ($validated['kategori'] === 'saldo_awal' && TransaksiKeuangan::where('kategori', 'saldo_awal')->exists()) {
            throw ValidationException::withMessages(['kategori' => 'Saldo awal hanya boleh dicatat satu kali. Untuk dana berikutnya, gunakan Tambahan Modal.']);
        }

        if (in_array($validated['kategori'], ['penjualan_induk', 'operasional']) && !$request->hasFile('bukti_transaksi')) {
            throw ValidationException::withMessages(['bukti_transaksi' => 'Bukti transaksi wajib diunggah untuk kategori ini.']);
        }

        $buktiPath = $request->file('bukti_transaksi')?->store('bukti-keuangan', 'public');

        try {
            DB::transaction(function () use ($validated, $request, $buktiPath) {
                $nominal = (float) ($validated['nominal'] ?? 0);
                $detail = $validated['detail_penjualan'] ?? [];

                if ($validated['kategori'] === 'penjualan_induk') {
                    $nominal = 0;
                    foreach ($detail as $baris) {
                        $hargaPerKg = (float) $baris['harga_per_kg'];
                        $nominal += round((float) $baris['berat_kg'] * $hargaPerKg, 2);
                    }
                }

                $transaksi = KeuanganService::catat([
                    'jenis_transaksi' => $validated['jenis_transaksi'],
                    'kategori' => $validated['kategori'],
                    'nominal' => $nominal,
                    'tanggal_transaksi' => $validated['tanggal_transaksi'],
                    'keterangan' => $validated['keterangan'] ?? null,
                    'bukti_transaksi' => $buktiPath,
                    'id_user' => auth()->id(),
                ]);

                if ($validated['kategori'] === 'penjualan_induk') {
                    foreach ($detail as $baris) {
                        $berat = (float) $baris['berat_kg'];
                        $harga = (float) $baris['harga_per_kg'];

                        DetailPenjualanInduk::create([
                            'id_transaksi_keuangan' => $transaksi->id_transaksi_keuangan,
                            'id_jenis_sampah' => $baris['id_jenis_sampah'],
                            'berat_kg' => $berat,
                            'harga_per_kg' => $harga,
                            'subtotal' => round($berat * $harga, 2),
                        ]);
                    }
                }
            });
        } catch (\Throwable $e) {
            if ($buktiPath) {
                Storage::disk('public')->delete($buktiPath);
            }
            throw $e;
        }

        return redirect()->route('admin.keuangan.index')->with('success', 'Transaksi keuangan berhasil dicatat.');
    }
}
