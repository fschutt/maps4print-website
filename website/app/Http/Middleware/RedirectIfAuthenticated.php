<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  $guard
     * @return mixed
     */
    public function handle($request, Closure $next, $guard = null)
    {
        if (Auth::guard($guard)->check()) {
            if ($request->session()->has('before-login-interrupt-url')) {
                $url = $request->session()->get('before-login-interrupt-url');
                $request->session()->forget('before-login-interrupt-url');
                return redirect($url);
            }
            return redirect(route('user.account'));
        }

        return $next($request);
    }
}
