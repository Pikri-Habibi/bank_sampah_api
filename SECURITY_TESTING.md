# Security Testing Guide

Panduan ini adalah checklist pengujian keamanan untuk aplikasi Bank Sampah Resik Berdaya. Jalankan pengujian di local/staging dengan data uji, bukan pada production, kecuali sudah ada persetujuan dan jadwal khusus.

## Aturan keselamatan pengujian

- Jangan commit `.env`, credential Google, password, private key, cookie session, Sanctum token, atau Google ID Token.
- Jangan menyalin ID Token lengkap ke issue, chat, screenshot, atau log. Jika perlu membuktikan claim, catat hanya `aud`, `iss`, `email_verified`, dan email yang sudah disamarkan.
- Gunakan akun, email, file, dan record khusus pengujian.
- Jangan menjalankan destructive test pada database production.
- Simpan bukti berupa status HTTP, response field yang relevan, timestamp, dan correlation/request ID—bukan secret atau token.
- Untuk pengujian rate limit atau upload, batasi jumlah request dan ukuran file agar tidak mengganggu layanan.

## Cara mencatat hasil

Gunakan status berikut:

- `PASS`: kontrol bekerja sesuai expected result.
- `FAIL`: kontrol tidak bekerja atau response membocorkan informasi sensitif.
- `BLOCKED`: belum dapat diuji karena environment, credential uji, atau dependency belum tersedia.
- `N/A`: tidak berlaku; tulis alasannya.

Template hasil per test case:

```markdown
### SEC-XXX — Judul pengujian
- Tanggal/waktu:
- Tester:
- Environment/commit:
- URL/route:
- Preconditions:
- Langkah ringkas:
- Expected result:
- Actual result:
- Status: PASS | FAIL | BLOCKED | N/A
- Evidence aman:
- Severity jika gagal:
- Issue/owner:
```

Jangan menempelkan body request yang berisi password/token. Gunakan redaksi seperti `[REDACTED]`.

## Persiapan environment

Jalankan sebelum pengujian:

```bash
php artisan optimize:clear
php artisan migrate:fresh --seed   # hanya database testing/local yang boleh di-reset
php artisan route:list --except-vendor
php artisan config:show app.env
composer audit
npm audit --audit-level=high
```

Pastikan server lokal yang akan diuji jelas:

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

Catat base URL, commit SHA, PHP/Laravel version, database, dan versi package pada laporan.

## Prioritas pengujian

### P0 — Autentikasi dan Google Login

