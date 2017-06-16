/* -------------------------------- SEARCH BOX ----------------------------------*/

"use strict";

    // Page setup
    var autocomplete_results = {};
    var quick_search = new google.maps.places.AutocompleteService();
    var geocoder = new google.maps.Geocoder;
    var search_typing_timeout = null;
    var page_language = document.documentElement.lang;

    var search_results_id = "m4p-search-results";
    var search_result_class = "m4p-search-result";
    var map_div = document.getElementById("mapid");
    var search_form_wrapper = document.getElementById("m4p-search");
    var search_form = document.getElementById("m4p-search-box-form");
    var search_box_div = document.getElementById("m4p-search-text");
    var search_results_div = document.getElementById("m4p-search-results");

    var mouse_is_over_search_results = false;

    // listen for search box input
    search_box_div.addEventListener('keyup', function (e) {
        e.preventDefault();
        clearTimeout(search_typing_timeout);
        search_typing_timeout = setTimeout(google_maps_autocomplete_search, 750);
    });

    // listen for search button click
    search_form.addEventListener('submit', function (e) {
        e.preventDefault();
        google_maps_autocomplete_search();
    });

    search_form_wrapper.onmouseover = function () {
        mouse_is_over_search_results = true;
    }

    search_form_wrapper.onmouseout = function () {
        mouse_is_over_search_results = false;
    }

    // listen for clicks on the map, close the search box
    search_box_div.addEventListener('focusout', function (e) {
        e.preventDefault();
        if (!mouse_is_over_search_results) {
            clear_search_results();
        }
    });

    map_div.addEventListener('click', function (e) {
        e.preventDefault();
        if (!mouse_is_over_search_results) {
            clear_search_results();
        }
    });

    search_box_div.addEventListener('focusin', function (e) {
        e.preventDefault();
        show_search_results();
    });

    /// Initial call for autocomplete search
    function google_maps_autocomplete_search() {
        var search_str = search_box_div.value;
        if (search_str.length > 0) {
            var autocomplete_request = { input: search_str,  types: ['geocode'] };
            quick_search.getPlacePredictions(autocomplete_request, google_autocomplete_search_callback);
        } else {
            clear_search_results();
        }
    }

    // Callback for autocomplete search
    function google_autocomplete_search_callback(results, status) {
        if (status == google.maps.places.PlacesServiceStatus.OK) {
            autocomplete_results = results;
            update_autocomplete_search_results();
        } else {
            var error_string = "<li>";

            if (page_language == 'de') {
                error_string += "Keine Ergebnisse";
            } else {
                error_string += "No results";
            }
            error_string += "</li>";

            search_results_div.innerHTML = error_string;
        }
    }

    // Displays the autocomplete results to the user
    function update_autocomplete_search_results() {
        if (autocomplete_results !== undefined && !is_object_empty(autocomplete_results)) {
            show_search_results();
        }
    }

    // shows the search results
    function show_search_results() {
        var inner_string = "";

        for (var j = 0; j < autocomplete_results.length; j++){
            let res = autocomplete_results[j];
            inner_string += "<li onclick='search_event_clicked(\"" + res.place_id + "\")'" + ">";
            inner_string += "<p class='main_text'>" + 
                                res.structured_formatting.main_text 
                         + "</p>";
            inner_string += "<p class='secondary_text'>";
                var secondary_text = res.structured_formatting.secondary_text;
                if (secondary_text !== undefined) { inner_string += secondary_text; }
            inner_string += "</p>";
            inner_string += "</li>";
        }

        search_results_div.innerHTML = inner_string;
    }

    // Called if a search event is clicked.
    // Looks up the position, zooms the map to the point
    function search_event_clicked(place_id) {
        geocoder.geocode({'placeId': place_id}, function(results, status) {
            var place_details = null;
            if (status === 'OK') {
                if (results[0] !== undefined) {
                    place_details = results[0];
                } else {
                    console.log('invalid place id');
                }
            } else {
                console.log("Geocode failed with status "+ status);
            }

            if (place_details !== null && place_details !== undefined) {
                // js does not define the object until we do this
                var cur_str = JSON.stringify(place_details.geometry.viewport); 
                var cur_obj = JSON.parse(cur_str); 
                map.fitBounds([
                    [cur_obj.south, cur_obj.east],
                    [cur_obj.north, cur_obj.west]
                ]);
                clear_search_results();
            } else {
                console.log("error: null place_ids");
            }
        });
    }

    // Clears the search results div
    function clear_search_results() {
        search_results_div.innerHTML = "";
    }

    // Check if object is empty
    function is_object_empty(obj) {
         for(var prop in obj) {
             if(obj.hasOwnProperty(prop))
                 return false;
         }

         return JSON.stringify(obj) === JSON.stringify({});
    }

    /* -------------------------- SET AND REMOVE MARKER ---------------------------*/

    var order_process_markers = [];

    function add_marker() {
        var marker = new L.marker(map.getCenter()).addTo(map);
        order_process_markers.push(marker);
    }

    // there is currently no way to set the ID of a marker

