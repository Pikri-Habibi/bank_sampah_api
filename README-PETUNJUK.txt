# SIRAYA ULID migration package

Package ini dibuat dari migration, Models, dan Controllers yang dikirim pengguna.
Target: seluruh tabel aplikasi SIRAYA memakai ULID untuk primary key dan semua kolom ID yang merujuk ke primary key tersebut.

## Isi
- `database/migrations/`: 36 migration yang disesuaikan.
- `app/Models/`: 16 model dengan trait `HasUlids`.
- `app/Http/Controllers/`: controller yang dikirim, dengan penyesuaian ID yang teridentifikasi.
- `database/seeders/SuperAdminSeeder.php`: seeder akun Super Admin.

## Catatan skema
- Tabel Laravel seperti `jobs`, `failed_jobs`, `cache`, dan tabel `migrations` tetap mempertahankan PK bawaan.
- `personal_access_tokens.tokenable_id` memakai `ulidMorphs()` karena menunjuk ke `users.id`.
- `sessions.user_id` memakai ULID karena menyimpan ID user.
- `saldo_kas.id` tetap angka 1 sebagai primary key tetap, bukan AUTO_INCREMENT.
- Kolom ID notifikasi dan `email_otps.id` menggunakan ULID.
- `harga_sampah.id_pengguna_admin` dan `penarikan.id_petugas` menggunakan ULID.
- Beberapa kolom notifikasi tidak diberi constraint FK pada migration asal; tipe datanya disamakan menjadi ULID tanpa menambah aturan delete baru.

## PENTING sebelum dipakai
1. Buat salinan/backup folder backend lokal dan pastikan file SQL backup database masih tersedia.
2. Jangan menerapkan paket ini ke hosting/production.
3. Paket ini disusun dari 36 migration dan source model/controller yang tersedia, tetapi belum dapat dijalankan terhadap database MySQL milikmu dari lingkungan ini. Wajib uji di lokal terlebih dahulu.
4. Sebelum `migrate:fresh`, pastikan `.env` lokal menunjuk ke database `bank_sampah` yang benar. Perintah tersebut menghapus seluruh tabel beserta datanya lalu membangun ulang tabel dari migration.
5. Cek bahwa seluruh nama tabel dan kolom di file `.env`/database sesuai dengan konfigurasi lokalmu.

## Pasang file
Ekstrak isi ZIP ke root project Laravel, izinkan overwrite pada:
- `database/migrations`
- `app/Models`
- `app/Http/Controllers`
- `database/seeders/SuperAdminSeeder.php`

Jangan hapus migration Laravel bawaan dari paket.

## Seeder Super Admin
Seeder dijalankan langsung dengan `php artisan db:seed --class=SuperAdminSeeder`, jadi tidak perlu mengubah `DatabaseSeeder.php`.

Tambahkan ke `.env` lokal (gunakan password kuat milikmu sendiri):

```dotenv
SIRAYA_SUPERADMIN_EMAIL=superadmin@gmail.com
SIRAYA_SUPERADMIN_PASSWORD=GANTI_DENGAN_PASSWORD_KUAT
SIRAYA_SUPERADMIN_NAME=Super Admin
SIRAYA_SUPERADMIN_PHONE=-
```

Jangan commit `.env` ke GitHub.

## Urutan uji lokal
Jalankan satu per satu dari root project:

```powershell
php artisan optimize:clear
php artisan migrate:fresh
php artisan db:seed --class=SuperAdminSeeder
php artisan migrate:status
```

`migrate:fresh` menghapus data dan membuat ulang tabel. Jangan jalankan sampai yakin `.env` mengarah ke database lokal yang benar.

Setelah migrasi:
```powershell
php artisan route:list
php artisan test
```

Lalu tes login admin, dashboard, CRUD jenis sampah, harga, pengguna, setoran, penarikan, notifikasi, transaksi keuangan, dan laporan.

## Pekerjaan lanjutan wajib
- Audit `routes/`, `database/factories/`, seeder lain, Jobs/Notifications/Policies, Blade views, exports, dan service classes yang mungkin membaca ID sebagai integer.
- Audit Flutter: ubah model ID dari `int` menjadi `String`, hilangkan `int.parse` untuk ID, dan pastikan JSON/API menerima ULID.
- Seeder ini membuat `users` role `admin`, `is_superadmin=true`, dan profil `admin`. Pastikan email dan password sesuai yang ingin dipakai.
- Uji token Sanctum dan database session setelah login karena `tokenable_id` dan `sessions.user_id` sekarang ULID.