| ID | Skenario | Langkah | Expected result |
|---|---|---|---|
| SEC-AUTH-001 | Login password valid | Kirim credential akun uji yang valid melalui form/API yang sesuai | Login berhasil, session/token dibuat, dan response tidak memuat password |
| SEC-AUTH-002 | Password salah | Kirim password salah berulang secara terbatas | Ditolak; pesan tidak mengungkap apakah email terdaftar; rate limit aktif |
| SEC-AUTH-003 | Field login kosong/malformed | Kirim payload kosong, email invalid, dan field tambahan | `422`/response validasi sesuai kontrak; tidak ada exception atau stack trace |
| SEC-GOOGLE-001 | Web OAuth berhasil | Buka `/auth/google`, selesaikan consent dengan akun uji | Redirect ke Google lalu callback; session Laravel dibuat |
| SEC-GOOGLE-002 | Callback OAuth gagal | Gunakan callback tanpa `code`, `state` invalid, atau user menolak consent | Login ditolak dengan aman; tidak ada login paksa atau stack trace |
| SEC-GOOGLE-003 | API tanpa ID Token | `POST /api/login/google` dengan `{}` | `422`; tidak membuat user/session/token |
| SEC-GOOGLE-004 | API dengan token malformed | Kirim `id_token` acak/terpotong | `401`; response generik; token tidak masuk log |
| SEC-GOOGLE-005 | API token expired | Gunakan token uji yang sudah expired | `401`; tidak membuat Sanctum token |
| SEC-GOOGLE-006 | API token audience salah | Gunakan ID Token dari OAuth Client berbeda | `401`; log aman menunjukkan `aud` yang mismatch, tanpa token lengkap |
| SEC-GOOGLE-007 | API issuer salah | Gunakan token dengan issuer bukan Google yang valid | `401`; claim `iss` tidak dipercaya |
| SEC-GOOGLE-008 | Email belum terverifikasi | Gunakan akun/token yang `email_verified` false, jika tersedia di fixture | `401`; akun tidak dibuat atau dihubungkan |
| SEC-GOOGLE-009 | Email bukan Gmail | Gunakan email domain yang tidak diizinkan | `401`; tidak ada account linking |
| SEC-GOOGLE-010 | Google ID berbeda dari email terdaftar | Siapkan email existing dengan `google_id` lain lalu login | `409`/response kontrak; akun tidak tertimpa |
| SEC-GOOGLE-011 | User baru | Login dengan akun Google uji yang belum ada | User/profil dibuat sekali; role/status default benar; token Sanctum hanya dikirim melalui response HTTPS |
| SEC-GOOGLE-012 | Akun nonaktif | Login memakai user dengan status nonaktif | `403`; tidak mendapat token |
| SEC-GOOGLE-013 | Replay token | Ulangi request dengan token valid dalam batas waktu uji | Perilaku sesuai desain; token tidak ditukar menjadi akses lintas akun |

Untuk `/api/login/google`, dokumentasikan hanya claim berikut:

```text
aud=<client-id disamarkan atau fingerprint>
iss=accounts.google.com atau https://accounts.google.com
email=<disamarkan>
email_verified=true|false
token=<NOT LOGGED>
```

### P0 — Session, Sanctum, dan logout

| ID | Skenario | Expected result |
|---|---|---|
| SEC-SESS-001 | Akses route web tanpa session | Redirect ke login atau `401` sesuai kontrak; bukan `500` |
| SEC-SESS-002 | API tanpa Bearer token | `401`; tidak ada data privat |
| SEC-SESS-003 | Bearer token invalid/expired | `401`; token tidak diregenerasi otomatis |
| SEC-SESS-004 | Logout | Token/session tidak lagi dapat digunakan |
| SEC-SESS-005 | Session fixation | Session ID berubah setelah login; session lama tidak memberi akses |
| SEC-SESS-006 | Cookie flags | Cookie session memiliki `HttpOnly`, `Secure` di HTTPS, dan `SameSite` sesuai kebutuhan |
| SEC-SESS-007 | CORS | Origin yang tidak diizinkan tidak dapat membaca response privat |

### P0 — Authorization dan pemisahan role

Uji setiap route privat minimal dengan role `admin`, `petugas`, `nasabah`, user nonaktif, dan unauthenticated.

| ID | Skenario | Expected result |
|---|---|---|
| SEC-AUTHZ-001 | Nasabah membuka route admin | `403`/redirect sesuai kontrak; tidak ada data admin |
| SEC-AUTHZ-002 | Petugas membuka route admin | Ditolak jika permission tidak diberikan |
| SEC-AUTHZ-003 | User mengakses record user lain | Ditolak; gunakan `404` bila keberadaan record harus disembunyikan |
| SEC-AUTHZ-004 | ID object diganti di URL/body | Tidak dapat membaca, mengubah, atau menghapus object milik user lain |
| SEC-AUTHZ-005 | Role/status diubah lewat payload | Field `role`, `status`, `google_id`, `email_verified_at`, dan ownership tidak dapat dimanipulasi tanpa otorisasi |
| SEC-AUTHZ-006 | Method spoofing/HTTP method berbeda | Tidak dapat melewati authorization dengan mengganti method |

### P0 — Validasi, injection, dan output

