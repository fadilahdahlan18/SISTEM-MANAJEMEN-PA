<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! in_array($user->role, $roles, true)) {
            if ($user->isKaryawan()) {
                return redirect()->route('karyawan.dashboard')
                    ->with('error', 'Anda tidak memiliki izin untuk mengakses halaman manajemen.');
            }

            abort(403, 'Akses ditolak.');
        }

        return $next($request);
    }
}