/* ------------------------------ MAP HANDLING -------------------------------*/

// div to hold maps
var map_list_div = document.getElementById("m4p-map-list");
var next_step_button = document.getElementById("m4p-order-next-step");
var error_div = document.getElementById("m4p-checkout-errors");

/// Container to hold all maps
var last_map_id = 0;

/// Constants for scale calculation, units in meter
var UTM_SCALE_FACTOR = 0.9996;
var FALSE_EASTING = 500000.0;
var WGS_ELLIPSOID = { a: 6378137.0, b: 6356752.314 };

/// Constructor to create a new map
var Map = function(name, width_mm, height_mm, lat, lon, scale) {
    this.name =  name;
    this.width_mm = width_mm;
    this.height_mm = height_mm;
    this.scale = scale;
    this.lat = lat;
    this.lon = lon;
    this.is_locked = false;
}

/// Initializes the maps on document load (there may be maps to 
/// instantiate maps from a cookie / session)
function initialize_maps() {
    for (var i = init_maps.length - 1; i >= 0; i--) {
        var cur_map = init_maps[i];
        var map_construct = new Map(cur_map.name, cur_map.width_mm, cur_map.height_mm,
                                    cur_map.lat, cur_map.lon, cur_map.scale);
        var map_id = last_map_id;
        last_map_id += 1;
        add_map(map_construct, map_id);
    }
}

// initialize the map list on document load
document.onreadystatechange = function () {
  if (document.readyState == "complete") {
    initialize_maps();
  }
}

/// Function called when the button "Add map" is clicked
/// Adds a new, empty map to the maplist and the map itself
function add_new_empty_map() {
    var map_id = last_map_id;
    last_map_id += 1;
    var cur_map = new Map("", 297, 210, map.getCenter().lat, map.getCenter().lng, get_scale_for_zoomlevel(map.getZoom()));
    add_map(cur_map, map_id);
}

