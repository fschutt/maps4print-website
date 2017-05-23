@extends('layouts.nofooter')

@section('content')

<!-- Scripts & Styles-->

<link rel="stylesheet" type="text/css" href="{{ URL::asset('css/leaflet.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ URL::asset('css/editor-clean.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ URL::asset('css/select-map-clean.css') }}" />

<script type="text/javascript" src="{{ URL::asset('js/angular.min.js') }}"></script>
<script type="text/javascript" scr="{{ URL::asset('js/select-map.js') }}"></script>
<script type="text/javascript" src="{{ URL::asset('js/leaflet/leaflet.js') }}"></script>

<!-- <script type="text/javascript" src="{{ URL::asset('js/cssrefresh.js') }}"></script> -->

<!-- Map editor -->
<!-- tracking header-->
<div id="m4p-order-process" class="shadow">
    <div>
        <h3 class="subheading" ng-class="(orderProcessSlideNum==1) ? 'active' : ''">@lang('editor.choose_map')</h3>
        <h3 class="subheading" ng-class="(orderProcessSlideNum==2) ? 'active' : ''">@lang('editor.select_style')</h3>
        <h3 class="subheading" ng-class="(orderProcessSlideNum==3) ? 'active' : ''">@lang('editor.order_map')</h3>
    </div>
</div>
<!-- end tracking header-->

<!-- map -->
<div id="order-switch" ng-switch on="orderProcessSlideNum" ng-controller="OrderProgress">
    <div class="order-switch-page" ng-switch-when="1" >
       @include('includes.select-map')
    </div>
</div>
<!-- end map -->

<!-- End Map editor -->

@endsection