| ID | Skenario | Langkah | Expected result |
|---|---|---|---|
| SEC-INJ-001 | SQL injection | Uji input pencarian/filter dengan `' OR 1=1 --` dan variasi encoding | Tidak ada bypass, stack trace, atau query error |
| SEC-INJ-002 | Dynamic sort/filter | Kirim nama kolom dan arah sort tak dikenal | Ditolak atau dipetakan ke allow-list; tidak diinterpolasi ke SQL |
| SEC-INJ-003 | XSS stored | Simpan `<script>alert(1)</script>` pada field teks | Output HTML ter-escape; script tidak dieksekusi |
| SEC-INJ-004 | XSS reflected | Masukkan payload pada query/path/form lalu render response | Payload tidak dieksekusi |
| SEC-INJ-005 | Mass assignment | Tambahkan key sensitif ke request create/update | Key tak diizinkan diabaikan/ditolak; nilai database tetap aman |
| SEC-INJ-006 | IDOR | Ganti ID record dengan ID milik user lain | Akses ditolak dan tidak ada kebocoran metadata |
| SEC-INJ-007 | Header/log injection | Kirim newline dan control characters pada field yang dilog | Log tetap satu event dan tidak dapat memalsukan entry |

### P1 — CSRF, CORS, dan request forgery

| ID | Skenario | Expected result |
|---|---|---|
| SEC-CSRF-001 | Form web tanpa CSRF | POST/PUT/DELETE ditolak oleh middleware CSRF |
| SEC-CSRF-002 | CSRF token salah/expired | Request ditolak; tidak ada perubahan database |
| SEC-CSRF-003 | Cross-origin API | Hanya origin yang dikonfigurasi yang mendapat akses browser bila memang diperlukan |
| SEC-CSRF-004 | Webhook/callback exception | Route yang dikecualikan memiliki verifikasi authenticity sendiri |
| SEC-CSRF-005 | Open redirect | Parameter `next`, `redirect`, atau callback tidak dapat mengarahkan ke domain arbitrer |

### P1 — File upload dan path

| ID | Skenario | Expected result |
|---|---|---|
| SEC-FILE-001 | Extension palsu | File executable/HTML dengan nama `.jpg` ditolak berdasarkan content type |
| SEC-FILE-002 | File terlalu besar | Ditolak sebelum diproses penuh |
| SEC-FILE-003 | Path traversal | Nama seperti `../../.env` tidak menentukan path penyimpanan |
| SEC-FILE-004 | File SVG/HTML aktif | Ditolak atau disajikan dengan content-disposition aman |
| SEC-FILE-005 | Download file milik user lain | Authorization diterapkan sebelum file dikirim |
| SEC-FILE-006 | Nama file berbahaya | Server menghasilkan nama file sendiri; nama user tidak menjadi path executable |

### P1 — Rate limit dan abuse

Uji secara terukur pada login, Google login, password reset, OTP, endpoint mahal, dan upload.

- Request berulang dari satu IP/account akhirnya mendapat `429`.
- Limiter tidak dapat dilewati hanya dengan mengubah header yang tidak dipercaya.
- Satu user/IP tidak dapat memblokir seluruh user lain secara tidak sengaja jika limiter memakai kombinasi key yang tepat.
- Response rate limit tidak membocorkan credential atau detail internal.

### P1 — Secret, error handling, dan observability

| ID | Skenario | Expected result |
|---|---|---|
| SEC-OPS-001 | APP_DEBUG aktif di environment non-local | CI/deployment menolak atau konfigurasi diperbaiki |
| SEC-OPS-002 | Exception/404/validation error | Tidak ada stack trace, absolute path, SQL, secret, atau token di response |
| SEC-OPS-003 | Log Google Login | Tidak ada ID Token lengkap, password, cookie, Sanctum token, atau client secret |
| SEC-OPS-004 | `.env` terekspos | `.env` tidak dapat diakses melalui web dan tidak masuk Git |
| SEC-OPS-005 | Secret di source/history | Scan source dan Git history tidak menemukan credential aktif |
| SEC-OPS-006 | Configuration cache | `config()` membaca nilai runtime yang benar setelah `config:cache`; env tidak dibaca langsung dari controller |
| SEC-OPS-007 | Security headers | HTTPS production memakai HSTS; response memiliki header keamanan yang sesuai dengan frontend |

