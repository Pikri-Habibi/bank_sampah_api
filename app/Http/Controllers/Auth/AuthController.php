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

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login website.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            $user = Auth::user();

            return match (strtolower($user->role)) {
                'admin' => redirect()->route('dashboard.admin'),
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
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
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
                ],
            ], 200);
        }

        // Login website.
        Auth::login($user);
        $request->session()->regenerate();

        return match ($user->role) {
            'admin' => redirect()->route('dashboard.admin'),
            'petugas' => redirect()->route('petugas.dashboard'),
            'nasabah' => redirect()->route('nasabah.dashboard'),
            default => redirect()->route('login')
                ->withErrors(['email' => 'Role pengguna tidak dikenali.']),
        };
    }

    /**
     * Login API Flutter dengan token Sanctum.
     */
    public function apiLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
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
            ],
        ]);
    }

    /**
     * Proses register nasabah melalui website.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'no_telepon' => 'required|string|max:20',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Buat user.
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'nasabah',
            'status' => 'active',
        ]);

        // Buat profil nasabah.
        if (method_exists($user, 'nasabah')) {
            $user->nasabah()->create([
                'nama_lengkap' => $validated['name'],
                'no_telepon' => $validated['no_telepon'],
                'saldo' => 0,
            ]);
        }

        return redirect()
            ->route('login')
            ->with('success', 'Registrasi berhasil. Silakan login.');
    }

    public function requestOtp(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);
        $email = mb_strtolower($validated['email']);
        $user = User::query()
            ->whereRaw('LOWER(email) = ?', [$email])
            ->where('status', 'active')
            ->first();

        if ($user) {
            $code = (string) random_int(0, 999999);
            $code = str_pad($code, 6, '0', STR_PAD_LEFT);
            $now = now();

            $sent = DB::transaction(function () use ($email, $code, $now): bool {
                $otp = DB::table('email_otps')
                    ->where('email', $email)
                    ->lockForUpdate()
                    ->first();

                if (
                    $otp
                    && Carbon::parse($otp->last_sent_at)
                        ->gt(now()->subSeconds((int) config('auth.password_otp.resend_seconds', 60)))
                ) {
                    return false;
                }

                DB::table('email_otps')->updateOrInsert(
                    ['email' => $email],
                    [
                        'otp' => Hash::make($code),
                        'attempts' => 0,
                        'expires_at' => $now->copy()
                            ->addMinutes((int) config('auth.password_otp.expire_minutes', 10)),
                        'last_sent_at' => $now,
                        'updated_at' => $now,
                        'created_at' => $otp?->created_at ?? $now,
                    ]
                );

                return true;
            });

            if ($sent) {
                Mail::to($user->email)->send(new PasswordResetOtp($code));
            }
        }

        $message = 'Jika email terdaftar dan akun aktif, kode OTP akan dikirim.';

        if ($this->isApiRequest($request)) {
            return response()->json(['message' => $message]);
        }

        return redirect()
            ->route('password.reset', ['email' => $validated['email']])
            ->with('status', $message);
    }

    public function verifyOtp(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'otp' => ['required', 'digits:6'],
        ]);

        $isValid = $this->checkOtp(
            mb_strtolower($validated['email']),
            $validated['otp'],
            false
        );

        if (! $isValid) {
            $message = 'Kode OTP tidak valid atau sudah kedaluwarsa.';

            if ($this->isApiRequest($request)) {
                return response()->json(['message' => $message], 422);
            }

            return back()->withErrors(['otp' => $message]);
        }

        if ($this->isApiRequest($request)) {
            return response()->json(['message' => 'Kode OTP valid. Silakan lanjutkan reset password.']);
        }

        return redirect()
            ->route('password.reset', ['email' => $validated['email']])
            ->withInput([
                'email' => $validated['email'],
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
        $email = mb_strtolower($validated['email']);

        $reset = DB::transaction(function () use ($email, $validated): bool {
            $user = User::query()
                ->whereRaw('LOWER(email) = ?', [$email])
                ->where('status', 'active')
                ->lockForUpdate()
                ->first();

            if (! $user || ! $this->checkOtp($email, $validated['otp'], true)) {
                return false;
            }

            $user->forceFill([
                'password' => Hash::make($validated['password']),
            ])->save();
            $user->tokens()->delete();

            return true;
        });

        if (! $reset) {
            $message = 'Kode OTP tidak valid atau sudah kedaluwarsa.';

            if ($this->isApiRequest($request)) {
                return response()->json(['message' => $message], 422);
            }

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['otp' => $message]);
        }

        if ($this->isApiRequest($request)) {
            return response()->json(['message' => 'Password berhasil diubah.']);
        }

        return redirect()
            ->route('login')
            ->with('success', 'Password berhasil diubah. Silakan login kembali.');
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
