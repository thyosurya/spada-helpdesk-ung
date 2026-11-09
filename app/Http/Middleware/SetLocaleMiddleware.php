<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocaleMiddleware
{
    /**
     * KN-06 (Tabel 2.28): Mendukung antarmuka dwibahasa Indonesia (id) dan Inggris (en).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $requested = $request->query('lang')
            ?? $request->header('X-Locale')
            ?? $request->user()?->preferred_locale
            ?? $request->getPreferredLanguage(['id', 'en'])
            ?? 'id';

        $locale = str_starts_with(strtolower((string) $requested), 'en') ? 'en' : 'id';

        app()->setLocale($locale);
        $request->attributes->set('resolved_locale', $locale);

        /** @var Response $response */
        $response = $next($request);
        $response->headers->set('Content-Language', $locale);

        return $response;
    }
}

