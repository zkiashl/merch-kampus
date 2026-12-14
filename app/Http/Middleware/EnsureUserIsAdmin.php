<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Izinkan hanya akun admin untuk menghapus produk.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || $user->email !== 'admin@merch.test') {
            abort(403, 'Hanya admin yang boleh melakukan aksi ini.');
        }

        return $next($request);
    }
}