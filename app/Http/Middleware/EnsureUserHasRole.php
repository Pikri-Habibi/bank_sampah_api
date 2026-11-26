<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        $userRole = strtolower((string) $user->role);
        $allowedRoles = array_map('strtolower', $roles);

        // Superadmin juga diperbolehkan mengakses route Admin.
        if (
            $userRole === 'superadmin' &&
            in_array('admin', $allowedRoles)
        ) {
            return $next($request);
        }

        if (! in_array($userRole, $allowedRoles)) {
            return response()->json([
                'message' => 'Akses ditolak.',
            ], 403);
        }

        return $next($request);
    }
}
