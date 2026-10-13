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
     * Proses login website + API.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        /*
        |--------------------------------------------------------------------------
        | CEK EMAIL & PASSWORD
        |--------------------------------------------------------------------------
        */

        if (!$user || !Hash::check($request->password, $user->password)) {

            // Kalau request berasal dari API
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Email atau password salah',
                ], 401);
            }

            // Kalau dari website
            return back()
                ->withErrors([
                    'email' => 'Email atau password salah.',
                ])
                ->withInput(
                    $request->only('email')
                );
        }

        /*
        |--------------------------------------------------------------------------
        | CEK STATUS AKUN
        |--------------------------------------------------------------------------
        */

        if (strtolower($user->status) !== 'active') {

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Akun tidak aktif',
                ], 403);
            }

            return back()
                ->withErrors([
                    'email' => 'Akun tidak aktif.',
                ])
                ->withInput(
                    $request->only('email')
                );
        }

        /*
        |--------------------------------------------------------------------------
        | API LOGIN
        |--------------------------------------------------------------------------
        */

        if ($request->expectsJson()) {

            /*
            |--------------------------------------------------------------------------
            | LOAD RELASI SESUAI ROLE
            |--------------------------------------------------------------------------
            */

            $user->load([
                'nasabah',
                'petugas',
                'admin',
            ]);

            /*
            |--------------------------------------------------------------------------
            | AMBIL DATA PROFIL
            |--------------------------------------------------------------------------
            */

            $profile = match (strtolower($user->role)) {
                'nasabah' => $user->nasabah,
                'petugas' => $user->petugas,
                'admin' => $user->admin,
                default => null,
            };

            /*
            |--------------------------------------------------------------------------
            | RESPONSE LOGIN API
            |--------------------------------------------------------------------------
            */

            return response()->json([
                'message' => 'Login berhasil',

                'user' => [
                    // ID users
                    'id' => $user->id,

                    // ID profil nasabah
                    'id_nasabah' => $user->nasabah?->id_pengguna_nasabah,

                    // ID profil petugas
                    'id_petugas' => $user->petugas?->id_pengguna_petugas,

                    // Data dasar user
                    'name' => $user->name,
                    'email' => $user->email,

                    // Nama lengkap dari profil
                    'nama_lengkap' => $profile?->nama_lengkap
                        ?? $user->name,

                    // Role dan status
                    'role' => $user->role,
                    'status' => $user->status,
                ],
            ], 200);
        }

        /*
        |--------------------------------------------------------------------------
        | WEBSITE LOGIN
        |--------------------------------------------------------------------------
        */

        Auth::login($user);

        $request->session()->regenerate();

        return match ($user->role) {
            'admin' => redirect()->route(
                'dashboard.admin'
            ),

            'petugas' => redirect()->route(
                'petugas.dashboard'
            ),

            'nasabah' => redirect()->route(
                'nasabah.dashboard'
            ),

            default => redirect()->route('login')
                ->withErrors([
                    'email' =>
                        'Role pengguna tidak dikenali.',
                ]),
        };
    }

    /**
     * Proses register nasabah melalui website.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' =>
                'required|string|max:255',

            'no_telepon' =>
                'required|string|max:20',

            'email' =>
                'required|email|max:255|unique:users,email',

            'password' =>
                'required|string|min:8|confirmed',
        ]);

        /*
        |--------------------------------------------------------------------------
        | BUAT USER
        |--------------------------------------------------------------------------
        */

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' =>
                Hash::make($validated['password']),
            'role' => 'nasabah',
            'status' => 'active',
        ]);

        /*
        |--------------------------------------------------------------------------
        | BUAT DATA NASABAH
        |--------------------------------------------------------------------------
        */

        if (method_exists($user, 'nasabah')) {

            $user->nasabah()->create([
                'nama_lengkap' =>
                    $validated['name'],

                'no_telepon' =>
                    $validated['no_telepon'],

                'saldo' => 0,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | REDIRECT KE LOGIN
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('login')
            ->with(
                'success',
                'Registrasi berhasil. Silakan login.'
            );
    }

    /**
     * Logout website.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
