<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Penarikan;
use App\Models\Setoran;
use App\Models\NotifikasiPetugas;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PetugasDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'petugas') {
            abort(403, 'Akses ditolak.');
        }

        $petugas = $user->petugas;

        if (!$petugas) {
            abort(403, 'Profil petugas tidak ditemukan.');
        }

        // ==========================================
        // NOTIFIKASI PETUGAS
        // ==========================================

        $notifikasi = NotifikasiPetugas::where(
            'id_pengguna_petugas',
            $petugas->id_pengguna_petugas
        )
            ->latest()
            ->take(10)
            ->get();

        $jumlahNotifikasiBelumDibaca = NotifikasiPetugas::where(
            'id_pengguna_petugas',
            $petugas->id_pengguna_petugas
        )
            ->where('dibaca', false)
            ->count();

        // ==========================================
        // STATISTIK OPERASIONAL HARI INI
        // ==========================================

        // Jumlah transaksi setoran hari ini.
        $setoranHariIni = Setoran::whereDate(
            'tgl_setoran',
            today()
        )->count();

        // Total berat sampah hari ini.
        // Satuan database kg dikonversi ke gram untuk tampilan.
        $beratSampahHariIni = (float) DB::table('setoran as s')
            ->join(
                'detail_setoran as ds',
                'ds.id_setoran',
                '=',
                's.id_setoran'
            )
            ->whereDate('s.tgl_setoran', today())
            ->sum(DB::raw('ds.total_berat * 1000'));

        // Jumlah nasabah berbeda yang menyetor hari ini.
        $nasabahDilayaniHariIni = Setoran::whereDate(
            'tgl_setoran',
            today()
        )
            ->distinct()
            ->count('id_pengguna_nasabah');

        // Jumlah jenis sampah berbeda yang disetor hari ini.
        $jenisSampahHariIni = DB::table('setoran as s')
            ->join(
                'detail_setoran as ds',
                'ds.id_setoran',
                '=',
                's.id_setoran'
            )
            ->whereDate('s.tgl_setoran', today())
            ->distinct()
            ->count('ds.id_jenis_sampah');

        // Total nilai seluruh setoran hari ini.
        $nilaiSetoranHariIni = (float) DB::table('setoran as s')
            ->join(
                'detail_setoran as ds',
                'ds.id_setoran',
                '=',
                's.id_setoran'
            )
            ->whereDate('s.tgl_setoran', today())
            ->sum(DB::raw(
                'ds.total_berat * 1000 * ds.harga_per_gram'
            ));

        // Jumlah pengajuan penarikan yang masih pending.
        $pendingPenarikan = Penarikan::where(
            'status',
            'pending'
        )->count();

        // ==========================================
        // GRAFIK SETORAN 7 HARI TERAKHIR
        // Satuan mengikuti data grafik sebelumnya (kg).
        // ==========================================

        $setoran7HariData = DB::table('setoran as s')
            ->join(
                'detail_setoran as ds',
                'ds.id_setoran',
                '=',
                's.id_setoran'
            )
            ->selectRaw("
                DATE(s.tgl_setoran) as tanggal,
                SUM(ds.total_berat) as total_berat
            ")
            ->whereDate(
                's.tgl_setoran',
                '>=',
                now()->subDays(6)->toDateString()
            )
            ->whereDate(
                's.tgl_setoran',
                '<=',
                now()->toDateString()
            )
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get()
            ->keyBy('tanggal');

        $setoran7Hari = collect();

        for ($i = 6; $i >= 0; $i--) {
            $tanggal = now()->subDays($i)->toDateString();

            $setoran7Hari->push([
                'tanggal' => $tanggal,
                'total_berat' => (float) (
                    $setoran7HariData[$tanggal]->total_berat ?? 0
                ),
            ]);
        }

        // ==========================================
        // KOMPOSISI JENIS SAMPAH BULAN BERJALAN
        // ==========================================

        $bulanKomposisi = request('bulan') ?: now()->format('Y-m');

        $komposisiSampah = DB::table('detail_setoran as ds')
            ->join(
                'setoran as s',
                's.id_setoran',
                '=',
                'ds.id_setoran'
            )
            ->join(
                'jenis_sampah as js',
                'js.id_jenis_sampah',
                '=',
                'ds.id_jenis_sampah'
            )
            ->selectRaw('
                js.nama_sampah,
                SUM(ds.total_berat) as total_berat
            ')
            ->whereRaw(
                "DATE_FORMAT(s.tgl_setoran, '%Y-%m') = ?",
                [$bulanKomposisi]
            )
            ->groupBy(
                'js.id_jenis_sampah',
                'js.nama_sampah'
            )
            ->orderByDesc('total_berat')
            ->get();

        // ==========================================
        // 5 TRANSAKSI SETORAN TERBARU
        // ==========================================

        $transaksiTerbaru = Setoran::with([
            'nasabah',
            'detailSetoran.jenisSampah'
        ])
            ->latest('tgl_setoran')
            ->take(5)
            ->get();

        return view('petugas.dashboard', compact(
            'notifikasi',
            'jumlahNotifikasiBelumDibaca',
            'setoranHariIni',
            'beratSampahHariIni',
            'nasabahDilayaniHariIni',
            'jenisSampahHariIni',
            'nilaiSetoranHariIni',
            'pendingPenarikan',
            'setoran7Hari',
            'komposisiSampah',
            'transaksiTerbaru'
        ));
    }

    public function profil()
{
    $user = Auth::user();

    if (!$user || $user->role !== 'petugas') {
        abort(403, 'Akses ditolak.');
    }

    $petugas = $user->petugas;

    if (!$petugas) {
        abort(403, 'Profil petugas tidak ditemukan.');
    }

    return view('petugas.profil', compact('petugas'));
}

    public function gantiPassword(Request $request)
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'petugas') {
            abort(403, 'Akses ditolak.');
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

        if (!Hash::check($validated['password_lama'], $user->password)) {
            return back()->withErrors([
                'password_lama' => 'Password saat ini tidak sesuai.',
            ]);
        }

        if (Hash::check($validated['password_baru'], $user->password)) {
            return back()->withErrors([
                'password_baru' => 'Password baru tidak boleh sama dengan password saat ini.',
            ]);
        }

        $user->update([
            'password' => Hash::make($validated['password_baru']),
        ]);

        Auth::logoutOtherDevices($validated['password_baru']);

        return back()->with('success', 'Password berhasil diperbarui!');
    }

    public function gantiEmail(Request $request)
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'petugas') {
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
            'email_baru.regex' => ' Email harus menggunakan @gmail.com dan hanya boleh berisi huruf, angka, titik, garis bawah, tanda tambah, atau tanda hubung.',
            'email_baru.required' => 'Email baru wajib diisi.',
            'email_baru.email' => 'Format email tidak valid.',
            'email_baru.max' => 'Email maksimal 255 karakter.',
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

        $user->update([
            'email' => $validated['email_baru'],
        ]);

        return back()->with('success_email', 'Email berhasil diperbarui!');
    }
}
