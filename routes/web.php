<?php

use App\Http\Controllers\Admin\AccountSettingController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\KeuanganController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Nasabah\HargaSampahController;
use App\Http\Controllers\Nasabah\NasabahDashboardController;
use App\Http\Controllers\Nasabah\PenarikanController;
use App\Http\Controllers\Petugas\NotifikasiController;
use App\Http\Controllers\Petugas\PetugasDashboardController;
use App\Http\Controllers\Petugas\PetugasPenarikanController;
use App\Http\Controllers\Petugas\PetugasSetoranController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


// ======================================================
// REDIRECT UTAMA
// ======================================================

Route::get('/', function () {
    return redirect()->route('login');
});

// ======================================================
// INFORMASI DOWNLOAD APLIKASI
// ======================================================

Route::get('/aplikasi', function () {
    return view('aplikasi');
})->name('aplikasi');


// ======================================================
// AUTENTIKASI
// ======================================================

// Halaman login dan register

Route::get('/login', [AuthController::class, 'showLoginForm'])
    ->name('login');

Route::get('/register', [AuthController::class, 'showRegistrationForm'])
    ->name('register');


// Proses autentikasi untuk pengunjung

Route::middleware('guest')->group(function () {

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    // --------------------------------------------------
    // LUPA PASSWORD DAN OTP EMAIL
    // --------------------------------------------------

    Route::get('/forgot-password', fn () => view('auth.forgot-password'))
        ->name('password.request');

    Route::post('/forgot-password', [AuthController::class, 'requestOtp'])
        ->middleware('throttle:6,1')
        ->name('password.email');

    Route::get('/reset-password', fn () => view('auth.reset-password', [
        'email' => request()->query('email'),
    ]))
        ->name('password.reset');

    Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])
        ->middleware('throttle:6,1')
        ->name('password.otp.verify');

    Route::post('/reset-password', [AuthController::class, 'resetPassword'])
        ->middleware('throttle:6,1')
        ->name('password.update');

    // --------------------------------------------------
    // GOOGLE OAUTH
    // --------------------------------------------------

    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])
        ->name('auth.google');

    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])
        ->name('auth.google.callback');

});


// ======================================================
// ROUTE PENGGUNA TERAUTENTIKASI
// Middleware: auth
// ======================================================

