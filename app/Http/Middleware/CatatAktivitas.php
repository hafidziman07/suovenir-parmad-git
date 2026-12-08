<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class CatatAktivitas
{
    /**
     * Mencatat email pengguna dan path setiap request ke grup /admin.
     */
    public function handle(Request $request, Closure $next): Response
    {
        Log::info('Aktivitas admin', [
            'email' => $request->user()?->email ?? 'guest',
            'method' => $request->method(),
            'path' => $request->path(),
        ]);

        return $next($request);
    }
}
