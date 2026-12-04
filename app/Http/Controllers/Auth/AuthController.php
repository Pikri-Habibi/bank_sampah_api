<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\EmailOtp as PasswordResetOtp;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login website.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            $user = Auth::user();

            return match (strtolower((string) $user->role)) {
                'admin', 'superadmin' => redirect()->route('dashboard.admin'),
                'petugas' => redirect()->route('petugas.dashboard'),
                'nasabah' => redirect()->route('nasabah.dashboard'),
                default => view('auth.login'),
            };
        }

        return view('auth.login');
    }

    /**
     * Menampilkan halaman register website.
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Proses login website dan API yang mengembalikan data user.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => [
                'required',
                'email',
                'regex:/^[A-Za-z0-9._%+-]+@gmail\.com$/i',
            ],
            'password' => ['required', 'string'],
        ], [
            'email.regex' => 'Email harus menggunakan domain @gmail.com.',
        ]);

        $user = User::where('email', $request->email)->first();

        // Cek email dan password.
        if (! $user || ! Hash::check($request->password, $user->password)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Email atau password salah',
                ], 401);
            }

            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->withInput($request->only('email'));
        }

        // Cek apakah akun aktif.
        if (strtolower($user->status) !== 'active') {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Akun tidak aktif',
                ], 403);
            }

            return back()
                ->withErrors(['email' => 'Akun tidak aktif.'])
                ->withInput($request->only('email'));
        }

        // API login: kirim informasi user dan profil sesuai role.
        if ($request->expectsJson()) {
            $token = $user->createToken('flutter-app')->plainTextToken;

            return response()->json([
                'message' => 'Login berhasil',
                'token' => $token,
                'user' => [
                    'id' => $user->id,
                    'id_nasabah' => $user->nasabah?->id_pengguna_nasabah,
                    'id_petugas' => $user->petugas?->id_pengguna_petugas,
                    'role' => $user->role,
                    'is_superadmin' => (bool) $user->is_superadmin,
                ],
            ], 200);
        }

        // Login website.
        Auth::login($user);
        $request->session()->regenerate();

        // Reset tema menjadi terang hanya setelah login berhasil.
        $request->session()->flash('reset_theme', true);

        return match (strtolower((string) $user->role)) {
            'admin', 'superadmin' => redirect()->route('dashboard.admin'),
            'petugas' => redirect()->route('petugas.dashboard'),
            'nasabah' => redirect()->route('nasabah.dashboard'),
            default => redirect()->route('login')
                ->withErrors(['email' => 'Role pengguna tidak dikenali.']),
        };
    }

    /**
     * Login API Flutter dengan token Sanctum.
     */


    /**
     * Mengarahkan pengguna ke halaman autentikasi Google.
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')
            ->with([
                'prompt' => 'select_account',
            ])
            ->redirect();
    }

    /**
     * Menangani callback setelah autentikasi Google.
     */

    public function handleGoogleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            Log::warning('Google OAuth website gagal: ' . $e->getMessage());

            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Login dengan Google gagal. Silakan coba lagi.',
                ]);
        }

        $googleId = (string) $googleUser->getId();
        $email = strtolower(trim((string) $googleUser->getEmail()));
        $nama = trim((string) $googleUser->getName());

        $emailVerified = (bool) (
            $googleUser->user['verified_email'] ?? false
        );

        if (
            $googleId === '' ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            !preg_match('/^[A-Za-z0-9._%+-]+@gmail\.com$/i', $email) ||
            !$emailVerified
        ) {
            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Gunakan akun Google dengan email @gmail.com yang sudah terverifikasi.',
                ]);
        }

        if ($nama === '') {
            $nama = explode('@', $email)[0];
        }

        $hasil = DB::transaction(function () use ($googleId, $email, $nama) {
            $user = User::where('google_id', $googleId)
                ->lockForUpdate()
                ->first();

            if (!$user) {
                $user = User::whereRaw('LOWER(email) = ?', [$email])
                    ->lockForUpdate()
                    ->first();
            }

            if ($user) {
                if ($user->google_id && $user->google_id !== $googleId) {
                    return ['status' => 'google_tidak_cocok'];
                }

                // Akun yang dihapus hanya boleh dipulihkan jika nasabah.
                if ($user->is_deleted) {
                    if (strtolower($user->role) !== 'nasabah') {
                        return ['status' => 'akun_dihapus'];
                    }

                    $user->is_deleted = false;
                    $user->status = 'active';
                } elseif (strtolower($user->status) !== 'active') {
                    return ['status' => 'akun_nonaktif'];
                }

                if (!$user->google_id) {
                    $user->google_id = $googleId;
                }

                $user->email_verified_at = $user->email_verified_at ?? now();
                $user->save();
                Log::info('Status verifikasi email Google Website', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'google_id' => $user->google_id,
                    'email_verified_at' => $user->email_verified_at,
                ]);

                // Pastikan profil lama tetap digunakan.
                if (strtolower($user->role) === 'nasabah') {
                    if (!$user->nasabah()->exists()) {
                        $user->nasabah()->create([
                            'nama_lengkap' => $user->name,
                            'no_telepon' => null,
                            'saldo' => 0,
                        ]);
                    }
                }

                return [
                    'status' => 'berhasil',
                    'user' => $user,
                ];
            }

            // Buat akun baru.
            $user = User::create([
                'name' => $nama,
                'email' => $email,
                'password' => null,
                'google_id' => $googleId,
                'email_verified_at' => now(),
                'role' => 'nasabah',
                'status' => 'active',
                'is_deleted' => false,
            ]);

            $user->nasabah()->create([
                'nama_lengkap' => $nama,
                'no_telepon' => null,
                'saldo' => 0,
            ]);

            return [
                'status' => 'berhasil',
                'user' => $user,
            ];
        });

        if ($hasil['status'] !== 'berhasil') {
            $pesan = match ($hasil['status']) {
                'google_tidak_cocok' => 'Akun Google tidak cocok dengan akun yang terdaftar.',
                'akun_dihapus' => 'Akun ini tidak dapat dipulihkan melalui registrasi Google.',
                default => 'Akun tidak aktif.',
            };

            return redirect()->route('login')
                ->withErrors(['email' => $pesan]);
        }

        $user = $hasil['user'];

        $role = strtolower((string) $user->role);

        $dashboard = match ($role) {
            'admin', 'superadmin' => 'dashboard.admin',
            'petugas' => 'petugas.dashboard',
            'nasabah' => 'nasabah.dashboard',
            default => null,
        };

        if (!$dashboard) {
            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Role pengguna tidak dikenali.',
                ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route($dashboard);
    }


    public function apiLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => [
                'required',
                'email',
                'regex:/^[A-Za-z0-9._%+-]+@gmail\.com$/i',
            ],
            'password' => ['required', 'string'],
        ], [
            'email.regex' => 'Email harus menggunakan domain @gmail.com.',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau password salah.',
            ], 401);
        }

        if (strtolower($user->status) !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'Akun tidak aktif.',
            ], 403);
        }

        // Ambil data profil sesuai role.
        $user->load([
            'nasabah',
            'petugas',
            'admin',
        ]);

        $profile = match (strtolower($user->role)) {
            'nasabah' => $user->nasabah,
            'petugas' => $user->petugas,
            'admin' => $user->admin,
            default => null,
        };

        // Buat token autentikasi Flutter.
        $token = $user->createToken('flutter-app')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil.',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'id_nasabah' => $user->nasabah?->id_pengguna_nasabah,
                'id_petugas' => $user->petugas?->id_pengguna_petugas,
                'name' => $user->name,
                'email' => $user->email,
                'nama_lengkap' => $profile?->nama_lengkap ?? $user->name,
                'role' => $user->role,
                'status' => $user->status,
                'is_superadmin' => (bool) $user->is_superadmin,
            ],
        ]);
    }

    public function apiRegister(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'no_telepon' => ['required', 'string', 'max:20'],
            'email' => [
                'required',
                'email',
                'max:255',
                'regex:/^[A-Za-z0-9._%+-]+@gmail\.com$/i',
            ],
            'password' => ['required', 'string', 'min:8'],
            'password_confirmation' => ['required', 'same:password'],
        ]);

        $email = strtolower(trim($validated['email']));
        $nama = trim($validated['name']);

        $hasil = DB::transaction(function () use ($validated, $email, $nama) {

            $user = User::whereRaw('LOWER(email) = ?', [$email])
                ->lockForUpdate()
                ->first();

            // Email sudah digunakan akun aktif.
            if ($user && !$user->is_deleted) {
                return 'email_digunakan';
            }

            // Akun yang dihapus hanya boleh dipulihkan jika nasabah.
            if ($user && strtolower($user->role) !== 'nasabah') {
                return 'email_digunakan';
            }

            // Periksa apakah nama lengkap sudah digunakan.
            $cekNama = DB::table('nasabah')
                ->whereRaw('LOWER(TRIM(nama_lengkap)) = ?', [
                    mb_strtolower($nama, 'UTF-8')
                ]);

            // Kecualikan profil lama milik akun yang sedang dipulihkan.
            if ($user && $user->is_deleted) {
                $idProfilLama = $user->nasabah()
                    ->value('id_pengguna_nasabah');

                if ($idProfilLama) {
                    $cekNama->where(
                        'id_pengguna_nasabah',
                        '!=',
                        $idProfilLama
                    );
                }
            }

            if ($cekNama->exists()) {
                return 'nama_digunakan';
            }

            // Pulihkan akun lama.
            if ($user) {
                $user->name = $nama;
                $user->password = Hash::make($validated['password']);
                $user->status = 'active';
                $user->is_deleted = false;
                $user->save();

                $profil = $user->nasabah()->first();

                if ($profil) {
                    $profil->update([
                        'nama_lengkap' => $nama,
                        'no_telepon' => $validated['no_telepon'],
                    ]);
                } else {
                    $user->nasabah()->create([
                        'nama_lengkap' => $nama,
                        'no_telepon' => $validated['no_telepon'],
                        'saldo' => 0,
                    ]);
                }

                return 'dipulihkan';
            }

            // Buat akun nasabah baru.
            $user = User::create([
                'name' => $nama,
                'email' => $email,
                'password' => Hash::make($validated['password']),
                'role' => 'nasabah',
                'status' => 'active',
                'is_deleted' => false,
            ]);

            $user->nasabah()->create([
                'nama_lengkap' => $nama,
                'no_telepon' => $validated['no_telepon'],
                'saldo' => 0,
            ]);

            return 'baru';
        });

        if ($hasil === 'email_digunakan') {
            return response()->json([
                'success' => false,
                'message' => 'Email sudah terdaftar.',
            ], 409);
        }

        if ($hasil === 'nama_digunakan') {
            return response()->json([
                'success' => false,
                'message' => 'Nama lengkap sudah digunakan nasabah lain.',
            ], 409);
        }

        return response()->json([
            'success' => true,
            'message' => $hasil === 'dipulihkan'
                ? 'Akun lama berhasil dipulihkan. Silakan login.'
                : 'Registrasi berhasil. Silakan login.',
        ], 201);
    }

    /**
     * Login API Flutter menggunakan akun Google.
     */

    public function googleLogin(Request $request)
    {
        $validated = $request->validate([
            'id_token' => ['required', 'string'],
        ]);

        try {
            $client = new \Google\Client([
                'client_id' => config('services.google.client_id'),
            ]);

            $payload = $client->verifyIdToken($validated['id_token']);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memverifikasi akun Google.',
            ], 401);
        }

        if (
            !$payload ||
            empty($payload['sub']) ||
            empty($payload['email']) ||
            !filter_var($payload['email'], FILTER_VALIDATE_EMAIL) ||
            !preg_match('/^[A-Za-z0-9._%+-]+@gmail\.com$/i', $payload['email']) ||
            ($payload['email_verified'] ?? false) !== true
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Gunakan akun Google dengan email @gmail.com yang sudah terverifikasi.',
            ], 401);
        }

        $googleId = (string) $payload['sub'];
        $email = strtolower(trim($payload['email']));
        $nama = trim((string) ($payload['name'] ?? ''));

        if ($nama === '') {
            $nama = explode('@', $email)[0];
        }

        $hasil = DB::transaction(function () use ($googleId, $email, $nama) {
            $user = User::where('google_id', $googleId)
                ->lockForUpdate()
                ->first();

            if (!$user) {
                $user = User::whereRaw('LOWER(email) = ?', [$email])
                    ->lockForUpdate()
                    ->first();
            }

            if ($user) {
                if ($user->google_id && $user->google_id !== $googleId) {
                    return ['status' => 'google_tidak_cocok'];
                }

                if ($user->is_deleted) {
                    if (strtolower($user->role) !== 'nasabah') {
                        return ['status' => 'akun_dihapus'];
                    }

                    $user->is_deleted = false;
                    $user->status = 'active';
                } elseif (strtolower($user->status) !== 'active') {
                    return ['status' => 'akun_nonaktif'];
                }

                if (!$user->google_id) {
                    $user->google_id = $googleId;
                }

                $user->email_verified_at = $user->email_verified_at ?? now();
                $user->save();

                Log::info('Status verifikasi email setelah Google Login', [
                    'user_id' => $user->id,
                    'google_id' => $user->google_id,
                    'email_verified_at' => $user->email_verified_at,
                ]);

                if (strtolower($user->role) === 'nasabah') {
                    if (!$user->nasabah()->exists()) {
                        $user->nasabah()->create([
                            'nama_lengkap' => $user->name,
                            'no_telepon' => null,
                            'saldo' => 0,
                        ]);
                    }
                }

                return [
                    'status' => 'berhasil',
                    'user' => $user,
                ];
            }

            // Buat akun nasabah baru.
            $user = User::create([
                'name' => $nama,
                'email' => $email,
                'password' => null,
                'google_id' => $googleId,
                'email_verified_at' => now(),
                'role' => 'nasabah',
                'status' => 'active',
                'is_deleted' => false,
            ]);

            $user->nasabah()->create([
                'nama_lengkap' => $nama,
                'no_telepon' => null,
                'saldo' => 0,
            ]);

            return [
                'status' => 'berhasil',
                'user' => $user,
            ];
        });

        if ($hasil['status'] !== 'berhasil') {
            $pesan = match ($hasil['status']) {
                'google_tidak_cocok' => 'Akun Google tidak cocok dengan akun yang terdaftar.',
                'akun_dihapus' => 'Akun ini tidak dapat dipulihkan melalui registrasi Google.',
                default => 'Akun tidak aktif.',
            };

            return response()->json([
                'success' => false,
                'message' => $pesan,
            ], 403);
        }

        $user = $hasil['user'];

        $token = $user->createToken('flutter-app')->plainTextToken;

        $user->load('nasabah');

        return response()->json([
            'success' => true,
            'message' => 'Login Google berhasil.',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'id_nasabah' => $user->nasabah?->id_pengguna_nasabah,
                'name' => $user->name,
                'email' => $user->email,
                'nama_lengkap' => $user->nasabah?->nama_lengkap ?? $user->name,
                'role' => $user->role,
                'status' => $user->status,
                'is_superadmin' => (bool) $user->is_superadmin,

                // Penanda apakah pengguna wajib membuat password.
                'requires_password_setup' => $user->password === null,
            ],
        ], 200);
    }

    /**
     * Proses register nasabah melalui website.
     */

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'no_telepon' => ['required', 'string', 'max:20'],
            'email' => [
                'required',
                'email',
                'max:255',
                'regex:/^[A-Za-z0-9._%+-]+@gmail\.com$/i',
            ],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'email.regex' => 'Email harus menggunakan domain @gmail.com.',
        ]);

        $email = mb_strtolower(trim($validated['email']));
        $nama = trim($validated['name']);

        $hasil = DB::transaction(function () use ($validated, $email, $nama) {

            // Periksa email yang sudah terdaftar.
            $user = User::whereRaw('LOWER(email) = ?', [$email])
                ->lockForUpdate()
                ->first();

            if ($user && !$user->is_deleted) {
                return 'email_digunakan';
            }

            if ($user && strtolower($user->role) !== 'nasabah') {
                return 'email_digunakan';
            }

            // Periksa nama lengkap yang sudah digunakan.
            $cekNama = DB::table('nasabah')
                ->whereRaw('LOWER(TRIM(nama_lengkap)) = ?', [
                    mb_strtolower($nama, 'UTF-8')
                ]);

            // Jika memulihkan akun lama, kecualikan profil miliknya sendiri.
            if ($user && $user->is_deleted) {
                $idProfilLama = $user->nasabah()
                    ->value('id_pengguna_nasabah');

                if ($idProfilLama) {
                    $cekNama->where(
                        'id_pengguna_nasabah',
                        '!=',
                        $idProfilLama
                    );
                }
            }

            if ($cekNama->exists()) {
                return 'nama_digunakan';
            }

            // Pulihkan akun lama tanpa mengubah saldo.
            if ($user) {
                $user->name = $nama;
                $user->password = Hash::make($validated['password']);
                $user->status = 'active';
                $user->is_deleted = false;
                $user->save();

                $profil = $user->nasabah()->first();

                if ($profil) {
                    $profil->update([
                        'nama_lengkap' => $nama,
                        'no_telepon' => $validated['no_telepon'],
                    ]);
                } else {
                    $user->nasabah()->create([
                        'nama_lengkap' => $nama,
                        'no_telepon' => $validated['no_telepon'],
                        'saldo' => 0,
                    ]);
                }

                return 'dipulihkan';
            }

            // Buat akun nasabah baru.
            $user = User::create([
                'name' => $nama,
                'email' => $email,
                'password' => Hash::make($validated['password']),
                'role' => 'nasabah',
                'status' => 'active',
                'is_deleted' => false,
            ]);

            $user->nasabah()->create([
                'nama_lengkap' => $nama,
                'no_telepon' => $validated['no_telepon'],
                'saldo' => 0,
            ]);

            return 'baru';
        });

        // Tampilkan kesalahan email.
        if ($hasil === 'email_digunakan') {
            return back()
                ->withErrors([
                    'email' => 'Email sudah terdaftar. Silakan gunakan email lain.',
                ])
                ->withInput($request->except('password', 'password_confirmation'));
        }

        // Tampilkan kesalahan nama.
        if ($hasil === 'nama_digunakan') {
            return back()
                ->withErrors([
                    'name' => 'Nama lengkap sudah digunakan nasabah lain.',
                ])
                ->withInput($request->except('password', 'password_confirmation'));
        }

        $pesan = $hasil === 'dipulihkan'
            ? 'Akun lama berhasil dipulihkan. Silakan login.'
            : 'Registrasi berhasil. Silakan login.';

        return redirect()
            ->route('login')
            ->with('success', $pesan);
    }

    public function requestOtp(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $email = mb_strtolower($validated['email']);

        // 1. Periksa apakah email terdaftar dan akun aktif.
        $user = User::query()
            ->whereRaw('LOWER(email) = ?', [$email])
            ->where('status', 'active')
            ->first();

        // 2. Jika email tidak ditemukan atau akun tidak aktif.
        if (!$user) {
            $message = 'Email tidak ditemukan atau akun tidak aktif.';

            if ($this->isApiRequest($request)) {
                return response()->json([
                    'message' => $message,
                ], 422);
            }

            return back()
                ->withErrors(['email' => $message])
                ->withInput();
        }

        // 3. Buat kode OTP.
        $code = (string) random_int(0, 999999);
        $code = str_pad($code, 6, '0', STR_PAD_LEFT);
        $now = now();

        // 4. Simpan OTP ke database.
        $sent = DB::transaction(function () use ($email, $code, $now): bool {
            $existingOtp = DB::table('email_otps')
                ->where('email', $email)
                ->lockForUpdate()
                ->first();

            $resendSeconds = (int) config(
                'auth.password_otp.resend_seconds',
                60
            );

            // Cek cooldown pengiriman ulang.
            if (
                $existingOtp &&
                $existingOtp->last_sent_at &&
                Carbon::parse($existingOtp->last_sent_at)
                    ->addSeconds($resendSeconds)
                    ->gt($now)
            ) {
                return false;
            }

            $otpData = [
                'otp' => Hash::make($code),
                'attempts' => 0,
                'expires_at' => $now->copy()->addMinutes(10),
                'last_sent_at' => $now,
                'updated_at' => $now,
            ];

            if ($existingOtp) {
                DB::table('email_otps')
                    ->where('email', $email)
                    ->update($otpData);
            } else {
                DB::table('email_otps')->insert([
                    'id' => (string) \Illuminate\Support\Str::ulid(),
                    'email' => $email,
                    ...$otpData,
                    'created_at' => $now,
                ]);
            }

            return true;
        });

        // 5. Jika masih dalam batas waktu pengiriman ulang.
        if (!$sent) {
            $message = 'Silakan tunggu sebelum meminta kode OTP kembali.';

            if ($this->isApiRequest($request)) {
                return response()->json([
                    'message' => $message,
                ], 429);
            }

            return back()
                ->withErrors(['email' => $message])
                ->withInput();
        }

        // 6. Kirim OTP ke email pengguna.
        try {
            Mail::to($user->email)->send(new PasswordResetOtp($code));
        } catch (\Throwable $e) {
            // Hapus OTP yang gagal dikirim.
            DB::table('email_otps')
                ->where('email', $email)
                ->delete();

            Log::error('Gagal mengirim email OTP reset password', [
                'email' => $email,
                'error' => $e->getMessage(),
            ]);

            $message = 'Gagal mengirim kode OTP. Silakan coba beberapa saat lagi.';

            if ($this->isApiRequest($request)) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 500);
            }

            return back()
                ->withErrors(['email' => $message])
                ->withInput();
        }
        // 7. Jika permintaan berasal dari Flutter, kirim respons JSON.
        if ($this->isApiRequest($request)) {
            return response()->json([
                'success' => true,
                'message' => 'Kode OTP berhasil dikirim ke email Anda.',
            ], 200);
        }

        // 8. Arahkan pengguna website ke halaman verifikasi OTP.
        return redirect()
            ->route('password.reset', ['email' => $validated['email']])
            ->with('status', 'Kode OTP berhasil dikirim ke email Anda.');
    }

    public function verifyOtp(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'otp' => ['required', 'digits:6'],
        ]);

        $email = mb_strtolower(trim($validated['email']));

        $isValid = $this->checkOtp(
            $email,
            $validated['otp'],
            false
        );

        if (! $isValid) {
            $message = 'Kode OTP tidak valid atau sudah kedaluwarsa.';

            if ($this->isApiRequest($request)) {
                return response()->json(['message' => $message], 422);
            }

            return back()
                ->withInput($request->only('email', 'otp'))
                ->withErrors(['otp' => $message]);
        }

        if ($this->isApiRequest($request)) {
            return response()->json([
                'success' => true,
                'message' => 'Kode OTP valid. Silakan lanjutkan reset password.',
            ]);
        }

        // Simpan status verifikasi OTP pada session.
        $request->session()->put('password_reset_verified', [
            'email' => $email,
            'verified_at' => now()->timestamp,
        ]);

        return redirect()
            ->route('password.reset', ['email' => $email])
            ->withInput([
                'email' => $email,
                'otp' => $validated['otp'],
            ])
            ->with('status', 'Kode OTP valid. Masukkan password baru Anda.');
    }

    public function resetPassword(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'otp' => ['required', 'digits:6'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $email = mb_strtolower(trim($validated['email']));

        $isApi = $this->isApiRequest($request);

        // Session hanya digunakan untuk proses reset melalui website.
        if (!$isApi) {
            $verification = $request->session()->get('password_reset_verified');

            if (
                !$verification ||
                $verification['email'] !== $email ||
                now()->timestamp - $verification['verified_at'] > 600
            ) {
                $request->session()->forget('password_reset_verified');

                return back()
                    ->withInput($request->only('email', 'otp'))
                    ->withErrors([
                        'otp' => 'Silakan verifikasi kode OTP terlebih dahulu sebelum mengganti password.',
                    ]);
            }
        }

        // Verifikasi OTP dan ubah password dalam transaksi database.
        $reset = DB::transaction(function () use ($email, $validated): bool {
            $user = User::query()
                ->whereRaw('LOWER(email) = ?', [$email])
                ->where('status', 'active')
                ->lockForUpdate()
                ->first();

            // OTP harus valid dan hanya dapat digunakan sekali.
            if (!$user || !$this->checkOtp($email, $validated['otp'], true)) {
                return false;
            }

            $user->forceFill([
                'password' => Hash::make($validated['password']),
            ])->save();

            // Cabut seluruh token Sanctum lama.
            $user->tokens()->delete();

            return true;
        });

        if (!$reset) {
            if (!$isApi) {
                $request->session()->forget('password_reset_verified');

                return back()
                    ->withInput($request->only('email'))
                    ->withErrors([
                        'otp' => 'Kode OTP tidak valid atau sudah kedaluwarsa. Silakan verifikasi ulang.',
                    ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Kode OTP tidak valid atau sudah kedaluwarsa. Silakan verifikasi ulang.',
            ], 422);
        }

        // Session hanya perlu dihapus untuk website.
        if (!$isApi) {
            $request->session()->forget('password_reset_verified');

            return redirect()
                ->route('login')
                ->with('success', 'Password berhasil diubah. Silakan login kembali.');
        }

        return response()->json([
            'success' => true,
            'message' => 'Password berhasil diubah.',
        ], 200);
    }

    private function checkOtp(string $email, string $code, bool $consume): bool
    {
        return DB::transaction(function () use ($email, $code, $consume): bool {
            $otp = DB::table('email_otps')
                ->where('email', $email)
                ->lockForUpdate()
                ->first();

            if (! $otp) {
                return false;
            }

            if (
                Carbon::parse($otp->expires_at)->lte(now())
                || $otp->attempts >= (int) config('auth.password_otp.max_attempts', 5)
            ) {
                DB::table('email_otps')->where('email', $email)->delete();

                return false;
            }

            if (! Hash::check($code, $otp->otp)) {
                $attempts = $otp->attempts + 1;

                if ($attempts >= (int) config('auth.password_otp.max_attempts', 5)) {
                    DB::table('email_otps')->where('email', $email)->delete();
                } else {
                    DB::table('email_otps')->where('email', $email)->update([
                        'attempts' => $attempts,
                        'updated_at' => now(),
                    ]);
                }

                return false;
            }

            if ($consume) {
                DB::table('email_otps')->where('email', $email)->delete();
            }

            return true;
        });
    }

    private function isApiRequest(Request $request): bool
    {
        return $request->is('api/*') || $request->expectsJson();
    }

    /**
     * Logout website.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->withCookie(cookie(
                config('session.cookie'),
                '',
                -2628000,
                config('session.path'),
                config('session.domain'),
                config('session.secure'),
                config('session.http_only'),
                false,
                config('session.same_site')
            ));
    }
}