/// Adds a map to the map list as well as the map
/// Input: The map to add + the ID this map will have (for adressing the various HTML elements)
function add_map(ordered_map, map_id) {

    var coords_init = ordered_map.get_coordinates();
    var map_rect = L.rectangle(coords_init, {color: "#999999", weight: 2}).addTo(map);
    map_rect.on('click', function(){ activate_map(map_id); });
    map_rect.on('mouseover', function(){ activate_map(map_id) });

    // add drag markers, register event handlers
    var map_center = [((coords_init[0][0] + coords_init[1][0]) / 2),
                      ((coords_init[0][1] + coords_init[1][1]) / 2)];
    var marker_mm = L.marker(map_rect.getCenter(), { draggable: true, icon: drag_icon_middle });
    var marker_tl = L.marker([coords_init[0][0], coords_init[1][1]], { draggable: true, icon: drag_icon_normal });
    var marker_tr = L.marker([coords_init[0][0], coords_init[0][1]], { draggable: true, icon: drag_icon_normal });
    var marker_bl = L.marker([coords_init[1][0], coords_init[0][1]], { draggable: true, icon: drag_icon_normal });
    var marker_br = L.marker([coords_init[1][0], coords_init[1][1]], { draggable: true, icon: drag_icon_normal });
    marker_mm._myId = ("middle_middle_" + map_id); /* later on split by '_' to get the positions*/
    marker_tl._myId = ("top_left_" + map_id);
    marker_tr._myId = ("top_right_" + map_id);
    marker_bl._myId = ("bottom_left_" + map_id);
    marker_br._myId = ("bottom_right_" + map_id);
    marker_mm.on('drag', marker_drag_callback);
    marker_tl.on('drag', marker_drag_callback);
    marker_tr.on('drag', marker_drag_callback);
    marker_bl.on('drag', marker_drag_callback);
    marker_br.on('drag', marker_drag_callback);
    marker_mm.on('mouseover', function(){ activate_map(map_id) });
    marker_tl.on('mouseover', function(){ activate_map(map_id) });
    marker_tr.on('mouseover', function(){ activate_map(map_id) });
    marker_bl.on('mouseover', function(){ activate_map(map_id) });
    marker_br.on('mouseover', function(){ activate_map(map_id) });
    marker_mm.addTo(map);
    marker_tl.addTo(map);
    marker_tr.addTo(map);
    marker_bl.addTo(map);
    marker_br.addTo(map);

    // create editable div entry in element in map list
    var li = document.createElement("li");
        li.setAttribute("id", map_id);
        li.setAttribute("onclick", "activate_map( " + map_id + ")");
        li.setAttribute("onmouseover", "activate_map( " + map_id + ")");

        // map name row
        var map_name_div = document.createElement("div");
            map_name_div.innerHTML += "<input type='text' required='' id='name_" + map_id + "' \
                                        placeholder='" + lang_enter_map_name + "' \
                                        onkeyup='map_edit_name(event, "+ map_id +")' \
                                        maxlength='50' value='" + ordered_map.name + "' />";
            map_name_div.innerHTML += "<i class=\"m4p-map-remove-map noselect\" \
                                       onclick='remove_map("+ map_id +")'>clear</i>";

        li.appendChild(map_name_div)
          .setAttribute("class", "m4p-map-name");

        // map dimension (width, height) row
        var map_name_dimension = document.createElement("div");
            map_name_dimension.innerHTML += "<input type='tel' required='' id='width_" + 
                                             map_id + "' maxlength='4' placeholder='" + 
                                             lang_width + "' value='" + 
                                             Math.round(ordered_map.width_mm) +"' onkeydown='prevent_number_input(event)' \
                                             onkeyup='map_edit_width(event, " + map_id +")' />";
            map_name_dimension.innerHTML += "<p>mm&nbsp;x&nbsp;</p>";
            map_name_dimension.innerHTML += "<input type='tel' required='' id='height_" + 
                                             map_id + "' maxlength='4' placeholder='" + 
                                             lang_height + "' value='" + 
                                             Math.round(ordered_map.height_mm) +"' onkeydown='prevent_number_input(event)' \
                                             onkeyup='map_edit_height(event, " + map_id +")' />";
            map_name_dimension.innerHTML += "<p>mm</p>";

        li.appendChild(map_name_dimension)
          .setAttribute("class", "m4p-map-dimension");

        // map scale row
        var map_scale_div = document.createElement("div");
            map_scale_div.innerHTML += "<p>" + lang_scale + ": 1:</p>";
            map_scale_div.innerHTML += "<input type='tel' required='' id='scale_" + map_id + "' placeholder='" + lang_scale + "' value='"+ 
                                        Math.round(ordered_map.scale) +"' onkeydown='prevent_number_input(event)' \
                                        onkeyup='map_edit_scale(event, "+ map_id +")' />";
            map_scale_div.innerHTML += "<i id='lock_" + map_id +"'class='noselect' \
                                        onclick='lock_map("+ map_id +")' >lock_open</i>";

        li.appendChild(map_scale_div)
          .setAttribute("class", "m4p-map-scale");

    map_list_div.appendChild(li);

    // store visual representation reference + order details in the map list
    order_process_maps[map_id] = { data: ordered_map, 
                                   leaflet: map_rect,
                                   markers: {
                                        mm: marker_mm,
                                        tl: marker_tl,
                                        tr: marker_tr,
                                        br: marker_br,
                                        bl: marker_bl,
                                   } 
                                 };
    check_more_than_one_map();
}

