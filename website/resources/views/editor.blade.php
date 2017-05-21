@extends('layouts.nofooter')

@section('content')

<!-- Map editor -->
<div ng-app="M4POrderProcess">
    <!-- tracking header-->
    <div class="m4p-order-process shadow" >
        <div class="container-lrg">
            <div class="m4p-order-process-font horizontal">
                <h2 class="subheading" ng-class="(orderProcessSlideNum==1) ? 'active' : ''">
                    1.&nbsp;Kartenausschnitt wählen
                </h2>
                <h2 class="subheading" ng-class="(orderProcessSlideNum==2) ? 'active' : ''">2.&nbsp;Stil wählen</h2>
                <h2 class="subheading" ng-class="(orderProcessSlideNum==3) ? 'active' : ''">3.&nbsp;Bestellen</h2>
            </div>
        </div>
    </div>
    <!-- end tracking header-->

    <!-- map -->
    <div id="order-switch" ng-switch on="orderProcessSlideNum" ng-controller="OrderProgress">
        <div class="order-switch-page" ng-switch-when="1" >
           @include('select-map')
        </div>
        <div class="order-switch-page" ng-switch-when="2">
            @include('select-style')
        </div>
        <div class="order-switch-page" ng-switch-when="3">
            @include('order-map')
        </div>
    </div>
    <!-- end map -->

</div>
<!-- End Map editor -->

<!-- Scripts & Styles-->
{!! Html::style('css/leaflet.css') !!}
{!! Html::style('css/editor.css') !!}
{!! Html::style('css/select-style.css') !!}

{!! HTML::script('js/leaflet.js'); !!}
{!! HTML::script('js/angular.min.js'); !!}
{!! HTML::script('js/select-map.js'); !!}
{!! HTML::script('js/select-style.js'); !!}

@endsection