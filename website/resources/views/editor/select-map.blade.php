@extends('editor')

@section('editor-content')
<link rel="stylesheet" type="text/css" href="{{ URL::asset('css/leaflet.css') }}" />
<script type="text/javascript" src="{{ URL::asset('js/leaflet/leaflet.js') }}"></script>
<link rel="stylesheet" type="text/css" href="{{ URL::asset('css/select-map-clean.css') }}" />
<meta name="csrf-token" content="{{ csrf_token() }}" />

<script>
    var lang_select_one_map_error = "@lang('editor.select_one_map')";
    var lang_enter_map_name = "@lang('editor.enter_map_name')";
    var lang_width = "@lang('editor.width')";
    var lang_height = "@lang('editor.height')";
    var lang_scale = "@lang('editor.scale')";
    var lang_enter_scale = "@lang('editor.enter_scale')";
    // if there are maps from a cookie / session, this will be filled
    var init_maps = {!! $maps !!};
    var order_process_maps = [];
</script>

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
        <a href="https://www.mapbox.com/about/maps/" class="noselect">
            &copy; Mapbox |
        </a>
        <a href="http://www.openstreetmap.org/copyright" class="noselect">
            &copy; OpenStreetMap contributors |
        </a>
        <a href="https://www.mapbox.com/feedback/" target="_blank" class="noselect">
            Improve this map
        </a>
    </div>
</div> 

<!--Order process sidebar-->
<div id="m4p-sidebar">
    <form id="submit-form-maps" onsubmit="proceed_checkout(event)">
        
    <h3 class="subheading">@lang('editor.my_maps')</h3>
    <div id="m4p-map-list-container">
        <a href="javascript:void(0)" id="m4p-order-add-map" class="round-corners-all noselect" onclick="add_new_empty_map()">
            <i class="material-icons">add</i>@lang('editor.add_map')
        </a>
        <ul id="m4p-map-list"></ul>
    </div>
    <div id="m4p-checkout-errors">
        @foreach($errors as $error)
        <p>{{ $error }}</p>
        @endforeach
    </div>
    <input type="submit" href="javascript:void(0)" id="m4p-order-next-step" class="round-corners-all disabled noselect" 
           value="@lang('editor.next_step')" />
    </form>
</div>

<script type="text/javascript">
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
    L.tileLayer('https://api.mapbox.com/styles/v1/mapbox/outdoors-v10/tiles/256/{z}/{x}/{y}?access_token=pk.eyJ1IjoibWFwczRwcmludCIsImEiOiJjaXducWZ3eXAwMDFiMnlueWZqMmFxNmlxIn0.tmenyXW08CjqjupZ_vNOpQ', {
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
<script type="text/javascript" src="{{ URL::asset('js/custom/mercator_convert.js')}}"></script>
<script type="text/javascript" src="{{ URL::asset('js/custom/select_map.js')}}"></script>
@endsection
