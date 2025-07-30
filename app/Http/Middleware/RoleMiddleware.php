<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string[]  ...$roles  
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Cek jika user tidak login ATAU rolenya tidak ada di dalam daftar role yang diizinkan
        if (!Auth::check() || !in_array(Auth::user()->role, $roles)) { // <-- PERUBAHAN: Menggunakan in_array
            abort(403, 'Anda tidak memiliki akses.');
        }

        return $next($request);
    }
}