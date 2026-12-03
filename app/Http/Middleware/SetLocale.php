<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public const LOCALES = ['en', 'bn'];

    public function handle(Request $request, Closure $next): Response
    {
        // Storefront only: the admin panel always stays in English.
        if ($request->getHost() !== config('sadik.admin_domain')) {
            $locale = $request->cookie('lang');

            if (in_array($locale, self::LOCALES, true)) {
                app()->setLocale($locale);
            }
        }

        return $next($request);
    }
}
