<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\KeuanganController;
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
// LOGIN
// ======================================================

// Menampilkan halaman login
Route::get('/login', [AuthController::class, 'showLoginForm'])
    ->name('login');

Route::get('/register', [AuthController::class, 'showRegistrationForm'])
    ->name('register');

// Memproses login
Route::middleware('guest')->group(function () {

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    // Lupa Password dengan OTP Email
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

    // Google OAuth
    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])
        ->name('auth.google');

    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])
        ->name('auth.google.callback');

});

// ======================================================
// ROUTE YANG MEMBUTUHKAN LOGIN
// ======================================================

Route::middleware('auth')->group(function () {

    // --------------------------------------------------
    // LOGOUT
    // --------------------------------------------------

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // --------------------------------------------------
    // ADMIN
    // --------------------------------------------------
    Route::middleware('role:admin')->group(function () {

    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('dashboard.admin');

    // Manajemen Keuangan Bank Sampah (khusus Admin)
    Route::get('/admin/keuangan', [KeuanganController::class, 'index'])
        ->name('admin.keuangan.index');
    Route::post('/admin/keuangan', [KeuanganController::class, 'store'])
        ->name('admin.keuangan.store');

    // ======================================================
    // LAPORAN PENYERAHAN KE BANK SAMPAH INDUK
    // ======================================================

    // Daftar laporan
    Route::get('/admin/laporan', [LaporanController::class, 'index'])
        ->name('admin.laporan');

    // Form membuat laporan
    Route::get('/admin/laporan/create', [LaporanController::class, 'create'])
        ->name('admin.laporan.create');

    // Menyimpan laporan baru
    Route::post('/admin/laporan', [LaporanController::class, 'store'])
        ->name('admin.laporan.store');

    // Export Excel laporan
    Route::get('/admin/laporan/{laporan}/export-excel', [LaporanController::class, 'exportExcel'])
        ->name('admin.laporan.export.excel');

    // Cetak laporan
    Route::get('/admin/laporan/{laporan}/print', [LaporanController::class, 'print'])
        ->name('admin.laporan.print');

    // Form edit laporan
    Route::get('/admin/laporan/{laporan}/edit', [LaporanController::class, 'edit'])
        ->name('admin.laporan.edit');

    // Memperbarui laporan
    Route::put('/admin/laporan/{laporan}', [LaporanController::class, 'update'])
        ->name('admin.laporan.update');

    // Mengubah status laporan
    Route::patch('/admin/laporan/{laporan}/status', [LaporanController::class, 'updateStatus'])
        ->name('admin.laporan.status');

    // Menghapus laporan
    Route::delete('/admin/laporan/{laporan}', [LaporanController::class, 'destroy'])
        ->name('admin.laporan.destroy');

    // Detail laporan
    Route::get('/admin/laporan/{laporan}', [LaporanController::class, 'show'])
        ->name('admin.laporan.show');

    // Kelola Sampah
    Route::get('/kelola-sampah', function () {

        if (Auth::user()?->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        return view('admin.kelola-sampah');

    })->name('kelola.sampah');

    // Kelola Pengguna
    Route::get('/admin/kelola-pengguna', [UserController::class, 'index'])
        ->name('admin.users.index');

    Route::post('/admin/kelola-pengguna', [UserController::class, 'store'])
        ->name('admin.users.store');

    Route::put('/admin/kelola-pengguna/{id}', [UserController::class, 'update'])
        ->name('admin.users.update');

    Route::delete('/admin/kelola-pengguna/{id}', [UserController::class, 'destroy'])
        ->name('admin.users.destroy');
    
    Route::get('/admin/transaksi/history', [PetugasSetoranController::class, 'history'])
        ->name('admin.transaksi.history');

    }); // akhir route khusus Admin

    // --------------------------------------------------
    // PETUGAS
    // --------------------------------------------------
    Route::middleware('role:petugas')->group(function () {

    Route::get('/petugas/dashboard', [PetugasDashboardController::class, 'index'])
        ->name('petugas.dashboard');

    // Halaman setor sampah
    Route::get('/petugas/setoran', [PetugasSetoranController::class, 'create'])
        ->name('petugas.setoran.create');

    // Proses simpan setoran multi-jenis
    Route::post('/petugas/setoran', [PetugasSetoranController::class, 'store'])
        ->name('petugas.setoran.store');

    // Preview setoran
    Route::match(['GET', 'POST'], '/petugas/setoran/preview', [PetugasSetoranController::class, 'preview'])
        ->name('petugas.setoran.preview');

    // Riwayat transaksi nasabah
    Route::get('/petugas/transaksi/history', [PetugasSetoranController::class, 'history'])
        ->name('petugas.transaksi.history');

    Route::post('/petugas/notifikasi/baca', [NotifikasiController::class, 'baca'])
        ->name('petugas.notifikasi.baca');

    // --------------------------------------------------
    // PENARIKAN SALDO
    // --------------------------------------------------

    Route::get('/petugas/penarikan', [PetugasPenarikanController::class, 'index'])
        ->name('petugas.penarikan.index');

    Route::match(['GET', 'POST'], '/petugas/penarikan/search', [PetugasPenarikanController::class, 'search'])
        ->name('petugas.penarikan.search');

    Route::post('/petugas/penarikan/{id}/verify', [PetugasPenarikanController::class, 'verify'])
        ->name('petugas.penarikan.verify');

    }); // akhir route khusus Petugas

    // --------------------------------------------------
    // NASABAH,
    // --------------------------------------------------
    Route::middleware('role:nasabah')->group(function () {

    Route::get('/nasabah/dashboard', [NasabahDashboardController::class, 'index'])
        ->name('nasabah.dashboard');

    Route::get('/nasabah/harga-sampah', [HargaSampahController::class, 'index'])
        ->name('nasabah.harga-sampah');

    Route::get('/nasabah/penarikan', [PenarikanController::class, 'create'])
        ->name('nasabah.penarikan.create');

    Route::get('/nasabah/penarikan/riwayat', [PenarikanController::class, 'riwayat'])
        ->name('nasabah.penarikan.riwayat');

    Route::post('/nasabah/penarikan', [PenarikanController::class, 'store'])
        ->name('nasabah.penarikan.store');

    Route::get('/nasabah/riwayat', [NasabahDashboardController::class, 'riwayat'])
        ->name('nasabah.riwayat');

    Route::get('/nasabah/riwayat/{id}', [NasabahDashboardController::class, 'detail'])
        ->name('nasabah.riwayat.detail');

    Route::get('/nasabah/penarikan/{id}/edit', [PenarikanController::class, 'edit'])
        ->name('nasabah.penarikan.edit');

    Route::put('/nasabah/penarikan/{id}', [PenarikanController::class, 'update'])
        ->name('nasabah.penarikan.update');

    Route::delete('/nasabah/penarikan/{id}', [PenarikanController::class, 'destroy'])
        ->name('nasabah.penarikan.destroy');

    Route::get('/nasabah/profil', [NasabahDashboardController::class, 'profil'])
        ->name('nasabah.profil');

    Route::post('/nasabah/notifikasi/baca', [NasabahDashboardController::class, 'bacaNotifikasi'])
        ->name('nasabah.notifikasi.baca');
    }); // akhir route khusus Nasabah
});
