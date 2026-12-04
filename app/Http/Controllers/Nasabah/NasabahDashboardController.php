<?php

namespace App\Http\Controllers\Nasabah;

use App\Http\Controllers\Controller;
use App\Models\Setoran;
use App\Models\Penarikan;
use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NasabahDashboardController extends Controller
{
    /**
     * Helper untuk memastikan user adalah nasabah yang valid
     */
    private function getAuthenticatedNasabah()
    {
        $user = auth()->user();

        if (!$user || $user->role !== 'nasabah') {
            abort(403, 'Akses ditolak.');
        }

        if (!$user->nasabah) {
            abort(403, 'Akun ini belum terdaftar sebagai nasabah.');
        }

        return $user->nasabah;
    }

    public function index()
    {
        $nasabah = $this->getAuthenticatedNasabah();
        $saldo = (float) ($nasabah->saldo ?? 0);

        // Ambil semua transaksi nasabah
        $semuaTransaksi = Setoran::with('detailSetoran.jenisSampah')
            ->where('id_pengguna_nasabah', $nasabah->id_pengguna_nasabah)
            ->orderByDesc('tgl_setoran')
            ->get();

        // Total jumlah transaksi
        $totalSetoran = $semuaTransaksi->count();

        // Total berat seluruh sampah (gram)
        $totalBerat = $semuaTransaksi->sum(function ($setoran) {
            return $setoran->detailSetoran->sum('total_berat');
        }) * 1000;

        // Total pendapatan seluruh setoran
        $totalPendapatan = $semuaTransaksi->sum(function ($setoran) {
            return $setoran->detailSetoran->sum(function ($detail) {
                return (float) $detail->total_berat
                    * 1000
                    * (float) $detail->harga_per_gram;
            });
        });

        // Statistik berat sampah tahun berjalan (filter dari collection agar tidak query 2x)
        $statistikSampah = [];
        $transaksiTahunIni = $semuaTransaksi->filter(function ($setoran) {
            return \Carbon\Carbon::parse($setoran->tgl_setoran)->year === now()->year;
        });

        foreach ($transaksiTahunIni as $setoran) {
            foreach ($setoran->detailSetoran as $detail) {
                $namaSampah = $detail->jenisSampah->nama_sampah ?? 'Tidak diketahui';
                $statistikSampah[$namaSampah] = ($statistikSampah[$namaSampah] ?? 0) + ((float) $detail->total_berat * 1000);
            }
        }

        // 5 transaksi setoran terbaru (sudah urut desc dari query)
        $transaksiTerakhir = $semuaTransaksi->take(5);

        // 5 pengajuan penarikan terbaru
        $penarikanTerakhir = Penarikan::where('id_pengguna_nasabah', $nasabah->id_pengguna_nasabah)
            ->orderByDesc('tgl_pengajuan')
            ->take(5)
            ->get();

        // Notifikasi terbaru & jumlah belum dibaca
        $notifikasi = $nasabah->notifikasi()->latest()->take(10)->get();
        $jumlahNotifikasiBelumDibaca = $nasabah->notifikasi()->where('dibaca', false)->count();

        return view('nasabah.dashboard', compact(
            'nasabah',
            'saldo',
            'totalSetoran',
            'totalBerat',
            'totalPendapatan',
            'transaksiTerakhir',
            'penarikanTerakhir',
            'statistikSampah',
            'notifikasi',
            'jumlahNotifikasiBelumDibaca'
        ));
    }

    public function bacaNotifikasi()
    {
        $nasabah = $this->getAuthenticatedNasabah();

        Notifikasi::where('id_pengguna_nasabah', $nasabah->id_pengguna_nasabah)
            ->where('dibaca', false)
            ->update(['dibaca' => true]);

        return response()->json(['success' => true]);
    }

    public function bacaSatuNotifikasi($idNotifikasi)
    {
        $nasabah = $this->getAuthenticatedNasabah();

        $notifikasi = Notifikasi::where(
            'id_pengguna_nasabah',
            $nasabah->id_pengguna_nasabah
        )->findOrFail($idNotifikasi);

        $notifikasi->update([
            'dibaca' => true
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Notifikasi berhasil ditandai sudah dibaca.'
        ]);
    }

    public function riwayat()
    {
        $nasabah = $this->getAuthenticatedNasabah();

        // Hitung total keseluruhan untuk kartu summary atas
        $totalTransaksiCount = Setoran::where('id_pengguna_nasabah', $nasabah->id_pengguna_nasabah)->count();
        $totalPenarikanCount = Penarikan::where('id_pengguna_nasabah', $nasabah->id_pengguna_nasabah)->count();

        // Pagination terpisah agar perpindahan halaman tabel setoran & penarikan tidak saling bentrok
        $transaksi = Setoran::with('detailSetoran.jenisSampah')
            ->where('id_pengguna_nasabah', $nasabah->id_pengguna_nasabah)
            ->orderByDesc('tgl_setoran')
            ->orderByDesc('id_setoran')
            ->paginate(10, ['*'], 'setoran_page');

        $penarikan = Penarikan::where('id_pengguna_nasabah', $nasabah->id_pengguna_nasabah)
            ->orderByDesc('tgl_pengajuan')
            ->orderByDesc('id_penarikan')
            ->paginate(10, ['*'], 'penarikan_page');

        return view('nasabah.riwayat', compact(
            'nasabah',
            'transaksi',
            'penarikan',
            'totalTransaksiCount',
            'totalPenarikanCount'
        ));
    }

    public function detail($id)
    {
        $nasabah = $this->getAuthenticatedNasabah();

        $transaksi = Setoran::with('detailSetoran.jenisSampah')
            ->where('id_setoran', $id)
            ->where('id_pengguna_nasabah', $nasabah->id_pengguna_nasabah)
            ->firstOrFail();

        return view('nasabah.detail-transaksi', compact('nasabah', 'transaksi'));
    }

    public function profil()
    {
        $nasabah = $this->getAuthenticatedNasabah();
        $user = Auth::user();
        $hasPassword = $user->password !== null;
        $canChangeName = $user->canChangeName();
        $nameChangeAvailableAt = $user->nameChangeAvailableAt();
        $nameChangeCooldownDays = User::NAME_CHANGE_COOLDOWN_DAYS;

        $setoran = Setoran::with('detailSetoran')
            ->where('id_pengguna_nasabah', $nasabah->id_pengguna_nasabah)
            ->get();

        $totalSetoran = $setoran->count();

        $totalBerat = $setoran->sum(function ($transaksi) {
            return $transaksi->detailSetoran->sum('total_berat');
        }) * 1000;

        $totalPendapatan = $setoran->sum(function ($transaksi) {
            return $transaksi->detailSetoran->sum(function ($detail) {
                return (float) $detail->total_berat
                    * 1000
                    * (float) $detail->harga_per_gram;
            });
        });

        return view('nasabah.profil', compact(
            'nasabah',
            'totalSetoran',
            'totalBerat',
            'totalPendapatan',
            'hasPassword',
            'canChangeName',
            'nameChangeAvailableAt',
            'nameChangeCooldownDays'
        ));
    }

    public function gantiNama(Request $request)
    {
        $this->getAuthenticatedNasabah();
        $user = Auth::user();

        $namaLengkap = $request->input('nama_lengkap');
        $request->merge([
            'nama_lengkap' => is_string($namaLengkap) ? trim($namaLengkap) : $namaLengkap,
        ]);

        $validated = $request->validateWithBag('nameUpdate', [
            'nama_lengkap' => [
                'bail',
                'required',
                'string',
                'max:255',
            ],
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nama_lengkap.max' => 'Nama lengkap maksimal 255 karakter.',
        ]);

        $result = DB::transaction(function () use ($user, $validated): string {
            $lockedUser = User::query()
                ->lockForUpdate()
                ->findOrFail($user->getKey());

            if (! $lockedUser->canChangeName()) {
                return 'cooldown';
            }

            $lockedNasabah = $lockedUser->nasabah()
                ->lockForUpdate()
                ->firstOrFail();

            if ($validated['nama_lengkap'] === $lockedNasabah->nama_lengkap) {
                return 'unchanged';
            }

            $lockedUser->name = $validated['nama_lengkap'];
            $lockedUser->name_changed_at = now();
            $lockedUser->save();

            $lockedNasabah->nama_lengkap = $validated['nama_lengkap'];
            $lockedNasabah->save();

            return 'updated';
        });

        if ($result === 'cooldown') {
            return back()
                ->withErrors([
                    'nama_lengkap' => 'Nama hanya dapat diubah kembali setelah jeda '
                        .User::NAME_CHANGE_COOLDOWN_DAYS.' hari.',
                ], 'nameUpdate')
                ->withInput();
        }

        if ($result === 'unchanged') {
            return back()
                ->withErrors([
                    'nama_lengkap' => 'Nama baru harus berbeda dari nama saat ini.',
                ], 'nameUpdate')
                ->withInput();
        }

        return back()->with('success_name', 'Nama berhasil diperbarui.');
    }

    public function gantiPassword(Request $request)
    {
        $nasabah = $this->getAuthenticatedNasabah();
        $user = auth()->user();

        if ($user->password === null) {
            abort_unless(
                $user->google_id && $user->email_verified_at,
                403,
                'Akun ini harus memiliki email terverifikasi untuk membuat password.'
            );

            $validated = $request->validate([
                'password_baru' => [
                    'bail',
                    'required',
                    'string',
                    'min:8',
                    'max:50',
                    'confirmed',
                ],
            ], [
                'password_baru.required' => 'Password baru wajib diisi.',
                'password_baru.min' => 'Password baru minimal 8 karakter.',
                'password_baru.max' => 'Password baru maksimal 50 karakter.',
                'password_baru.confirmed' => 'Konfirmasi password baru tidak cocok.',
            ]);

            $user->update([
                'password' => Hash::make($validated['password_baru']),
            ]);

            return back()->with(
                'success',
                'Password berhasil dibuat. Sekarang Anda juga bisa login menggunakan email dan password.'
            );
        }

        $validated = $request->validate([
            'password_lama' => [
                'required',
                'string',
            ],
            'password_baru' => [
                'bail',
                'required',
                'string',
                'min:8',
                'max:50',
                'confirmed',
                'different:password_lama',
            ],
        ], [
            'password_lama.required' => 'Password saat ini wajib diisi.',
            'password_baru.required' => 'Password baru wajib diisi.',
            'password_baru.min' => 'Password baru minimal 8 karakter.',
            'password_baru.max' => 'Password baru maksimal 50 karakter.',
            'password_baru.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password_baru.different' => 'Password baru harus berbeda dari password saat ini.',
        ]);

        // Periksa password saat ini.
        if (!Hash::check($validated['password_lama'], $user->password)) {
            return back()
                ->withErrors([
                    'password_lama' => 'Password saat ini tidak sesuai.',
                ])
                ->withInput();
        }

        // Password baru tidak boleh sama dengan password lama.
        if (Hash::check($validated['password_baru'], $user->password)) {
            return back()
                ->withErrors([
                    'password_baru' => 'Password baru tidak boleh sama dengan password saat ini.',
                ]);
        }

        // Simpan password baru dalam bentuk hash.
        $user->update([
            'password' => Hash::make($validated['password_baru']),
        ]);

        // Pertahankan sesi perangkat saat ini dan keluarkan sesi perangkat lain.
        Auth::logoutOtherDevices($validated['password_baru']);

        return back()->with('success', 'Password berhasil diperbarui!');
    }

    public function gantiEmail(Request $request)
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'nasabah') {
            abort(403, 'Akses ditolak.');
        }

        // Normalisasi email sebelum validasi.
        $request->merge([
            'email_baru' => mb_strtolower(trim((string) $request->input('email_baru'))),
        ]);

        $validated = $request->validateWithBag('emailUpdate', [
            'email_baru' => [
                'bail',
                'required',
                'string',
                'email',
                'max:255',
                'regex:/^[a-zA-Z0-9._+-]+@gmail\.com$/',
                'unique:users,email',
            ],
            'password_lama' => [
                'required',
                'string',
            ],
        ], [
            'email_baru.required' => 'Email baru wajib diisi.',
            'email_baru.email' => 'Format email tidak valid.',
            'email_baru.max' => 'Email maksimal 255 karakter.',
            'email_baru.regex' => 'Email harus menggunakan @gmail.com dan hanya boleh berisi huruf, angka, titik, garis bawah, tanda tambah, atau tanda hubung.',
            'email_baru.unique' => 'Email tersebut sudah digunakan akun lain.',
            'password_lama.required' => 'Password saat ini wajib diisi.',
        ]);

        // Pastikan email berbeda dari email sekarang.
        if ($validated['email_baru'] === mb_strtolower($user->email)) {
            return back()
                ->withErrors([
                    'email_baru' => 'Email baru harus berbeda dari email saat ini.',
                ], 'emailUpdate')
                ->withInput($request->only('email_baru'));
        }

        // Verifikasi password saat ini.
        if (!Hash::check($validated['password_lama'], $user->password)) {
            return back()
                ->withErrors([
                    'password_lama' => 'Password saat ini tidak sesuai.',
                ], 'emailUpdate')
                ->withInput($request->only('email_baru'));
        }

        // Simpan email baru.
        $user->update([
            'email' => $validated['email_baru'],
        ]);

        return back()->with('success_email', 'Email berhasil diperbarui!');
    }
}
