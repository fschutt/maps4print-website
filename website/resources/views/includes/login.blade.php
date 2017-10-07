<!-- Partial login form -->
<link rel="stylesheet" href="{{ URL::asset('css/register.css')}}">

<div id="login-login-wrapper" @yield('view-hidden')>  
    <div id="login-forms-wrapper">
        <div>
            <h1>@lang('login.login')</h1>
            <form role="form" method="POST" action="{{ route('login') }}">
                {{ csrf_field() }}

                <div class="{{ $errors->has('email') ? ' has-error' : '' }}">
                    <label for="email" class="col-md-4 control-label">@lang('login.email')</label>
                    <input id="email" type="email" tabindex="1" class="form-control" name="email" value="{{ old('email') }}" required autofocus>
                </div>

                <div class="{{ $errors->has('password') ? ' has-error' : '' }}">
                    <label for="password" class="col-md-4 control-label">@lang('login.password')</label>
                    <input id="password" type="password" tabindex="2" class="form-control" name="password" required>
                </div>

                <!-- always remember user -->
                <input type="hidden" name="remember" checked="checked" />

                @if ($errors->has('email'))
                <div class="help-block has-error">
                    <p>{{ $errors->first('email') }}</p>
                </div>
                @endif

                @if ($errors->has('password'))
                <div class="help-block has-error">
                    <p>{{ $errors->first('password') }}</p>
                </div>
                @endif

                <!-- Social login-->
                <div>
                    <span>
                        <span>
                            <a id="forgot-password" href="{{ route('password.request') }}">@lang('login.forgot_password')</a>
                            @yield('no-account-link')
                        </span>
                        <button id="submit" tabindex="3" class="search round-corners-all" type="submit">@lang('login.login')</button>
                    </span>
                </div>
            </form>
        </div>
        <div id="external-login">
            <h3>@lang('login.login_with')</h3>
            <a href="{{ url('redirect/facebook') }}" id="login-facebook" tabindex="4">
                <img src="{{ URL::asset('img/facebook.svg') }}" />
                <p>@lang('login.login_with_facebook')</p>
            </a>
            <a href="{{ url('redirect/twitter') }}" id="login-twitter" tabindex="5">
                <img src="{{ URL::asset('img/twitter.svg') }}" />
                <p>@lang('login.login_with_twitter')</p>
            </a>
            <a href="{{ url('redirect/google') }}" id="login-google" tabindex="6">
                <img src="{{ URL::asset('img/google.svg') }}" />
                <p>@lang('login.login_with_google')</p>
            </a>
        </div>
    </div>
</div>