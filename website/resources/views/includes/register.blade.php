<link rel="stylesheet" href="{{ URL::asset('css/register.css')}}">

<div id="register-login-wrapper">  
    <div id="login-forms-wrapper">
        <div>
        <h1>@lang('login.register')</h1>
        <form role="form" method="POST" action="{{ route('register') }}">
            {{ csrf_field() }}
            <div class="{{ $errors->has('name') ? ' has-error' : '' }}">
                <label for="name" class="col-md-4 control-label">@lang('login.name')</label>
                <input id="name" type="text" tabindex="1" class="form-control" name="name" value="{{ old('name') }}" required autofocus>
            </div>

            <div class="{{ $errors->has('email') ? ' has-error' : '' }}">
                <label for="email" class="col-md-4 control-label">@lang('login.email')</label>
                <input id="email" type="email" tabindex="2" class="form-control" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
                <label for="password" class="col-md-4 control-label">@lang('login.password')</label>
                <input id="password" type="password" tabindex="3" class="form-control" name="password" required>
            </div>

            <div class="form-group">
                <label for="password-confirm" class="col-md-4 control-label">@lang('login.password_confirm')</label>
                <input id="password-confirm" tabindex="4" type="password" class="form-control" name="password_confirmation" required>
            </div>

            <!-- errors-->
            @if ($errors->has('name'))
            <span class="help-block">
                <strong>{{ $errors->first('name') }}</strong>
            </span>
            @endif
            @if ($errors->has('email'))
            <span class="help-block">
                <strong>{{ $errors->first('email') }}</strong>
            </span>
            @endif
            @if ($errors->has('password'))
            <span class="help-block">
                <strong>{{ $errors->first('password') }}</strong>
            </span>
            @endif

            <div>  
                <span>
                    <span>
                        @yield('have-account-link')
                    </span>
                    <button id="submit" tabindex="5" class="search round-corners-all" type="submit">@lang('login.register')</button>
                </span>
            </div>

        </form>
        </div>
        <div id="external-login">
            <h3>@lang('login.register_with')</h3>
            <a href="{{ url('redirect/facebook') }}" tabindex="6" id="login-facebook">
                <img src="{{ URL::asset('img/facebook.svg') }}" />
                <p>@lang('login.register_with_facebook')</p>
            </a>
            <a href="{{ url('redirect/twitter') }}" tabindex="7" id="login-twitter">
                <img src="{{ URL::asset('img/twitter.svg') }}" />
                <p>@lang('login.register_with_twitter')</p>
            </a>
            <a href="{{ url('redirect/google') }}" tabindex="8" id="login-google">
                <img src="{{ URL::asset('img/google.svg') }}" />
                <p>@lang('login.register_with_google')</p>
            </a>
        </div>
    </div>
</div>