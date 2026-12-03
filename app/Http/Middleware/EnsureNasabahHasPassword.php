<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureNasabahHasPassword
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (
            $user &&
            $user->role === 'nasabah' &&
            $user->password === null
        ) {
            // Nasabah tetap boleh membuka halaman profil
            // dan mengirim formulir pembuatan password.
            if (! $request->routeIs(
                'nasabah.profil',
                'nasabah.profil.ganti-password'
            )) {
                return redirect()
                    ->route('nasabah.profil')
                    ->with('info', 'Silakan buat password terlebih dahulu sebelum mengakses fitur lainnya.');
            }
        }

        return $next($request);
    }
}