<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! $request->user() || ! $request->user()->hasRole(...$roles)) {
            if ($request->expectsJson()) {
                abort(403, 'Akses ditolak. Peran akun Anda tidak memiliki wewenang untuk aksi tersebut.');
            }

            return redirect()->back()->with('alert', [
                'type' => 'error',
                'message' => 'Akses ditolak! Peran akun Anda tidak memiliki wewenang untuk aksi tersebut.',
            ]);
        }

        return $next($request);
    }
}
