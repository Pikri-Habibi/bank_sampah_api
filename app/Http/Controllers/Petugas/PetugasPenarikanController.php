<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\Penarikan;
use App\Models\Nasabah;
use App\Services\KeuanganService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PetugasPenarikanController extends Controller
{
    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | PENGAJUAN PENDING
        |--------------------------------------------------------------------------
        */

        $penarikanPending = Penarikan::with('nasabah.user')
            ->where('status', 'pending')
            ->orderBy('tgl_pengajuan', 'desc')
            ->orderBy('id_penarikan', 'desc')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | RIWAYAT PENARIKAN YANG SUDAH DIVERIFIKASI
        |--------------------------------------------------------------------------
        */

        $query = Penarikan::with([
            'nasabah.user',
            'petugas',
        ])
            ->where('status', 'approved');

        /*
        |--------------------------------------------------------------------------
        | FILTER TANGGAL
        |--------------------------------------------------------------------------
        */

        if ($request->filled('tanggal_mulai')) {

            $query->whereDate(
                'tanggal_verifikasi',
                '>=',
                $request->tanggal_mulai
            );

        }

        if ($request->filled('tanggal_akhir')) {

            $query->whereDate(
                'tanggal_verifikasi',
                '<=',
                $request->tanggal_akhir
            );

        }

        /*
        |--------------------------------------------------------------------------
        | URUTAN RIWAYAT
        |--------------------------------------------------------------------------
        */

        $penarikanSelesai = $query
            ->orderBy('tanggal_verifikasi', 'desc')
            ->orderBy('id_penarikan', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view(
            'petugas.penarikan.index',
            compact(
                'penarikanPending',
                'penarikanSelesai'
            )
        );
    }

    public function search(Request $request)
    {
        if ($request->isMethod('GET')) {
            return redirect()->route('petugas.dashboard');
        }

        $request->validate([
            'kode' => 'required|string',
        ]);

        $penarikan = Penarikan::with('nasabah.user')
            ->where('kode_verifikasi', $request->kode)
            ->where('status', 'pending')
            ->first();

        if (! $penarikan) {
            return back()->withErrors([
                'kode' => 'Kode verifikasi tidak ditemukan atau penarikan sudah diproses.',
            ]);
        }

        return view('petugas.penarikan.detail', compact('penarikan'));
    }

    public function verify(Request $request, $id)
    {
        $request->validate([
            'kode_verifikasi' => ['required', 'digits:6'],
        ]);

        try {
            DB::transaction(function () use ($request, $id) {
                $penarikan = Penarikan::where('id_penarikan', $id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (strtolower(trim($penarikan->status)) !== 'pending') {
                    throw ValidationException::withMessages([
                        'status' => 'Penarikan ini sudah pernah diproses.',
                    ]);
                }

                if (!hash_equals((string) $penarikan->kode_verifikasi, (string) $request->kode_verifikasi)) {
                    throw ValidationException::withMessages([
                        'kode_verifikasi' => 'Kode verifikasi salah.',
                    ]);
                }

                $nasabah = Nasabah::where('id_pengguna_nasabah', $penarikan->id_pengguna_nasabah)
                    ->lockForUpdate()
                    ->firstOrFail();

                $nominal = (float) $penarikan->nominal;
                if ((float) $nasabah->saldo < $nominal) {
                    throw ValidationException::withMessages([
                        'nominal' => 'Saldo nasabah tidak mencukupi.',
                    ]);
                }

                // Kas dan saldo nasabah diperbarui dalam satu transaksi database.
                KeuanganService::catat([
                    'jenis_transaksi' => 'pengeluaran',
                    'kategori' => 'penarikan_nasabah',
                    'nominal' => $nominal,
                    'tanggal_transaksi' => today(),
                    'keterangan' => 'Pembayaran penarikan saldo - ' . ($nasabah->nama_lengkap ?? 'Nasabah'),
                    'id_user' => Auth::id(),
                    'id_penarikan' => $penarikan->id_penarikan,
                ]);

                $nasabah->saldo = (float) $nasabah->saldo - $nominal;
                $nasabah->save();

                $penarikan->status = 'approved';
                $penarikan->id_petugas = Auth::id();
                $penarikan->tanggal_verifikasi = now();
                $penarikan->save();

                Notifikasi::create([
                    'id_pengguna_nasabah' => $nasabah->id_pengguna_nasabah,
                    'judul' => 'Penarikan Berhasil',
                    'pesan' => 'Penarikan sebesar Rp ' . number_format($nominal, 0, ',', '.') . ' telah dibayarkan oleh petugas.',
                    'tipe' => 'penarikan',
                    'dibaca' => false,
                ]);
            });
        } catch (ValidationException $e) {
            throw $e;
        }

        return redirect()
            ->route('petugas.penarikan.index')
            ->with('success', 'Penarikan berhasil diverifikasi. Kas dan saldo nasabah telah diperbarui.');
    }
}
