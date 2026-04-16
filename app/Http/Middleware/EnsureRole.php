<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Middleware ini mengecek apakah role user cocok dengan halaman yang mau dibuka.
     * Contoh: halaman admin hanya boleh dibuka oleh user dengan role "admin".
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // Jika belum login atau role tidak cocok, langsung hentikan akses.
        if (! $user || ! in_array($user->role, $roles, true)) {
            abort(Response::HTTP_FORBIDDEN);
        }

        // Kalau lolos pengecekan, request dilanjutkan ke halaman berikutnya.
        return $next($request);
    }
}
