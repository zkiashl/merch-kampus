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
        $email = $request->user()?->email ?? 'guest';
        $path = $request->path();

        Log::info("Aktivitas Admin - Email: {$email} | Method: {$request->method()} | Path: /{$path}");

        return $next($request);
    }
}