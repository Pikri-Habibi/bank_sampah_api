<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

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
        if (!$user || !Hash::check($request->password, $user->password)) {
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

            return response()->json([
                'message' => 'Login berhasil',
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

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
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
