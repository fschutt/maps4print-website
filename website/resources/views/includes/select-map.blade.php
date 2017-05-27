<!--Background map-->
<div id="mapid" class="noselect" 
     ng-controller="LeafLetMap" ng-init="updateZoom()" 
     ng-scroll="updateZoom()">

    <!--Search box-->
    <div id="m4p-search" class="shadow" ng-controller="Search" >
        <form ng-submit="OSMSearchFun()" id="m4p-search-box-form">
            <input type="text" placeholder="@lang('editor.search_city')" id="m4p-search-text" 
                   ng-model="OSMSearch" value="" 
                   aria-label="Stadt suchen" autocomplete="off"/>
            <div id="m4p-search-button" ng-click="OSMSearchFun()" value="" class="noselect">
                <i class="material-icons">search</i>
            </div>
        </form>

        <div id="m4p-editor-search-results" ng-if="OSMSearchResults">
            <div class="load-bar">
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
            </div>
            <ul>
                <li ng-repeat="searchResult in OSMSearchResults" 
                    ng-bind="searchResult.display_name" 
                    ng-click="zoomToBBox(searchResult.boundingbox)">
                </li>
            </ul>
        </div>
    </div>

    <!--Set Marker-->
    <div id="m4p-set-marker" ng-click="addMarkerAtCenter()" class="shadow">
        <i class="large material-icons">&#xE567;</i>
        <strong>@lang('editor.set_marker')</strong>
    </div>
</div> 

<!--Order process sidebar-->
<div id="m4p-sidebar">
    <h3 class="subheading">@lang('editor.maps')</h2>
    <ul>
        <!-- Example map entry-->
        <li>
            <!-- Row 1 -->
            <div class="m4p-map-name">
                <input type="text" placeholder="@lang('editor.enter_map_name')" maxlength="50"></input>
                <i class="clickable" ng-click="zoomToMap()">&#xE3B4;</i>
                <i class="m4p-map-remove-map noselect clickable" ng-click="removeMapFromList()">&#xE5CD;</i>
            </div>
            <!-- Row 2 -->
            <div class="m4p-map-dimension">
                <input type="tel" placeholder="@lang('editor.width')" value="" 
                       onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode == 0" /></input>
                <p>mm&nbsp;x&nbsp;</p>
                <input type="tel" placeholder="@lang('editor.height')" value="" 
                       onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode == 0" /></input>
                <p>mm</p>
            </div>
            <div class="m4p-map-scale">
                <p>@lang('editor.scale'): 1 : </p>
                <input type="tel" placeholder="@lang('editor.enter_scale')" 
                     onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode == 0"></input>
                <i class="clickable" class="noselect" ng-click="closeLockScale()">&#xE898;</i>
                <i class="m4p-locked noselect clickable" value="" ng-click="openLockScale()">&#xE897;</i>
        </li>
    </ul>
    <a href="#" id="m4p-order-add-map" class="round-corners-all" ng-click="addMapToMapList()">@lang('editor.add_map')</a>

</div>

<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyA1E7snYF4pXFFqU3sRYQUE3i8TDciv0YI&libraries=places&callback=initAutocomplete"
     async defer></script>
     
<script type="text/javascript">
    var map = L.map('mapid').setView([51.505, -0.09], 13);

    map.zoomControl.setPosition('topright');
    map.setView([51.505, -0.09], 13);
    L.tileLayer('https://api.mapbox.com/styles/v1/mapbox/streets-v10/tiles/256/{z}/{x}/{y}?access_token=pk.eyJ1IjoibWFwczRwcmludCIsImEiOiJjaXducWZ3eXAwMDFiMnlueWZqMmFxNmlxIn0.tmenyXW08CjqjupZ_vNOpQ', {
        attribution: '&copy; <a href="http://osm.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);
</script>