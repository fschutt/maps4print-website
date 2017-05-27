@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ URL::asset('css/login.css')}}">

<div>
    <form role="form" method="POST" action="{{ route('password.request') }}">

        @if (session('status'))
            <!-- password mail sent -->
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        {{ csrf_field() }}
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="{{ $errors->has('email') ? ' has-error' : '' }}">
            <label for="email" class="col-md-4 control-label">@lang('login.email')</label>
            <input id="email" type="email" class="form-control" name="email" value="{{ $email or old('email') }}" required autofocus>
        </div>

        <div class="{{ $errors->has('password') ? ' has-error' : '' }}">
            <label for="password" class="col-md-4 control-label">@lang('login.password')</label>
            <input id="password" type="password" class="form-control" name="password" required>
        </div>

        <div class="{{ $errors->has('password_confirmation') ? ' has-error' : '' }}">
            <label for="password-confirm" class="col-md-4 control-label">@lang('login.password_confirm')</label>
            <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required>
        </div>

        <!-- errors -->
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
        @if ($errors->has('password_confirmation'))
        <span class="help-block">
            <strong>{{ $errors->first('password_confirmation') }}</strong>
        </span>
        @endif

        <div>
            <span>
                <button type="submit" class="search" id="submit">@lang('register.reset_password_btn')</button>
            </span>
        </div>

    </form>
</div>

@endsection
