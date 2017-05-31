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
        <ul id="m4p-map-list">

            <!--
            <li>
                <div class="m4p-map-name">
                    <input type="text" placeholder="@lang('editor.enter_map_name')" maxlength="50"></input>
                    <i class="clickable">&#xE3B4;</i>
                    <i class="m4p-map-remove-map noselect clickable">&#xE5CD;</i>
                </div>
                <div class="m4p-map-dimension">
                    <input type="tel" placeholder="@lang('editor.width')" value="" 
                           onkeypress="only_accept_number(event)" /></input>
                    <p>mm&nbsp;x&nbsp;</p>
                    <input type="tel" placeholder="@lang('editor.height')" value="" 
                           onkeypress="only_accept_number(event)" /></input>
                    <p>mm</p>
                </div>
                <div class="m4p-map-scale">
                    <p>@lang('editor.scale'): 1 : </p>
                    <input type="tel" placeholder="@lang('editor.enter_scale')" 
                         onkeypress="only_accept_number(event)"></input>
                    <i class="clickable" class="noselect">lock_open</i>
                    <i class="m4p-locked noselect clickable" value="" >lock</i>
                </div>
            </li>
            -->

        </ul>
            
        <a href="javascript:void(0)" id="m4p-order-add-map" class="round-corners-all noselect" onclick="add_map()">
            <i class="material-icons">add</i>@lang('editor.add_map')
        </a>
    </div>
    <a href="javascript:void(0)" id="m4p-order-next-step" class="round-corners-all disabled noselect" 
       onclick="proceed_order_select_style()">
        @lang('editor.next_step')
    </a>
</div>

<script type="text/javascript">
    // var map = L.map('mapid').setView([35.60371874069731, -3.8671875000000004], 19);
    var map = L.map('mapid', {
            center: [35.60371874069731, -3.8671875000000004],
            format: 'jpg80',
            zoom: 2,
            minZoom: 2,
            attributionControl: false,
            preferCanvas: true, 
            reuseTiles: true, 
            unloadInvisibleTiles: false,
        });

    map.zoomControl.setPosition('topright');
    L.tileLayer('https://api.mapbox.com/styles/v1/mapbox/streets-v10/tiles/256/{z}/{x}/{y}?access_token=pk.eyJ1IjoibWFwczRwcmludCIsImEiOiJjaXducWZ3eXAwMDFiMnlueWZqMmFxNmlxIn0.tmenyXW08CjqjupZ_vNOpQ', {
        attribution: '&copy; <a href="http://osm.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);
</script>

<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyA1E7snYF4pXFFqU3sRYQUE3i8TDciv0YI&libraries=places&language=@lang('messages.app_lang')"></script>
<script type="text/javascript" src="{{ URL::asset('js/custom/search_google_maps.js')}}"></script>