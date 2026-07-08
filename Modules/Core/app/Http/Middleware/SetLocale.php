<?php

namespace Modules\Core\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Locales the application can serve.
     *
     * @var string[]
     */
    protected array $supported = ['ar', 'en'];

    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->getPreferredLanguage($this->supported)
            ?? config('app.fallback_locale', 'en');

        app()->setLocale($locale);

        return $next($request);
    }
}
