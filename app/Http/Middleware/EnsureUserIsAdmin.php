<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Membatasi akses hanya untuk user dengan is_admin = true.
 * Dipakai sebagai middleware bernama 'admin' (didaftarkan di bootstrap/app.php).
 */
class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Wajib sudah login DAN berstatus admin. Jika tidak, tolak dengan 403.
        if (! $request->user() || ! $request->user()->is_admin) {
            abort(403, 'Halaman ini khusus admin.');
        }

        return $next($request);
    }
}
