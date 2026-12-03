<?php

use App\Http\Controllers\Admin\HargaSampahController;
use App\Http\Controllers\Admin\JenisSampahController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Api\AdminDashboardApiController;
use App\Http\Controllers\Api\AdminKeuanganApiController;
use App\Http\Controllers\Api\NotifikasiAdminApiController;
use App\Http\Controllers\Api\NotifikasiApiController;
use App\Http\Controllers\Api\NotifikasiPetugasApiController;
use App\Http\Controllers\Api\PenarikanApiController;
use App\Http\Controllers\Api\PetugasApiController;
use App\Http\Controllers\Api\SetoranApiController;
use App\Http\Controllers\Api\UserApiController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Petugas\PetugasSetoranController;
use App\Http\Controllers\Api\NasabahHargaSampahController;
use Illuminate\Support\Facades\Route;


// ======================================================
// AUTENTIKASI
// ======================================================

Route::post('/login', [AuthController::class, 'apiLogin']);
Route::post('/login/google', [AuthController::class, 'googleLogin']);
Route::post('/register', [AuthController::class, 'apiRegister']);

// LUPA PASSWORD - OTP
Route::post('/forgot-password', [AuthController::class, 'requestOtp']);
Route::post('/verify-otp', [AuthController::class, 'verifyOtp']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);


// ======================================================
// ADMIN
// Middleware: auth:sanctum, role:admin
// ======================================================

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {

    // --------------------------------------------------
    // DASHBOARD ADMIN
    // --------------------------------------------------

    Route::get('/admin/dashboard', [
        AdminDashboardApiController::class,
        'dashboard'
    ]);

    // --------------------------------------------------
    // MANAJEMEN KEUANGAN
    // --------------------------------------------------

    Route::get('/admin/keuangan', [
        AdminKeuanganApiController::class,
        'index'
    ]);

    Route::post('/admin/keuangan', [
        AdminKeuanganApiController::class,
        'store'
    ]);

    // --------------------------------------------------
    // LAPORAN PENYERAHAN BANK SAMPAH INDUK
    // --------------------------------------------------

    Route::get('/laporan-penyerahan-induk', [
        LaporanController::class,
        'indexApi'
    ]);

    Route::get('/laporan-penyerahan-induk/data-buat', [
        LaporanController::class,
        'createApi'
    ]);

    Route::post('/laporan-penyerahan-induk', [
        LaporanController::class,
        'storeApi'
    ]);

    Route::get('/laporan-penyerahan-induk/{laporan}', [
        LaporanController::class,
        'showApi'
    ]);

    Route::put('/laporan-penyerahan-induk/{laporan}', [
        LaporanController::class,
        'updateApi'
    ]);

    Route::delete('/laporan-penyerahan-induk/{laporan}', [
        LaporanController::class,
        'destroyApi'
    ]);

    Route::patch('/laporan-penyerahan-induk/{laporan}/status', [
        LaporanController::class,
        'updateStatusApi'
    ]);

    Route::get('/laporan-penyerahan-induk/{laporan}/export-excel', [
        LaporanController::class,
        'exportExcel'
    ]);

    Route::get('/laporan-penyerahan-induk/{laporan}/export-pdf', [
        LaporanController::class,
        'exportPdf'
    ]);

    // ========== API Jenis Sampah ==========
    Route::post('/jenis-sampah', [JenisSampahController::class, 'store']);
    Route::put('/jenis-sampah/{id}', [JenisSampahController::class, 'update']);
    Route::delete('/jenis-sampah/{id}', [JenisSampahController::class, 'destroy']);
    Route::post('/jenis-sampah-dengan-harga', [JenisSampahController::class, 'storeWithHarga']);

    // ========== API Harga Sampah ==========
    Route::post('/harga-sampah', [HargaSampahController::class, 'store']);
    Route::get('/harga-sampah', [HargaSampahController::class, 'index']);
    Route::put('/harga-sampah/{id}', [HargaSampahController::class, 'update']);
    Route::delete('/harga-sampah/{id}', [HargaSampahController::class, 'destroy']);

    // ========== API Manajemen Pengguna ==========
    Route::get('/pengguna', [UserApiController::class, 'index']);
    Route::post('/pengguna', [UserApiController::class, 'store']);
    Route::put('/pengguna/{id}', [UserApiController::class, 'update']);
    Route::delete('/pengguna/{id}', [UserApiController::class, 'destroy']);
});

