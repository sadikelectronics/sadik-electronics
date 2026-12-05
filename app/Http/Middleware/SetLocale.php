<?php

namespace App\Http\Middleware;

use App\Models\SiteSetting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public const LOCALES = ['en', 'bn'];

    public function handle(Request $request, Closure $next): Response
    {
        // Storefront only, and only when Bangla is switched on in Site Settings.
        if ($request->getHost() !== config('sadik.admin_domain') && SiteSetting::current()->bangla_enabled) {
            $locale = $request->cookie('lang');

            if (in_array($locale, self::LOCALES, true)) {
                app()->setLocale($locale);
            }
        }

        return $next($request);
    }
}
