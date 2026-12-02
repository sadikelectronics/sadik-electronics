<?php

namespace App\Http\Middleware;

use App\Models\Redirection;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HandleRedirections
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->isMethod('GET') && ! $request->isMethod('HEAD')) {
            return $next($request);
        }

        // Only the storefront; never the admin panel
        if ($request->getHost() !== config('sadik.frontend_domain')) {
            return $next($request);
        }

        $map = Redirection::map();

        if ($map) {
            $withQuery = Redirection::normalize($request->getRequestUri());
            $pathOnly = strtok($withQuery, '?');

            $hit = $map[$withQuery] ?? $map[$pathOnly] ?? null;

            if ($hit) {
                $to = $hit['to'];
                $isRelative = ! preg_match('#^https?://#i', $to);

                // Never redirect a URL to itself (avoids loops)
                if (! ($isRelative && in_array(Redirection::normalize($to), [$withQuery, $pathOnly], true))) {
                    return redirect()->to($isRelative ? '/'.ltrim($to, '/') : $to, $hit['type']);
                }
            }
        }

        return $next($request);
    }
}
