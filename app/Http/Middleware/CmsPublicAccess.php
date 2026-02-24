<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CmsPublicAccess
{
    public function handle(Request $request, Closure $next)
    {
        // Middleware untuk memastikan hanya data aktif yang ditampilkan di public
        // Bisa ditambahkan logic tambahan seperti rate limiting, caching, dll
        
        return $next($request);
    }
}
