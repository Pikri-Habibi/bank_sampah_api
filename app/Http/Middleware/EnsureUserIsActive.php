<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Jika belum login, lanjutkan ke middleware autentikasi.
        if (!$user) {
            return $next($request);
        }

        // Akun masih aktif.
        if (strtolower((string) $user->status) === 'active') {
            return $next($request);
        }

        // Untuk API dan request AJAX, kirim respons JSON.
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'message' => 'Akun Anda sudah dinonaktifkan. Silakan hubungi administrator.',
            ], 403);
        }

        // Untuk website, akhiri sesi login.
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->withErrors([
                'email' => 'Akun Anda sudah dinonaktifkan. Silakan hubungi administrator.',
            ]);
    }
}