/// Removes a map from the maplist and the map
function remove_map(map_id) {

    if (map_id < 0) { return; }

    map.removeLayer(order_process_maps[map_id].leaflet);
    map.removeLayer(order_process_maps[map_id].markers.mm);
    map.removeLayer(order_process_maps[map_id].markers.tl);
    map.removeLayer(order_process_maps[map_id].markers.tr);
    map.removeLayer(order_process_maps[map_id].markers.br);
    map.removeLayer(order_process_maps[map_id].markers.bl);
    map_list_div.removeChild(document.getElementById(map_id));
    order_process_maps[map_id].data = null;
    
    check_more_than_one_map();
}

/// Locks the map scale. This does not lock the actual rectangle, just the scale
function lock_map(map_id) {
    order_process_maps[map_id].data.is_locked = true;
    var lock = document.getElementById(("lock_" + map_id));
    lock.innerHTML = "lock";
    lock.style.color = "#1549c0";
    lock.onclick = function(){ unlock_map(map_id); };
}

/// Unlocks the map scale
function unlock_map(map_id) {
    order_process_maps[map_id].data.is_locked = false;
    var lock = document.getElementById(("lock_" + map_id));
    lock.innerHTML = "lock_open";
    lock.style.color = "#333";
    lock.onclick = function(){ lock_map(map_id); };
}

/// Returns an approximate scale for this zoomlevel
function get_scale_for_zoomlevel(level) {

    // we need to determine the size at zoom level 2 at the maximum scale
    // and then just divide every sub-zoomlevel by 2 to get the scale
    // when the user changes the scale manually, this is overridden
    // and the lock flag will go up.

    var base_scale = 100000000; // scale at zoomlevel 2, 100 million
    var rec_zoom = level - 1;
    var rect_scale = base_scale / Math.pow(2, rec_zoom);
    return rect_scale;
}

const BREAKING_POINT_METER = 150000;

/// Returns the initial coordinates for drawing the map
/// 
/// NOTE: the projection is switched from UTM (for smaller scales)
/// to an accurate mercator projection (for bigger scales)
/// The breaking point is 600 km (which is enough to fit in one UTM zone) 
Map.prototype.get_coordinates = function() {

    var total_map_meter_vert = (this.height_mm / 1000) * this.scale;
    var total_map_meter_horz = (this.width_mm / 1000) * this.scale;

    if (total_map_meter_horz > BREAKING_POINT_METER) {
        // use regular mercator projection (not web mercator!) for bigger scales
        var mercator_result = LatLonToMercatorXY(this.lat, this.lon);

        var north_utm = mercator_result[1] + (total_map_meter_vert / 2);
        var south_utm = mercator_result[1] - (total_map_meter_vert / 2);
        var east_utm = mercator_result[0] + (total_map_meter_horz / 2);
        var west_utm = mercator_result[0] - (total_map_meter_horz / 2);

        var north_east_deg = MercatorXYToLatLon(east_utm, north_utm);
        var south_west_deg = MercatorXYToLatLon(west_utm, south_utm);

        return [[north_east_deg[1], north_east_deg[0]], 
                [south_west_deg[1], south_west_deg[0]]];
    } else {

        // use UTM projection for smaller scales
        var utm_result = LatLonToUTMXY(this.lat, this.lon);

        var north_utm = utm_result.y + (total_map_meter_vert / 2);
        var south_utm = utm_result.y - (total_map_meter_vert / 2);
        var east_utm = utm_result.x + (total_map_meter_horz / 2);
        var west_utm = utm_result.x - (total_map_meter_horz / 2);

        var north_east_deg = UTMXYToLatLon(east_utm, north_utm, utm_result.zone);
        var south_west_deg = UTMXYToLatLon(west_utm, south_utm, utm_result.zone);
        
        return [[north_east_deg.lat, north_east_deg.lon], 
                [south_west_deg.lat, south_west_deg.lon]];
    }
}

