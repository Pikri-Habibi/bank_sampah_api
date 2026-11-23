<?php

use App\Http\Controllers\Admin\HargaSampahController;
use App\Http\Controllers\Admin\JenisSampahController;
use App\Http\Controllers\Api\AdminDashboardApiController;
use App\Http\Controllers\Api\AdminKeuanganApiController;
use App\Http\Controllers\Api\NotifikasiAdminApiController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Api\NotifikasiApiController;
use App\Http\Controllers\Api\PenarikanApiController;
use App\Http\Controllers\Api\PetugasApiController;
use App\Http\Controllers\Api\SetoranApiController;
use App\Http\Controllers\Api\UserApiController;
use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;


// ========== API Login ==========
Route::post('/login', [AuthController::class, 'apiLogin']);

Route::post('/login/google', [AuthController::class, 'googleLogin']);

// ========== API ADMIN (khusus admin terautentikasi) ==========
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    // ========== API Dashboard Admin ==========
    Route::get(
        '/admin/dashboard',
        [AdminDashboardApiController::class, 'dashboard']
    );
    Route::get('/admin/keuangan', [AdminKeuanganApiController::class, 'index']);
    Route::post('/admin/keuangan', [AdminKeuanganApiController::class, 'store']);

    // ========== API LAPORAN PENYERAHAN BANK SAMPAH INDUK ==========

    Route::get('/laporan-penyerahan-induk', [
        LaporanController::class, 'indexApi'
    ]);

    Route::get('/laporan-penyerahan-induk/data-buat', [
        LaporanController::class, 'createApi'
    ]);

    Route::post('/laporan-penyerahan-induk', [
        LaporanController::class, 'storeApi'
    ]);

    Route::get('/laporan-penyerahan-induk/{laporan}', [
        LaporanController::class, 'showApi'
    ]);

    Route::put('/laporan-penyerahan-induk/{laporan}', [
        LaporanController::class, 'updateApi'
    ]);

    Route::delete('/laporan-penyerahan-induk/{laporan}', [
    LaporanController::class, 'destroyApi'
    ]);

    Route::patch('/laporan-penyerahan-induk/{laporan}/status', [
        LaporanController::class, 'updateStatusApi'
    ]);

    Route::get('/laporan-penyerahan-induk/{laporan}/export-excel', [
        LaporanController::class, 'exportExcel'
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

    // Mengunduh laporan setoran dalam format Excel.
    Route::get('/admin/laporan/export-excel', [
        LaporanController::class,
        'exportExcelApi'
    ]);
});

// ========== API Petugas ==========
Route::middleware(['auth:sanctum', 'role:petugas'])->group(function () {
    Route::get('/petugas/dashboard', [PetugasApiController::class, 'dashboard']);

    Route::get('/petugas/setoran', [SetoranApiController::class, 'index']);
    Route::get('/petugas/setoran/{id}', [SetoranApiController::class, 'show']);
    Route::post('/petugas/setoran', [SetoranApiController::class, 'store']);

    Route::get('/petugas/nasabah', [UserApiController::class, 'nasabah']);
    Route::get('/petugas/nasabah/{id}', [UserApiController::class, 'detailNasabah']);

    Route::get('/petugas/penarikan', [PenarikanApiController::class, 'index']);
    Route::get('/petugas/penarikan/cari', [PenarikanApiController::class, 'cari']);
    Route::put('/petugas/penarikan/{id}/proses', [PenarikanApiController::class, 'proses']);
});


// ========== API Penarikan Nasabah ==========
Route::middleware('auth:sanctum')->group(function () {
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
        PenarikanApiController::class, 'updateNasabah'
    ]);

    // ========== API Riwayat Setoran Nasabah ==========
    Route::get('/nasabah/{id}/setoran', [
        SetoranApiController::class,
        'riwayatNasabah'
    ]);
});

// ========== API Profil Nasabah ==========
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/nasabah/{id}/profil', [UserApiController::class, 'profilNasabah']);
    Route::put('/nasabah/{id}/profil', [UserApiController::class, 'updateProfilNasabah']);
    Route::put('/nasabah/{id}/password', [UserApiController::class, 'ubahPasswordNasabah']);
    Route::post('/nasabah/{id}/foto-profil', [UserApiController::class, 'uploadFotoProfilNasabah']);
    Route::delete('/nasabah/{id}/foto-profil', [UserApiController::class, 'hapusFotoProfilNasabah']);
});

// ========== API Notifikasi Nasabah ==========
Route::middleware('auth:sanctum')->group(function () {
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
});

// ========== API Notifikasi Admin ==========
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/admin/notifikasi', [NotifikasiAdminApiController::class, 'index']);
    Route::put('/admin/notifikasi/{idNotifikasi}/dibaca', [NotifikasiAdminApiController::class, 'tandaiDibaca']);
    Route::put('/admin/notifikasi/dibaca-semua', [NotifikasiAdminApiController::class, 'tandaiSemuaDibaca']);
});
