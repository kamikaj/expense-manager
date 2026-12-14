<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public const LOCALES = ['pl', 'en'];

    public function handle(Request $request, Closure $next): Response
    {
        $locale = session('locale', 'pl');

        if (! in_array($locale, self::LOCALES, true)) {
            $locale = 'pl';
        }

        App::setLocale($locale);
        Carbon::setLocale($locale);

        return $next($request);
    }
}