@extends('layouts.app')

@section('page-title')
    @lang('login.downloads')
@endsection

@section('content')

<link rel="stylesheet" href="{{ URL::asset('css/terms_of_service.css')}}">

<div>  
    <h1>@lang('login.downloads')</h1>
</div>

@endsection