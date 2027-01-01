<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{

    public const AVAILABLE_LOCALES = ['ar', 'en'];
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is('api/*')) {
            $locale = substr((string) $request->header('Accept-Language'), 0, 2) ?: $request->user()?->locale;
        } else {
            $locale = $request->session()->get('locale')?? $request->user()?->locale;
        }

        if (! in_array($locale, self::AVAILABLE_LOCALES)) {
            $locale = config('app.locale');
        }

        app()->setLocale($locale);

        return $next($request);
    }
}
