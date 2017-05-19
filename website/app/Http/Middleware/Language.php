<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Session;

class Language
{
    /// Sets the language on each request to the native language of the user
    public function handle($request, Closure $next)
    {
        $native_lang = $request->server('HTTP_ACCEPT_LANGUAGE');

        if (preg_match("/\bde\b/i", $native_lang)) {
            App::setLocale('de');
        } else {
            App::setLocale('en');
        }

        return $next($request);
    }
}
