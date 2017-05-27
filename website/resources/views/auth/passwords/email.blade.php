@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ URL::asset('css/register.css')}}">


<div>
    <form role="form" method="POST" action="{{ route('password.email') }}">
        {{ csrf_field() }}

        <h1>@lang('login.reset_password')</h1>

        <!-- email sent success -->
        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        <div class="{{ $errors->has('email') ? ' has-error' : '' }}">
            <label for="email" class="col-md-4 control-label">@lang('login.email')</label>
            <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required>
        </div>

        <!-- errors -->
        @if ($errors->has('email'))
        <span class="help-block">
            <strong>{{ $errors->first('email') }}</strong>
        </span>
        @endif

        <div>
            <span>
                <button id="submit" class="search round-corners-all" type="submit">@lang('login.send_reset_password_link')</button>
            </span>
        </div>

    </form>
</div>
@endsection
