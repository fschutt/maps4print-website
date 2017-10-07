@extends('layouts.app')

@section('content')
<div id="m4p-website-not-found-container">
    <h2>@lang('messages.website_not_found')</h2>
    <p>@lang('messages.website_not_found_desc')</p>
    <a href="{{ url('/') }}" class="search round-corners-all">@lang('login.homepage')</a>
</div>

<style type="text/css">
    #m4p-website-not-found-container {
        max-width: 1080px;
        width: 100%;
        margin: 0 auto;
        margin-top: 20px;
    }
    #m4p-website-not-found-container h2 {
        margin-bottom: 20px;
    }
    #m4p-website-not-found-container p {
        max-width: 700px;
    }
    #m4p-website-not-found-container a {
        max-width: 300px;
        margin: 0px;
        margin-top: 20px;
        text-decoration: none;
    }
</style>
@endsection