Contoh pemeriksaan aman untuk log Google:

```bash
rg -n -i "verifyIdToken|aud|iss|email_verified|login/google|token|secret|password" storage/logs/laravel.log
```

Sebelum melaporkan hasil, redaksi token, cookie, password, authorization header, dan client secret.

### P1 — Database dan data privacy

- User database memiliki unique constraint yang tepat untuk email/Google ID sesuai desain.
- Query tidak memuat password atau secret ke response JSON.
- Model memakai `$fillable`/guard yang sesuai; tidak menggunakan `$guarded = []` untuk input user tanpa kontrol.
- Record yang sudah dihapus atau nonaktif tidak dapat diakses melalui endpoint privat.
- Data milik user lain tidak muncul pada pagination, count, export, notification, atau laporan.
- Backup, dump, dan export data uji tidak dipublikasikan atau dicommit.

### P1 — Dependency dan deployment

Jalankan dan simpan hasilnya:

```bash
composer audit
npm audit --audit-level=high
composer validate --strict
php artisan about
```

Periksa juga:

- `composer.lock` dan `package-lock.json` dikomit bersama manifest yang sesuai.
- `vendor/`, `node_modules/`, `.env`, log, dump database, dan file sementara tidak dikomit.
- Production memakai `APP_ENV=production`, `APP_DEBUG=false`, HTTPS, dan secret dari secret manager/environment.
- Deployment menjalankan `php artisan optimize:clear` lalu cache konfigurasi sesuai prosedur deployment.
- Database, Redis, mail, storage, queue, dan debug endpoint tidak terbuka ke publik tanpa authentication.
- CORS, trusted proxies, filesystem disk, dan URL aplikasi sesuai domain environment.

## PHPUnit feature-test minimum

Untuk behavior yang dapat dipanggil melalui request, prioritaskan feature test. Test nama harus menyatakan hasil yang terlihat oleh user, misalnya:

```text
tests/Feature/Auth/GoogleLoginTest.php
tests/Feature/Auth/AuthorizationTest.php
tests/Feature/Security/InputValidationTest.php
```

Minimum case untuk `GoogleLoginTest`:

- missing `id_token` returns `422`;
- malformed/invalid token returns `401`;
- token dengan audience salah returns `401`;
- unverified/non-allowed email returns `401`;
- Google ID yang konflik tidak menimpa akun existing;
- user valid dibuat/di-link sekali dan menerima response sesuai kontrak;
- user nonaktif returns `403`;
- response tidak memuat password, client secret, atau ID Token.

Jalankan suite paling sempit terlebih dahulu:

```bash
php artisan test --compact tests/Feature/Auth/GoogleLoginTest.php
```

Setelah perubahan selesai, jalankan test suite yang relevan dan catat command, exit code, serta ringkasan hasil di laporan.

## Severity dan tindak lanjut

- **Critical**: bypass authentication/authorization, kebocoran client secret/private key, remote code execution, atau pengambilalihan akun.
- **High**: IDOR lintas user, token/session dapat dipalsukan, SQL injection, stored XSS, atau data sensitif terbuka tanpa login.
- **Medium**: CSRF pada state-changing action, rate limit tidak ada pada login, open redirect terbatas, atau kebocoran detail internal.
- **Low**: security header yang kurang tanpa exploit langsung, pesan error minor, atau dependency advisory yang tidak reachable.

Untuk setiap `FAIL`, buat issue berisi impact, route, precondition, langkah reproduksi minimal, expected/actual result, severity, dan remediation. Jangan lampirkan secret atau token.

