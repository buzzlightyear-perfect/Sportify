<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Pemakaian pada rute: middleware('role:owner,admin')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $pengguna = $request->user();

        if (! $pengguna) {
            abort(401, 'Silakan login terlebih dahulu.');
        }

        if ($roles !== [] && ! in_array($pengguna->role, $roles, true)) {
            abort(403, 'Peran Anda tidak diizinkan mengakses resource ini.');
        }

        return $next($request);
    }
}