// ========== RIWAYAT TRANSAKSI ADMIN ==========
Route::middleware(['auth:sanctum', 'role:admin,superadmin'])->group(function () {
    Route::get('/admin/transaksi/history', [
        PetugasSetoranController::class,
        'historyApi'
    ]);

    Route::get('/admin/transaksi/history/export', [
        PetugasSetoranController::class,
        'exportRekapSetoran'
    ]);

});

// ========== API Data Jenis Sampah (Admin dan Petugas) ==========
    Route::middleware(['auth:sanctum', 'role:admin,petugas'])->group(function () {
        Route::get('/jenis-sampah', [JenisSampahController::class, 'index']);
});

// ========== API Laporan Setoran Admin ==========
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {

    // Mengambil data setoran untuk halaman laporan admin.

    Route::get('/admin/laporan/setoran', [
        LaporanController::class,
        'getSetoranApi'
    ]);

    Route::get('/admin/laporan/export-excel', [
        LaporanController::class,
        'exportExcelApi'
    ]);

    // --------------------------------------------------
    // MANAJEMEN JENIS SAMPAH
    // --------------------------------------------------

    Route::post('/jenis-sampah', [
        JenisSampahController::class,
        'store'
    ]);

    Route::put('/jenis-sampah/{id}', [
        JenisSampahController::class,
        'update'
    ]);

    Route::delete('/jenis-sampah/{id}', [
        JenisSampahController::class,
        'destroy'
    ]);

    Route::post('/jenis-sampah-dengan-harga', [
        JenisSampahController::class,
        'storeWithHarga'
    ]);

    // --------------------------------------------------
    // MANAJEMEN HARGA SAMPAH
    // --------------------------------------------------

    Route::get('/harga-sampah', [
        HargaSampahController::class,
        'index'
    ]);

    Route::post('/harga-sampah', [
        HargaSampahController::class,
        'store'
    ]);

    Route::put('/harga-sampah/{id}', [
        HargaSampahController::class,
        'update'
    ]);

    Route::delete('/harga-sampah/{id}', [
        HargaSampahController::class,
        'destroy'
    ]);

    // --------------------------------------------------
    // MANAJEMEN PENGGUNA
    // --------------------------------------------------

    Route::get('/pengguna', [
        UserApiController::class,
        'index'
    ]);

    Route::post('/pengguna', [
        UserApiController::class,
        'store'
    ]);

    Route::put('/pengguna/{id}', [
        UserApiController::class,
        'update'
    ]);

    Route::delete('/pengguna/{id}', [
        UserApiController::class,
        'destroy'
    ]);

    // --------------------------------------------------
    // NOTIFIKASI ADMIN
    // --------------------------------------------------

    Route::get('/admin/notifikasi', [
        NotifikasiAdminApiController::class,
        'index'
    ]);

    Route::put('/admin/notifikasi/{idNotifikasi}/dibaca', [
        NotifikasiAdminApiController::class,
        'tandaiDibaca'
    ]);

    Route::put('/admin/notifikasi/dibaca-semua', [
        NotifikasiAdminApiController::class,
        'tandaiSemuaDibaca'
    ]);

});


// ======================================================
// DATA JENIS SAMPAH
// Middleware: auth:sanctum, role:admin,petugas
// ======================================================

Route::middleware(['auth:sanctum', 'role:admin,petugas'])->group(function () {

    Route::get('/jenis-sampah', [
        JenisSampahController::class,
        'index'
    ]);

});


// ======================================================
// PETUGAS
// Middleware: auth:sanctum, role:petugas
// ======================================================