/// Should be called on key down so that the event is cancelable
function prevent_number_input(event) {
    if (!is_a_number(event)) {
        event.preventDefault();
        return false;
    } 
}

/// Called when the name of a map is edited
function map_edit_name(event, map_id) {
    order_process_maps[map_id].data.name = event.srcElement.value;
}

/// Called when map height is edited. Should be called onkeyup
function map_edit_height(event, map_id) {
    var cur_height = parseInt(document.getElementById("height_" + map_id).value);
    if (!isNaN(cur_height)) {
        order_process_maps[map_id].data.height_mm = cur_height;
        update_map_leaflet(map_id);
        update_map_sidebar(map_id);
    }
}

/// Called when the name of a map is edited
function map_edit_width(event, map_id) {
    var cur_width = parseInt(document.getElementById("width_" + map_id).value);
    if (!isNaN(cur_width)) {
        order_process_maps[map_id].data.width_mm = cur_width;
        update_map_leaflet(map_id);
        update_map_sidebar(map_id);
    }
}

    /// Called when the scale of a map is edited
function map_edit_scale(event, map_id) {
    var cur_scale = parseInt(document.getElementById("scale_" + map_id).value);
    if (!isNaN(cur_scale)) {
        order_process_maps[map_id].data.scale = cur_scale;
        update_map_leaflet(map_id);
        update_map_sidebar(map_id);
    }
}

/// Callback function for markers
function marker_drag_callback(e) {


    // get what and how the marker was dragged
    var marker_id = e.target._myId.split("_");
    activate_map(marker_id[2]);

    // new coordinates the marker was dragged to
    var next_lat = e.target.getLatLng().lat;
    var next_lon = e.target.getLatLng().lng;

    // we need to get the previous marker position, so we need to call get_coordinates before we update any data
    var map_data = order_process_maps[marker_id[2]];
    var prev_data = map_data.data.get_coordinates();

    // should the reprojection use utm?
    var use_utm = ((map_data.data.width_mm / 1000) * map_data.data.scale) < BREAKING_POINT_METER;
    
    // var map_center = {lat: (prev_data[0][0] + prev_data[1][0]) / 2, lng: (prev_data[0][1] + prev_data[1][1]) / 2 };
    var map_center = map_data.leaflet.getCenter();

    /// change the leaflet data
    if (marker_id[0] == 'middle' && marker_id[1] == 'middle') {
        map_data.data.lat = next_lat;
        map_data.data.lon = next_lon;
    } else {

        if (marker_id[0] == 'top') {

            // where the previous center latitude was, in meter
            var center_prev = (use_utm ? LatLonToUTMXY(map_center.lat, map_center.lng) : LatLonToMercatorXY(map_center.lat, map_center.lng));
            
            var prev_lat = prev_data[0][0];
            var prev_lon = (marker_id[1] == 'left' ? prev_data[0][1] : prev_data[1][1]);
            var top_prev = (use_utm ? LatLonToUTMXY(prev_lat, prev_lon) : LatLonToMercatorXY(prev_lat, prev_lon)); 
            
            // where the top of the map will be in the next frame (technically wrong to use map_center for this, 
            // but we only care about the difference in latitude in meters)
            var top_next = (use_utm ? LatLonToUTMXY(next_lat, next_lon) : LatLonToMercatorXY(next_lat, next_lon));

            // difference in meter that the map has changed (in vertical direction)
            var top_diff = (use_utm ? (top_next.y - top_prev.y) : (top_next[1] - top_prev[1]));

            // add half of the difference to the center 
            use_utm ? center_prev.y += (top_diff / 4) : center_prev[1] += ( top_diff / 4);
            var center_next = (use_utm ? UTMXYToLatLon(center_prev.x, center_prev.y, top_next.zone) : MercatorXYToLatLon(center_prev[0], center_prev[1]));
            map_data.data.lat = (use_utm ? center_next.lat : center_next[1]);

            // the other half to the marker (add it to the height of the map)
            var height_change_mm = (top_diff * 1000) / map_data.data.scale;
            map_data.data.height_mm += (height_change_mm / 2);

        } else if (marker_id[0] == 'bottom') {
            var delta_lat = map_center.lat - next_lat;
        }

        if (marker_id[1] == 'left') {
            var delta_lon = map_center.lng - next_lon;

        } else if (marker_id[1] == 'right') {
            var delta_lon = next_lon - map_center.lng;
        }
    }


    update_map_sidebar(marker_id[2]);
    update_map_leaflet(marker_id[2]);
}

