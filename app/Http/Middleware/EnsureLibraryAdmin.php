<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureLibraryAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->is_admin) {
            if ($request->expectsJson()) {
                abort(403, 'Akses ditolak. Hanya admin perpustakaan.');
            }

            return redirect()->route('library.admin.login')
                ->with('error', 'Silakan login sebagai Admin Prudent Library terlebih dahulu.');
        }

        return $next($request);
    }
}