Route::middleware(['auth:sanctum', 'role:petugas'])->group(function () {

    // --------------------------------------------------
    // DASHBOARD PETUGAS
    // --------------------------------------------------

    Route::get('/petugas/dashboard', [
        PetugasApiController::class,
        'dashboard'
    ]);

    // --------------------------------------------------
    // MANAJEMEN SETORAN
    // --------------------------------------------------

    Route::get('/petugas/setoran', [
        SetoranApiController::class,
        'index'
    ]);

    Route::get('/petugas/setoran/{id}', [
        SetoranApiController::class,
        'show'
    ]);

    Route::post('/petugas/setoran', [
        SetoranApiController::class,
        'store'
    ]);

    // --------------------------------------------------
    // DATA NASABAH
    // --------------------------------------------------

    Route::get('/petugas/nasabah', [
        UserApiController::class,
        'nasabah'
    ]);

    Route::get('/petugas/nasabah/{id}', [
        UserApiController::class,
        'detailNasabah'
    ]);

    // --------------------------------------------------
    // MANAJEMEN PENARIKAN
    // --------------------------------------------------

    Route::get('/petugas/penarikan', [
        PenarikanApiController::class,
        'index'
    ]);

    Route::get('/petugas/penarikan/cari', [
        PenarikanApiController::class,
        'cari'
    ]);

    Route::put('/petugas/penarikan/{id}/proses', [
        PenarikanApiController::class,
        'proses'
    ]);

    // --------------------------------------------------
    // PROFIL PETUGAS
    // --------------------------------------------------

    Route::get('/petugas/profil', [
        PetugasApiController::class,
        'profil'
    ]);

    Route::put('/petugas/profil', [
        PetugasApiController::class,
        'updateProfil'
    ]);

    Route::put('/petugas/email', [PetugasApiController::class, 'updateEmail']);
    Route::put('/petugas/password', [PetugasApiController::class, 'updatePassword']);

    // ==================================================
    // NOTIFIKASI PETUGAS
    // ==================================================

    Route::get('/petugas/notifikasi', [
        NotifikasiPetugasApiController::class,
        'index'
    ]);

    Route::put('/petugas/notifikasi/{idNotifikasi}/dibaca', [
        NotifikasiPetugasApiController::class,
        'tandaiDibaca'
    ]);

    Route::put('/petugas/notifikasi/dibaca-semua', [
        NotifikasiPetugasApiController::class,
        'tandaiSemuaDibaca'
    ]);

});


// ======================================================
// NASABAH
// Middleware: auth:sanctum
// ======================================================

Route::middleware('auth:sanctum')->group(function () {

    // --------------------------------------------------
    // PENARIKAN NASABAH
    // --------------------------------------------------

    Route::post('/nasabah/penarikan', [
        PenarikanApiController::class,
        'storeNasabah'
    ]);

    Route::get('/nasabah/{id}/penarikan', [
        PenarikanApiController::class,
        'riwayatNasabah'
    ]);

    Route::put('/nasabah/{id}/penarikan/{idPenarikan}/batalkan', [
        PenarikanApiController::class,
        'batalkan'
    ]);

    Route::put('/nasabah/{id}/penarikan/{idPenarikan}', [
        PenarikanApiController::class,
        'updateNasabah'
    ]);

    // --------------------------------------------------
    // RIWAYAT SETORAN NASABAH
    // --------------------------------------------------

    Route::get('/nasabah/{id}/setoran', [
        SetoranApiController::class,
        'riwayatNasabah'
    ]);

    // --------------------------------------------------
    // PROFIL NASABAH
    // --------------------------------------------------

    Route::get('/nasabah/{id}/profil', [
        UserApiController::class,
        'profilNasabah'
    ]);

    Route::put('/nasabah/{id}/profil', [
        UserApiController::class,
        'updateProfilNasabah'
    ]);

    Route::put('/nasabah/{id}/password', [
        UserApiController::class,
        'ubahPasswordNasabah'
    ]);

    Route::post('/nasabah/{id}/foto-profil', [
        UserApiController::class,
        'uploadFotoProfilNasabah'
    ]);

    Route::delete('/nasabah/{id}/foto-profil', [
        UserApiController::class,
        'hapusFotoProfilNasabah'
    ]);

    // --------------------------------------------------
    // NOTIFIKASI NASABAH
    // --------------------------------------------------

    Route::get('/nasabah/{id}/notifikasi', [
        NotifikasiApiController::class,
        'index'
    ]);

    Route::put('/nasabah/{id}/notifikasi/dibaca-semua', [
        NotifikasiApiController::class,
        'tandaiSemuaDibaca'
    ]);

    Route::put('/nasabah/{id}/notifikasi/{idNotifikasi}/dibaca', [
        NotifikasiApiController::class,
        'tandaiDibaca'
    ]);

    // --------------------------------------------------
    // HARGA SAMPAH NASABAH
    // --------------------------------------------------

    Route::get(
        '/nasabah/harga-sampah',
        [NasabahHargaSampahController::class, 'index']
    )->middleware('role:nasabah');
});

Route::middleware('auth:sanctum')->get('/cek-role-login', function (\Illuminate\Http\Request $request) {
    return response()->json([
        'id' => $request->user()->id,
        'email' => $request->user()->email,
        'role' => $request->user()->role,
        'is_superadmin' => $request->user()->is_superadmin,
    ]);
});

// ======================================================
// PENGATURAN AKUN SUPER ADMIN
// ======================================================

Route::middleware('auth:sanctum')->group(function () {
    Route::put('/superadmin/account/email', [
        UserApiController::class,
        'updateSuperadminEmail'
    ]);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::put('/superadmin/account/password', [
        UserApiController::class,
        'updateSuperadminPassword'
    ]);
});