/// Updates the map sidebar (scale, width, height), handles HTML updating (todo)
function update_map_sidebar(map_id) {
    var cur_map_to_change = order_process_maps[map_id];
    document.getElementById("width_" + map_id).value = Math.round(cur_map_to_change.data.width_mm);
    document.getElementById("height_" + map_id).value = Math.round(cur_map_to_change.data.height_mm);
    document.getElementById("scale_" + map_id).value = Math.round(cur_map_to_change.data.scale);
}

/// Updates the map in the view as well as markers
function update_map_leaflet(map_id) {

    var map_to_change = order_process_maps[map_id];
    var new_bounds = map_to_change.data.get_coordinates();
    map_to_change.leaflet.setBounds(new_bounds);

/*
    var map_center = [((new_bounds[0][0] + new_bounds[1][0]) / 2),
                      ((new_bounds[0][1] + new_bounds[1][1]) / 2)];
*/
    // prevent middle marker to displace from the middle
    map_to_change.markers.mm.setLatLng(map_to_change.leaflet.getCenter());

    map_to_change.markers.tl.setLatLng([new_bounds[0][0], new_bounds[1][1]]);
    map_to_change.markers.tr.setLatLng([new_bounds[0][0], new_bounds[0][1]]);
    map_to_change.markers.bl.setLatLng([new_bounds[1][0], new_bounds[0][1]]);
    map_to_change.markers.br.setLatLng([new_bounds[1][0], new_bounds[1][1]]);
}

/// Activates (draws a blue border) around the active map
function activate_map(map_id) {

    // disable all active maps
    var children = map_list_div.children;

    for (var i = 0; i < children.length; i++) {
        var map_item = children[i];
        map_item.className = map_item.className.replace(new RegExp('(?:^|\\s)'+ 'active' + '(?:\\s|$)'), ' ');
    }

    for (var i = 0; i < order_process_maps.length; i++) {
        var map_item = order_process_maps[i];
        map_item.leaflet.setStyle({ color: "#999999"});
    }

    // activate the map with the map id
    var current_active_map = document.getElementById(map_id);
    if (current_active_map !== null && current_active_map !== undefined) {
        current_active_map.className += ' active';
    }

    var map_to_change = order_process_maps[map_id].leaflet.setStyle({ color: "#1549c0"});
}