Route::middleware(['auth', 'active'])->group(function () {

    // --------------------------------------------------
    // LOGOUT
    // --------------------------------------------------

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Download Aplikasi SIRAYA
    Route::get('/aplikasi/download', function () {
        $path = public_path('aplikasi/SIRAYA.apk');

        if (!file_exists($path)) {
            abort(404, 'File aplikasi tidak ditemukan.');
        }

        return response()->download($path, 'SIRAYA.apk');
    })->name('aplikasi.download');


    // ==================================================
    // ADMIN
    // Middleware: role:admin
    // ==================================================

    Route::middleware('role:admin')->group(function () {

        // --------------------------------------------------
        // PENGATURAN AKUN SUPER ADMIN
        // --------------------------------------------------

        Route::get('/admin/pengaturan-akun', [AccountSettingController::class, 'show'])
            ->name('admin.pengaturan-akun');

        Route::put('/admin/pengaturan-akun/email', [AccountSettingController::class, 'updateEmail'])
            ->name('admin.pengaturan-akun.email');

        Route::put('/admin/pengaturan-akun/password', [AccountSettingController::class, 'updatePassword'])
            ->name('admin.pengaturan-akun.password');


        // --------------------------------------------------
        // DASHBOARD ADMIN
        // --------------------------------------------------

        Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard.admin');


        // --------------------------------------------------
        // MANAJEMEN KEUANGAN
        // --------------------------------------------------

        Route::get('/admin/keuangan', [KeuanganController::class, 'index'])
            ->name('admin.keuangan.index');

        Route::post('/admin/keuangan', [KeuanganController::class, 'store'])
            ->name('admin.keuangan.store');


        // --------------------------------------------------
        // LAPORAN PENYERAHAN BANK SAMPAH INDUK
        // --------------------------------------------------

        Route::get('/admin/laporan', [LaporanController::class, 'index'])
            ->name('admin.laporan');

        Route::get('/admin/laporan/create', [LaporanController::class, 'create'])
            ->name('admin.laporan.create');

        Route::post('/admin/laporan', [LaporanController::class, 'store'])
            ->name('admin.laporan.store');

        Route::get('/admin/laporan/{laporan}/export-excel', [LaporanController::class, 'exportExcel'])
            ->name('admin.laporan.export.excel');

        Route::get('/admin/laporan/{laporan}/print', [LaporanController::class, 'print'])
            ->name('admin.laporan.print');

        Route::get('/admin/laporan/{laporan}/edit', [LaporanController::class, 'edit'])
            ->name('admin.laporan.edit');

        Route::put('/admin/laporan/{laporan}', [LaporanController::class, 'update'])
            ->name('admin.laporan.update');

        Route::patch('/admin/laporan/{laporan}/status', [LaporanController::class, 'updateStatus'])
            ->name('admin.laporan.status');

        Route::delete('/admin/laporan/{laporan}', [LaporanController::class, 'destroy'])
            ->name('admin.laporan.destroy');

        Route::get('/admin/laporan/{laporan}', [LaporanController::class, 'show'])
            ->name('admin.laporan.show');


        // --------------------------------------------------
        // KELOLA JENIS DAN HARGA SAMPAH
        // --------------------------------------------------

        Route::get('/kelola-sampah', function () {

            if (! in_array(strtolower((string) Auth::user()?->role), ['admin', 'superadmin'], true)) {
                abort(403, 'Akses ditolak.');
            }

            return view('admin.kelola-sampah');

        })->name('kelola.sampah');


        // --------------------------------------------------
        // MANAJEMEN PENGGUNA
        // --------------------------------------------------

        Route::get('/admin/kelola-pengguna', [UserController::class, 'index'])
            ->name('admin.users.index');

        Route::post('/admin/kelola-pengguna', [UserController::class, 'store'])
            ->name('admin.users.store');

        Route::put('/admin/kelola-pengguna/{id}', [UserController::class, 'update'])
            ->name('admin.users.update');

        Route::delete('/admin/kelola-pengguna/{id}', [UserController::class, 'destroy'])
            ->name('admin.users.destroy');


        // --------------------------------------------------
        // RIWAYAT TRANSAKSI
        // --------------------------------------------------

        Route::get('/admin/transaksi/history', [PetugasSetoranController::class, 'history'])
            ->name('admin.transaksi.history');

        Route::get('/admin/transaksi/history/export', [PetugasSetoranController::class, 'exportRekapSetoran'])
            ->name('admin.transaksi.history.export');

    });


    // ==================================================
    // PETUGAS
    // Middleware: role:petugas
    // ==================================================

    Route::middleware('role:petugas')->group(function () {

        // --------------------------------------------------
        // PROFIL DAN KEAMANAN AKUN PETUGAS
        // --------------------------------------------------

        Route::middleware('auth.session')->group(function () {

            Route::get('/petugas/profil', [PetugasDashboardController::class, 'profil'])
                ->name('petugas.profil');

            Route::put('/petugas/profil/ganti-password', [PetugasDashboardController::class, 'gantiPassword'])
                ->middleware('throttle:5,1')
                ->name('petugas.profil.ganti-password');

            Route::put('/petugas/profil/ganti-email', [PetugasDashboardController::class, 'gantiEmail'])
                ->middleware('throttle:5,1')
                ->name('petugas.profil.ganti-email');

        });

        // --------------------------------------------------
        // DASHBOARD PETUGAS
        // --------------------------------------------------

        Route::get('/petugas/dashboard', [PetugasDashboardController::class, 'index'])
            ->name('petugas.dashboard');


        // --------------------------------------------------
        // MANAJEMEN SETORAN
        // --------------------------------------------------

        Route::get('/petugas/setoran', [PetugasSetoranController::class, 'create'])
            ->name('petugas.setoran.create');

        Route::post('/petugas/setoran', [PetugasSetoranController::class, 'store'])
            ->name('petugas.setoran.store');

        Route::match(['GET', 'POST'], '/petugas/setoran/preview', [PetugasSetoranController::class, 'preview'])
            ->name('petugas.setoran.preview');


        // --------------------------------------------------
        // RIWAYAT TRANSAKSI
        // --------------------------------------------------

        Route::get('/petugas/transaksi/history', [PetugasSetoranController::class, 'history'])
            ->name('petugas.transaksi.history');

        Route::get('/petugas/transaksi/history/export', [PetugasSetoranController::class, 'exportRekapSetoran'])
            ->name('petugas.transaksi.history.export');


        // --------------------------------------------------
        // NOTIFIKASI PETUGAS
        // --------------------------------------------------

        Route::post('/petugas/notifikasi/baca', [NotifikasiController::class, 'baca'])
            ->name('petugas.notifikasi.baca');

        Route::post('/petugas/notifikasi/{idNotifikasi}/baca-satu', [NotifikasiController::class, 'bacaSatu'])
            ->name('petugas.notifikasi.baca.satu');
        // --------------------------------------------------
        // MANAJEMEN PENARIKAN
        // --------------------------------------------------

        Route::get('/petugas/penarikan', [PetugasPenarikanController::class, 'index'])
            ->name('petugas.penarikan.index');

        Route::match(['GET', 'POST'], '/petugas/penarikan/search', [PetugasPenarikanController::class, 'search'])
            ->name('petugas.penarikan.search');

        Route::post('/petugas/penarikan/{id}/verify', [PetugasPenarikanController::class, 'verify'])
            ->name('petugas.penarikan.verify');

    });


    // ==================================================
    // NASABAH
    // Middleware: role:nasabah
    // ==================================================

    Route::middleware(['role:nasabah', 'nasabah.password'])->group(function () {

        // --------------------------------------------------
        // DASHBOARD NASABAH
        // --------------------------------------------------

        Route::get('/nasabah/dashboard', [NasabahDashboardController::class, 'index'])
            ->name('nasabah.dashboard');


        // --------------------------------------------------
        // INFORMASI HARGA SAMPAH
        // --------------------------------------------------

        Route::get('/nasabah/harga-sampah', [HargaSampahController::class, 'index'])
            ->name('nasabah.harga-sampah');


        // --------------------------------------------------
        // MANAJEMEN PENARIKAN
        // --------------------------------------------------

        Route::get('/nasabah/penarikan', [PenarikanController::class, 'create'])
            ->name('nasabah.penarikan.create');

        Route::get('/nasabah/penarikan/riwayat', [PenarikanController::class, 'riwayat'])
            ->name('nasabah.penarikan.riwayat');

        Route::post('/nasabah/penarikan', [PenarikanController::class, 'store'])
            ->name('nasabah.penarikan.store');

        Route::get('/nasabah/penarikan/{id}/edit', [PenarikanController::class, 'edit'])
            ->name('nasabah.penarikan.edit');

        Route::put('/nasabah/penarikan/{id}', [PenarikanController::class, 'update'])
            ->name('nasabah.penarikan.update');

        Route::delete('/nasabah/penarikan/{id}', [PenarikanController::class, 'destroy'])
            ->name('nasabah.penarikan.destroy');


        // --------------------------------------------------
        // RIWAYAT SETORAN
        // --------------------------------------------------

        Route::get('/nasabah/riwayat', [NasabahDashboardController::class, 'riwayat'])
            ->name('nasabah.riwayat');

        Route::get('/nasabah/riwayat/{id}', [NasabahDashboardController::class, 'detail'])
            ->name('nasabah.riwayat.detail');


        // --------------------------------------------------
        // PROFIL NASABAH
        // --------------------------------------------------

        Route::middleware('auth.session')->group(function () {

            Route::get('/nasabah/profil', [NasabahDashboardController::class, 'profil'])
                ->name('nasabah.profil');

            Route::put('/nasabah/profil/ganti-nama', [NasabahDashboardController::class, 'gantiNama'])
                ->middleware('throttle:5,1')
                ->name('nasabah.profil.ganti-nama');

            Route::put('/nasabah/profil/ganti-password', [NasabahDashboardController::class, 'gantiPassword'])
                ->middleware('throttle:5,1')
                ->name('nasabah.profil.ganti-password');

            Route::put('/nasabah/profil/ganti-email', [NasabahDashboardController::class, 'gantiEmail'])
                ->middleware('throttle:5,1')
                ->name('nasabah.profil.ganti-email');

        });

        // --------------------------------------------------
        // NOTIFIKASI NASABAH
        // --------------------------------------------------

        Route::post('/nasabah/notifikasi/baca', [NasabahDashboardController::class, 'bacaNotifikasi'])
            ->name('nasabah.notifikasi.baca');

        Route::post('/nasabah/notifikasi/{idNotifikasi}/baca-satu', [NasabahDashboardController::class, 'bacaSatuNotifikasi'])
            ->name('nasabah.notifikasi.baca.satu');

    });

});
