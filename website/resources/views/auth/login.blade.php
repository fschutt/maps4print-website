@extends('layouts.app')

@section('no-account-link')
    <a href="{{ URL::to('/register') }}">@lang('login.no_account')</a>
@endsection

@section('page-title')
    @lang('login.login')
@endsection

@section('content')
    @include('includes.login')
@endsection
