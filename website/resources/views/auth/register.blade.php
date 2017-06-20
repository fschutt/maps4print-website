@extends('layouts.app')

@section('have-account-link')
    <a href="{{ URL::to('/login') }}">@lang('login.have_account')</a>
@endsection

@section('page-title')
    @lang('login.register')
@endsection

@section('content')
    @include('includes.register')
@endsection
