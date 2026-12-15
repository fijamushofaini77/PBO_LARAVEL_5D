<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekLevel
{
    /**
     * Izinkan request hanya untuk pengguna dengan salah satu level yang disebut di route.
     */
    public function handle(Request $request, Closure $next, string ...$levels): Response
    {
        if (! in_array($request->user()->level, $levels, true)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
