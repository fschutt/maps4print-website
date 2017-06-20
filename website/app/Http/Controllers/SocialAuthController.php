<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\SocialAccountService;
use Socialite;
use URL;

class SocialAuthController extends Controller
{
    public function redirect($provider)
    {
        return Socialite::driver($provider)->redirect();   
    }   

    // called on route "site.com/callback/facebook"
    // then provider = "facebook"
    public function callback(Request $request, SocialAccountService $service, $provider)
    {
        $user = $service->createOrGetUser(Socialite::driver($provider));
        auth()->login($user, true);

        if ($request->session()->has('before-login-interrupt-url')) {
            $url = $request->session()->get('before-login-interrupt-url');
            $request->session()->forget('before-login-interrupt-url');
            return redirect($url);
        }

        return redirect(route('user.account'));
    }
}