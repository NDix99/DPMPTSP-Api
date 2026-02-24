<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Cors
{
    public function handle(Request $request, Closure $next)
    {
        // Get allowed origins from environment or use default
        $allowedOrigins = [
            'http://localhost:3000',
            'http://127.0.0.1:3000',
            'https://dpmptsp-madiun.vercel.app',
            'https://siwali.madiunkab.go.id',
            'https://api-siwali.madiunkab.go.id',
            'https://api-siwali.temankoding.com',
        ];

        // Add FRONTEND_URL from env if set
        if ($frontendUrl = env('FRONTEND_URL')) {
            $allowedOrigins[] = $frontendUrl;
        }

        $origin = $request->headers->get('Origin');

        // Check if origin is allowed or is localhost with any port or madiunkab.go.id/temankoding.com subdomain
        $isAllowed = in_array($origin, $allowedOrigins) || 
                     (preg_match('/^http:\/\/(localhost|127\.0\.0\.1):\d+$/', $origin)) ||
                     (preg_match('/^https:\/\/.*\.madiunkab\.go\.id$/', $origin)) ||
                     (preg_match('/^https:\/\/.*\.temankoding\.com$/', $origin));

        // Handle preflight OPTIONS request
        if ($request->getMethod() === 'OPTIONS') {
            $response = response('', 200);
            
            if ($isAllowed) {
                $response->headers->set('Access-Control-Allow-Origin', $origin);
                $response->headers->set('Access-Control-Allow-Credentials', 'true');
            }
            
            $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, PATCH, DELETE, OPTIONS');
            $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With, Accept, Origin, X-CSRF-TOKEN');
            $response->headers->set('Access-Control-Max-Age', '86400');
            $response->headers->set('Vary', 'Origin');
            
            return $response;
        }

        // Process the request
        $response = $next($request);

        // Add CORS headers to response
        if ($isAllowed) {
            $response->headers->set('Access-Control-Allow-Origin', $origin);
            $response->headers->set('Access-Control-Allow-Credentials', 'true');
        }

        $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, PATCH, DELETE, OPTIONS');
        $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With, Accept, Origin, X-CSRF-TOKEN');
        $response->headers->set('Vary', 'Origin');

        return $response;
    }
}
