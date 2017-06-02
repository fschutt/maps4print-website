@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ URL::asset('css/register.css')}}">

<div>
    <form role="form" method="POST" action="{{ route('login') }}">
        {{ csrf_field() }}

        <h1>@lang('login.login')</h1>

        <div class="{{ $errors->has('email') ? ' has-error' : '' }}">
            <label for="email" class="col-md-4 control-label">@lang('login.email')</label>
            <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required autofocus>
        </div>

        <div class="{{ $errors->has('password') ? ' has-error' : '' }}">
            <label for="password" class="col-md-4 control-label">@lang('login.password')</label>
            <input id="password" type="password" class="form-control" name="password" required>
        </div>

        <!-- always remember user -->
        <input type="hidden" name="remember" checked />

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
                <a href="redirect/facebook">FB Login</a>
                <a href="redirect/twitter">Twitter Login</a>
                <a href="redirect/google">Google Login</a>
                <a id="forgot-password" href="{{ route('password.request') }}">@lang('login.forgot_password')</a>
                <button id="submit" class="search round-corners-all" type="submit">@lang('login.login')</button>
            </span>
        </div>

    </form>
</div>
@endsection
