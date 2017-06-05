@extends('editor')

@section('editor-content')
<link rel="stylesheet" type="text/css" href="{{ URL::asset('css/select-map-clean.css') }}" />

<!--Background map-->
<div id="mapid" class="noselect">
    <!--Search box-->
    <div id="m4p-search" class="shadow">
        <form id="m4p-search-box-form">
            <input type="text" placeholder="@lang('editor.search_city')" id="m4p-search-text"  
            value="" size="0" aria-label="Stadt suchen" autocomplete="off"/>
            <div id="m4p-search-button" value="" type="submit" class="noselect">
                <i class="material-icons">search</i>
            </div>
        </form>

        <div id="m4p-search-results-wrapper" class="noselect">
            <ul id="m4p-search-results" class="noselect"></ul>
        </div>
    </div>

    <!--Set Marker-->
    <div id="m4p-set-marker" onclick="add_marker()" class="shadow noselect">
        <i class="large material-icons">&#xE567;</i>
        <strong>@lang('editor.set_marker')</strong>
    </div>

    <!-- Attribution -->
    <div class="m4p-map-attribution noselect">
        <a href="http://www.openstreetmap.org/copyright" class="noselect">
            &copy; OpenStreetMap contributors
        </a>
    </div>
</div> 

<!--Order process sidebar-->
<div id="m4p-sidebar">
    <h3 class="subheading">@lang('editor.my_maps')</h3>
    <div id="m4p-map-list-container">
        <ul id="m4p-map-list"></ul>
        
        <a href="javascript:void(0)" id="m4p-order-add-map" class="round-corners-all noselect" onclick="add_map()">
            <i class="material-icons">add</i>@lang('editor.add_map')
        </a>
    </div>
    <div id="m4p-checkout-errors"></div>
    <a href="javascript:void(0)" id="m4p-order-next-step" class="round-corners-all disabled noselect" 
    onclick="proceed_checkout()">
        @lang('editor.next_step')
    </a>
</div>
<!-- <script type="text/javascript" src="{{ URL::asset('js/leaflet/proj4.min.js')}}"></script>  -->
<!-- <script type="text/javascript" src="{{ URL::asset('js/leaflet/proj4leaflet.js')}}"></script> -->
<script type="text/javascript">
/*
    var crs = new L.Proj.CRS('EPSG:3395', 
        '+lon_0=0 +proj=merc +k=1 +x_0=0 +y_0=0 +ellps=WGS84 +datum=WGS84 +units=m +no_defs',
        {resolutions: [8192, 4096, 2048] }
    );
    */
    var map = L.map('mapid', {
        center: [30.60371874069731, 3.8671875000000004],
        format: 'jpg80',
        zoom: 2,
        minZoom: 2,
        maxZoom: 16,
        attributionControl: false,
        preferCanvas: true, 
        reuseTiles: true, 
        unloadInvisibleTiles: false,
        maxBoundsViscosity: 1.0,
        continuousWorld: false,
        worldCopyJump: true,
        noWrap: true,
    });
    // map.setMaxBounds([[90, -180], [-90, 180]]);
    map.zoomControl.setPosition('topright');
    L.tileLayer('https://api.mapbox.com/styles/v1/mapbox/streets-v10/tiles/256/{z}/{x}/{y}?access_token=pk.eyJ1IjoibWFwczRwcmludCIsImEiOiJjaXducWZ3eXAwMDFiMnlueWZqMmFxNmlxIn0.tmenyXW08CjqjupZ_vNOpQ', {
        attribution: '&copy; <a href="http://osm.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);
</script>

<script>
    // setup for the draggable markers
    var drag_icon_normal_src = "{{ URL::asset('img/background-marker-drag-sm.svg')}}";
    var drag_icon_normal = L.icon({
        iconUrl: drag_icon_normal_src,
        iconSize: [20, 20],
    });

    var drag_icon_middle_src = "{{ URL::asset('img/background-marker-middle.svg')}}";
    var drag_icon_middle = L.icon({
        iconUrl: drag_icon_middle_src,
        iconSize: [30, 30],
    });
</script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyA1E7snYF4pXFFqU3sRYQUE3i8TDciv0YI&libraries=places&language=@lang('messages.app_lang')"></script>
<script type="text/javascript" src="{{ URL::asset('js/custom/utmconvert.js')}}"></script>
<script type="text/javascript" src="{{ URL::asset('js/custom/search_google_maps.js')}}"></script>
@endsection
