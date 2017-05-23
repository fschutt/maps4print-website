@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ URL::asset('css/register.css')}}">

<div>
<form class="form-horizontal" role="form" method="POST" action="{{ route('register') }}">
    {{ csrf_field() }}

    <h1>@lang('login.register')</h1>
    <div class="{{ $errors->has('name') ? ' has-error' : '' }}">
        <label for="name" class="col-md-4 control-label">@lang('login.name')</label>
        <input id="name" type="text" class="form-control" name="name" value="{{ old('name') }}" required autofocus>
    </div>

    <div class="{{ $errors->has('email') ? ' has-error' : '' }}">
        <label for="email" class="col-md-4 control-label">@lang('login.email')</label>
        <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required>
    </div>

    <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
        <label for="password" class="col-md-4 control-label">@lang('login.password')</label>
        <input id="password" type="password" class="form-control" name="password" required>
    </div>

    <div class="form-group">
        <label for="password-confirm" class="col-md-4 control-label">@lang('login.password_confirm')</label>
        <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required>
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
        <button id="submit" class="search round-corners-all" type="submit" class="btn btn-primary">@lang('login.register')</button>
    </div>
</form>
</div>

@endsection
