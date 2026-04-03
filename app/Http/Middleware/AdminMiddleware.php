<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
{
    // kalau belum login
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    // kalau admin / super admin → boleh lanjut
    if (in_array(auth()->user()->role, ['admin', 'super_admin'])) {
        return $next($request);
    }

    // kalau bukan → TOLAK
    return redirect('/')->with('error', 'Akses ditolak!');
}

}