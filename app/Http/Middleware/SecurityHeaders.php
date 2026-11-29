<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Stop other sites from putting yours in a frame (clickjacking)
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        // Browsers must not guess file types
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        // Don't leak full URLs (order codes etc.) to other sites
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        // Your site never needs these device features
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        // Only on HTTPS (live site); has no effect on http://localhost
        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000');
        }

        return $response;
    }
}
