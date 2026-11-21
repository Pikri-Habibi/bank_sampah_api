<?php

namespace App\Http\Controllers\Nasabah;

use App\Http\Controllers\Controller;
use App\Models\Penarikan;
use App\Models\NotifikasiPetugas;
use App\Models\Petugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenarikanController extends Controller
{
    /**
     * Helper otorisasi nasabah agar tidak berulang dan aman dari null pointer
     */
    private function getAuthenticatedNasabah()
    {
        $user = Auth::user();

        if (! $user || $user->role !== 'nasabah') {
            abort(403, 'Akses ditolak.');
        }

        if (! $user->nasabah) {
            abort(403, 'Akun ini belum terdaftar sebagai nasabah.');
        }

        return $user->nasabah;
    }

    /**
     * Sanitasi input nominal (hapus titik, koma, spasi, atau karakter non-angka)
     */
    private function sanitizeNominal($input): int
    {
        $cleaned = preg_replace('/[^0-9]/', '', (string) $input);
        return (int) $cleaned;
    }

    /**
     * Hitung sisa saldo yang benar-benar tersedia (Saldo utama dikurangi yang masih pending)
     */
    private function getSaldoTersedia($nasabah, $excludePenarikanId = null): float
    {
        $queryPending = Penarikan::where('id_pengguna_nasabah', $nasabah->id_pengguna_nasabah)
            ->where('status', 'pending');

        // Saat edit/update, jangan hitung nominal pengajuan yang sedang diedit itu sendiri
        if ($excludePenarikanId) {
            $queryPending->where('id_penarikan', '!=', $excludePenarikanId);
        }

        $totalPending = (float) $queryPending->sum('nominal');
        $saldoUtama = (float) ($nasabah->saldo ?? 0);

        return max(0, $saldoUtama - $totalPending);
    }

    public function create()
    {
        $nasabah = $this->getAuthenticatedNasabah();

        // Hitung total pending dari seluruh data (agar tidak terpotong pagination)
        $totalPending = (float) Penarikan::where('id_pengguna_nasabah', $nasabah->id_pengguna_nasabah)
            ->where('status', 'pending')
            ->sum('nominal');

        // Ambil daftar pengajuan dengan pagination (10 per halaman)
        $penarikanList = Penarikan::where('id_pengguna_nasabah', $nasabah->id_pengguna_nasabah)
            ->orderByDesc('tgl_pengajuan')
            ->orderByDesc('id_penarikan')
            ->paginate(10);

        return view('nasabah.penarikan.create', compact('nasabah', 'penarikanList', 'totalPending'));
    }

    public function store(Request $request)
    {
        $nasabah = $this->getAuthenticatedNasabah();

        // 1. Sanitasi input nominal terlebih dahulu
        $nominal = $this->sanitizeNominal($request->input('nominal'));
        $request->merge(['nominal' => $nominal]);

        // 2. Validasi ketat (harus integer/angka bulat, minimal 1000)
        $request->validate([
            'nominal' => ['required', 'integer', 'min:1000'],
        ], [
            'nominal.required' => 'Nominal penarikan wajib diisi.',
            'nominal.integer'  => 'Nominal penarikan harus berupa angka.',
            'nominal.min'      => 'Minimal penarikan adalah Rp 1.000.',
        ]);

        // 3. Gunakan DB Transaction + Lock untuk mencegah race condition (double submit)
        $kode = null;
        $errorSaldo = false;

        DB::transaction(function () use ($nasabah, $nominal, &$kode, &$errorSaldo) {
            // Kunci baris data nasabah selama transaksi berlangsung
            $lockedNasabah = $nasabah->newQuery()
                ->where('id_pengguna_nasabah', $nasabah->id_pengguna_nasabah)
                ->lockForUpdate()
                ->first();

            $saldoTersedia = $this->getSaldoTersedia($lockedNasabah);

            if ($nominal > $saldoTersedia) {
                $errorSaldo = true;
                return;
            }

            // Generate kode verifikasi random 6 digit
            $kode = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

            Penarikan::create([
                'id_pengguna_nasabah' => $lockedNasabah->id_pengguna_nasabah,
                'nominal'             => $nominal,
                'kode_penarikan'      => $kode,
                'kode_verifikasi'     => $kode,
                'tgl_pengajuan'       => now()->toDateString(),
                'status'              => 'pending',
            ]);

            // Sanitasi nama nasabah sebelum dimasukkan ke pesan notifikasi petugas
            $namaAman = strip_tags($lockedNasabah->nama_lengkap ?? 'Nasabah');
            $petugasList = Petugas::all();

            foreach ($petugasList as $petugas) {
                NotifikasiPetugas::create([
                    'id_pengguna_petugas' => $petugas->id_pengguna_petugas,
                    'judul'               => 'Pengajuan Penarikan Baru',
                    'pesan'               => $namaAman . ' mengajukan penarikan sebesar Rp ' . number_format($nominal, 0, ',', '.'),
                    'tipe'                => 'penarikan',
                    'dibaca'              => false,
                ]);
            }
        });

        if ($errorSaldo) {
            return back()->withErrors([
                'nominal' => 'Saldo tersedia tidak mencukupi (periksa pengajuan penarikan yang masih pending).',
            ])->withInput();
        }

        return redirect()
            ->route('nasabah.dashboard')
            ->with('success', 'Pengajuan penarikan berhasil dibuat. Kode verifikasi: ' . $kode);
    }

    public function edit($id)
    {
        $nasabah = $this->getAuthenticatedNasabah();

        if (! ctype_digit((string) $id)) {
            abort(404);
        }

        $penarikan = Penarikan::where('id_penarikan', $id)
            ->where('id_pengguna_nasabah', $nasabah->id_pengguna_nasabah)
            ->where('status', 'pending')
            ->firstOrFail();

        return view('nasabah.penarikan.edit', compact('nasabah', 'penarikan'));
    }

    public function update(Request $request, $id)
    {
        $nasabah = $this->getAuthenticatedNasabah();

        if (! ctype_digit((string) $id)) {
            abort(404);
        }

        // Sanitasi input nominal
        $nominal = $this->sanitizeNominal($request->input('nominal'));
        $request->merge(['nominal' => $nominal]);

        $request->validate([
            'nominal' => ['required', 'integer', 'min:1000'],
        ], [
            'nominal.required' => 'Nominal penarikan wajib diisi.',
            'nominal.integer'  => 'Nominal penarikan harus berupa angka.',
            'nominal.min'      => 'Minimal penarikan adalah Rp 1.000.',
        ]);

        $penarikan = Penarikan::where('id_penarikan', $id)
            ->where('id_pengguna_nasabah', $nasabah->id_pengguna_nasabah)
            ->where('status', 'pending')
            ->firstOrFail();

        // Cek saldo tersedia (mengecualikan nominal pengajuan yang sedang diedit ini)
        $saldoTersedia = $this->getSaldoTersedia($nasabah, $penarikan->id_penarikan);

        if ($nominal > $saldoTersedia) {
            return back()->withErrors([
                'nominal' => 'Saldo tersedia tidak mencukupi untuk nominal tersebut.',
            ])->withInput();
        }

        $penarikan->nominal = $nominal;
        $penarikan->save();

        return redirect()
            ->route('nasabah.penarikan.create')
            ->with('success', 'Nominal penarikan berhasil diubah.');
    }

    public function destroy($id)
    {
        $nasabah = $this->getAuthenticatedNasabah();

        if (! ctype_digit((string) $id)) {
            abort(404);
        }

        $penarikan = Penarikan::where('id_penarikan', $id)
            ->where('id_pengguna_nasabah', $nasabah->id_pengguna_nasabah)
            ->where('status', 'pending')
            ->firstOrFail();

        $penarikan->delete();

        return redirect()
            ->route('nasabah.penarikan.create')
            ->with('success', 'Pengajuan penarikan berhasil dihapus.');
    }

    public function riwayat()
    {
        $nasabah = $this->getAuthenticatedNasabah();

        $penarikan = Penarikan::where('id_pengguna_nasabah', $nasabah->id_pengguna_nasabah)
            ->orderByDesc('tgl_pengajuan')
            ->orderByDesc('id_penarikan')
            ->paginate(10);

        return view('nasabah.penarikan.penarikan-riwayat', compact('nasabah', 'penarikan'));
    }
}