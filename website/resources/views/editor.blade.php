@extends('layouts.nofooter')

@section('content')

<!-- Scripts & Styles-->

<link rel="stylesheet" type="text/css" href="{{ URL::asset('css/leaflet.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ URL::asset('css/editor-clean.css') }}" />

<script type="text/javascript" src="{{ URL::asset('js/angular.min.js') }}"></script>
<script type="text/javascript" scr="{{ URL::asset('js/select-map.js') }}"></script>
<script type="text/javascript" src="{{ URL::asset('js/leaflet/leaflet.js') }}"></script>

<!-- Map editor -->
<!-- tracking header-->
<div id="m4p-order-process" class="shadow">
    <div>
        <a href="{{ route('editor.select-map') }}">
            <h3 {{ ((Route::is('editor.select-map') || Route::is('editor')) ? 'class=active' : '') }}>@lang('editor.choose_map') ></h3>
        </a>
        <a href="{{ route('editor.select-style') }}">
            <h3 {{ (Route::is('editor.select-style') ? 'class=active' : '') }}>@lang('editor.select_style') ></h3>
        </a>
        <a href="{{ route('editor.login') }}">
            <h3 {{ (Route::is('editor.login') ? 'class=active' : '') }}>@lang('editor.register_page') ></h3>
        </a>
        <a href="{{ route('editor.order-map') }}">
            <h3 {{ (Route::is('editor.order-map') ? 'class=active' : '') }}>@lang('editor.order_map')</h3>
        </a>
    </div>
</div>
<!-- end tracking header-->

<!-- map -->
<div id="order-switch">
    <div class="order-switch-page" >
       @yield('editor-content')
    </div>
</div>
<!-- end map -->

<!-- End Map editor -->

@endsection