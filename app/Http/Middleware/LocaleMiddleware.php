<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\App;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class LocaleMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Retrieve the locale from the session or default to 'en'
        $locale = Session::get('locale', 'en');

        // Set the application's locale
        App::setLocale($locale);

        return $next($request);
    }
}