/// Checks if more than one map is present and if yes, unlocks the "proceed" button
function check_more_than_one_map() {

    var actual_map_count = 0;
    for (var i = 0; i < order_process_maps.length; i++) { 
        if (order_process_maps[i].data !== null) {
            actual_map_count += 1;
        }
    }
    
    if (actual_map_count > 0) {
        next_step_button.className = next_step_button.className
                                     .replace(new RegExp('(?:^|\\s)'+ 'disabled' + '(?:\\s|$)'), ' ');
    } else {
        next_step_button.className += ' disabled';
    }
}

/*------------------------------- FORM SUBMISSION // POST -------------------------------- */

    /// Serializes the chosen maps and markers, passing them on via POST to the next page
    function proceed_checkout(event) {

        event.preventDefault();
        var submit_form = document.getElementById("submit-form-maps");

        if (submit_form.checkValidity()) {
            if (order_process_maps.length > 0) {
                var checkout_maps = [];

                for (var i = 0; i < order_process_maps.length; i++) { 
                    var cur_data = order_process_maps[i].data;
                    if (cur_data === null) { continue; }
                    // check for errors on backend sie
                    checkout_maps.push(cur_data);
                }
            
                // todo: real URL construction
                post_json('http://laravel.dev/editor/select-map', JSON.stringify(checkout_maps), 'maps');

            } else {
                error_div.innerHTML = ("<p>" + lang_select_one_map_error + "</p>");
            }
        }
    } 

    /// Helper method to submit invisible form
    /// Requires an 'csrf-token' meta element on the website
    function post_json(path, json, json_key) {
        
        var form = document.createElement("form");
        form.setAttribute("method", "post");
        form.setAttribute("action", path);

        var hiddenField = document.createElement("input");
        hiddenField.setAttribute("type", "hidden");
        hiddenField.setAttribute("name", json_key);
        hiddenField.setAttribute("value", json);

        var csrf_token = document.querySelector("meta[name='csrf-token']").content;
        var csrfField = document.createElement("input");
        csrfField.setAttribute("type", "hidden");
        csrfField.setAttribute("name", "_token");
        csrfField.setAttribute("value", csrf_token);

        form.appendChild(hiddenField);
        form.appendChild(csrfField);

        document.body.appendChild(form);
        form.submit();
    }

/* ------------------------------ JS HELPERS ----------------------------- */

    /// Look if array contains a value
    function array_contains(haystack, needle) {

        var index = -1;

        for(var i = -1; i < haystack.length; i++) {
            var item = haystack[i];

            if(item === needle) {
                index = i;
                break;
            }
        }

        return (index > -1);
    };

    ///  helper function to only allow numbers, returns a boolean to see if 
    /// the input is allowed in a number field
    function is_a_number(e) {

        var allowed_keys = [46, 8, 9, 27, 13, 110];
        if (array_contains(allowed_keys, e.keyCode) ||
            // Allow: Ctrl+A
            (e.keyCode == 65 && (e.ctrlKey === true || e.metaKey === true)) ||
            // Allow: Ctrl+C
            (e.keyCode == 67 && (e.ctrlKey === true || e.metaKey === true)) ||
            (e.keyCode == 17 && (e.ctrlKey === true || e.metaKey === true)) ||
            // Allow: Ctrl+V
            (e.keyCode == 86 && (e.ctrlKey === true || e.metaKey === true)) ||
            // Allow: Ctrl+X
            (e.keyCode == 88 && (e.ctrlKey === true || e.metaKey === true)) ||
            // Allow: home, end, left, right
            (e.keyCode >= 35 && e.keyCode <= 39) ||
            //Allow numbers and numbers + shift key
            ((!e.shiftKey && (e.keyCode >= 48 && e.keyCode <= 57)) || (e.keyCode >= 96 && e.keyCode <= 105))) {
            return true;
        } else {
            console.log(e.keyCode);
            return false;
        }
    }