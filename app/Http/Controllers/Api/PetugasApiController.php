<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Nasabah;
use App\Models\Penarikan;
use App\Models\Setoran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PetugasApiController extends Controller
{
    public function dashboard(Request $request)
    {
        $petugas = $request->user()->petugas;

        if (!$petugas) {
            return response()->json([
                'success' => false,
                'message' => 'Profil petugas tidak ditemukan.',
            ], 403);
        }

        // ========================================================
        // RINGKASAN DASHBOARD
        // ========================================================

        $totalNasabah = Nasabah::count();

        $totalSaldoNasabah = (float) Nasabah::sum('saldo');

        $saldoKas = (float) (
            DB::table('saldo_kas')
                ->where('id', 1)
                ->value('saldo_terkini') ?? 0
        );

        // ========================================================
        // STATISTIK SETORAN HARI INI
        // ========================================================

        $setoranHariIni = Setoran::whereDate(
            'tgl_setoran',
            today()
        )->count();

        // Nasabah berbeda yang dilayani hari ini.
        $nasabahDilayaniHariIni = Setoran::whereDate(
            'tgl_setoran',
            today()
        )
            ->distinct()
            ->count('id_pengguna_nasabah');

        // Jenis sampah berbeda yang disetor hari ini.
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

        // ========================================================
        // STATISTIK PENARIKAN
        // ========================================================

        $penarikanHariIni = Penarikan::whereDate(
            'created_at',
            today()
        )->count();

        $pendingPenarikan = Penarikan::where(
            'status',
            'pending'
        )->count();

        // ========================================================
        // BERAT SAMPAH HARI INI
        // Database: KG
        // Response API: GRAM
        // ========================================================

        $beratSampahHariIni = (float) DB::table('setoran as s')
            ->join(
                'detail_setoran as ds',
                'ds.id_setoran',
                '=',
                's.id_setoran'
            )
            ->whereDate('s.tgl_setoran', today())
            ->sum(DB::raw('ds.total_berat * 1000'));

        // ========================================================
        // NILAI SETORAN HARI INI
        // ========================================================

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

        // ========================================================
        // GRAFIK SETORAN 7 HARI TERAKHIR
        // Satuan: KG
        // ========================================================

        $dataSetoran7Hari = DB::table('setoran as s')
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
            ->whereBetween('s.tgl_setoran', [
                now()->subDays(6)->startOfDay(),
                now()->endOfDay(),
            ])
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
                    $dataSetoran7Hari[$tanggal]->total_berat ?? 0
                ),
            ]);
        }

        // ========================================================
        // KOMPOSISI JENIS SAMPAH
        // Satuan: KG
        // ========================================================

        $bulanKomposisi = $request->input(
            'bulan',
            now()->format('Y-m')
        );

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
            ->selectRaw("
                js.nama_sampah,
                SUM(ds.total_berat) as total_berat
            ")
            ->whereRaw(
                (DB::getDriverName() === 'sqlite'
                    ? "strftime('%Y-%m', s.tgl_setoran)"
                    : "DATE_FORMAT(s.tgl_setoran, '%Y-%m')"
                ) . ' = ?',
                [$bulanKomposisi]
            )
            ->groupBy(
                'js.id_jenis_sampah',
                'js.nama_sampah'
            )
            ->orderByDesc('total_berat')
            ->get()
            ->map(function ($item) {
                return [
                    'nama_sampah' => $item->nama_sampah,
                    'total_berat' => (float) $item->total_berat,
                ];
            });

        // ========================================================
        // RESPONSE API
        // ========================================================

        return response()->json([
            'success' => true,
            'data' => [
                'total_nasabah' => $totalNasabah,
                'total_saldo_nasabah' => $totalSaldoNasabah,
                'kas_bank_sampah' => $saldoKas,

                'total_setoran' => Setoran::count(),
                'total_penarikan' => Penarikan::count(),

                'setoran_hari_ini' => $setoranHariIni,
                'nasabah_dilayani_hari_ini' => $nasabahDilayaniHariIni,
                'jenis_sampah_hari_ini' => $jenisSampahHariIni,

                'penarikan_hari_ini' => $penarikanHariIni,

                'nilai_setoran_hari_ini' => $nilaiSetoranHariIni,

                // Sudah dalam gram.
                'berat_sampah_hari_ini' => $beratSampahHariIni,

                'total_pending' => $pendingPenarikan,

                'setoran_7_hari' => $setoran7Hari,
                'komposisi_sampah' => $komposisiSampah,

                'bulan_komposisi' => $bulanKomposisi,

                'id_pengguna_petugas' => $petugas->id_pengguna_petugas,
            ],
        ]);
    }

    public function profil(Request $request)
    {
        $user = $request->user();
        $petugas = $user->petugas;

        if (!$petugas) {
            return response()->json([
                'success' => false,
                'message' => 'Profil petugas tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id_pengguna_petugas' => $petugas->id_pengguna_petugas,
                'nama_lengkap' => $petugas->nama_lengkap,
                'no_telepon' => $petugas->no_telepon,
                'email' => $user->email,
                'role' => $user->role,
            ],
        ]);
    }

    public function updateProfil(Request $request)
    {
        $user = $request->user();
        $petugas = $user->petugas;

        if (!$petugas) {
            return response()->json([
                'success' => false,
                'message' => 'Profil petugas tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
        'nama_lengkap' => 'required|string|max:255',
        'no_telepon' => 'required|string|max:20',
    ], [
        'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
        'nama_lengkap.max' => 'Nama lengkap maksimal 255 karakter.',
        'no_telepon.required' => 'Nomor telepon wajib diisi.',
        'no_telepon.max' => 'Nomor telepon maksimal 20 karakter.',
    ]);

        $petugas->update([
            'nama_lengkap' => $validated['nama_lengkap'],
            'no_telepon' => $validated['no_telepon'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diperbarui.',
            'data' => [
                'id_pengguna_petugas' => $petugas->id_pengguna_petugas,
                'nama_lengkap' => $petugas->nama_lengkap,
                'no_telepon' => $petugas->no_telepon,
                'email' => $user->email,
                'role' => $user->role,
            ],
        ]);
    }

    // ==========================================================
    // UPDATE EMAIL PETUGAS
    // ==========================================================

    public function updateEmail(Request $request)
    {
        $user = $request->user();

        if (!$user->petugas) {
            return response()->json([
                'success' => false,
                'message' => 'Profil petugas tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'current_password' => 'required|string',
        ], [
            'email.required' => 'Email baru wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan akun lain.',
            'current_password.required' => 'Password saat ini wajib diisi.',
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Password saat ini tidak sesuai.',
            ], 422);
        }

        $user->email = $validated['email'];
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Email berhasil diperbarui.',
            'data' => [
                'email' => $user->email,
            ],
        ]);
    }

    // ==========================================================
    // UPDATE PASSWORD PETUGAS
    // ==========================================================

    public function updatePassword(Request $request)
    {
        $user = $request->user();

        if (!$user->petugas) {
            return response()->json([
                'success' => false,
                'message' => 'Profil petugas tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'new_password.required' => 'Password baru wajib diisi.',
            'new_password.min' => 'Password baru minimal 8 karakter.',
            'new_password.confirmed' => 'Konfirmasi password baru tidak sesuai.',
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Password saat ini tidak sesuai.',
            ], 422);
        }

        if (Hash::check($validated['new_password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Password baru tidak boleh sama dengan password saat ini.',
            ], 422);
        }

        // Model User menggunakan cast password => hashed.
        $user->password = $validated['new_password'];
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Password berhasil diperbarui.',
        ]);
    }
}
