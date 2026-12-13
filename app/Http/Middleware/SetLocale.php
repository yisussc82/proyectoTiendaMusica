<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->user()?->locale ?? $request->session()->get('locale');

        if (array_key_exists((string) $locale, config('shop.locales'))) {
            app()->setLocale($locale);
        }

        return $next($request);
    }
}
