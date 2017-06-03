/* -------------------------------- SEARCH BOX ----------------------------------*/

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

// helper function to only allow numbers
function only_accept_number(e) {
    return ((e.charCode >= 48 && e.charCode <= 57) || e.charCode == 0);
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
var order_process_maps = [];
var last_map_id = 0;

/// Constants for scale calculation, units in meter
var UTM_SCALE_FACTOR = 0.9996;
var FALSE_EASTING = 500000.0;
var FALSE_NORTHING = 10000000.0;
var WGS_ELLIPSOID = { a: 6378137.0, b: 6356752.314 };

/// Constructor to create a new map
var Map = function(name, width_mm, height_mm, center_y, center_x, scale) {
    this.name =  name;
    this.width_mm = width_mm;
    this.height_mm = height_mm;
    this.scale = get_scale_for_zoomlevel(map.getZoom());
    this.center_x = center_x;
    this.center_y = center_y;
    this.is_locked = false;
}

/// Returns an approximate scale for this zoomlevel
function get_scale_for_zoomlevel(level) {

    // this should be replaced by a function.
    // we need to determine the size at zoom level 2 at the maximum scale
    // and then just divide every sub-zoomlevel by 2 to get the scale
    // when the user changes the scale manually, this is overridden
    // and the lock flag will go up.

    var rec_zoom = 150000000;
    if (level > 16) {
        rec_zoom = 8000 ;
    }

    switch(level) {
        case 2:  rec_zoom = 120000000; break;
        case 3:  rec_zoom = 60000000; break;
        case 4:  rec_zoom = 30000000; break;
        case 5:  rec_zoom = 14000000; break;
        case 6:  rec_zoom = 7000000; break;
        case 7:  rec_zoom = 3000000; break;
        case 8:  rec_zoom = 1000000; break;
        case 9:  rec_zoom = 500000; break;
        case 10: rec_zoom = 250000; break;
        case 11: rec_zoom = 250000; break;
        case 12: rec_zoom = 150000; break;
        case 13: rec_zoom = 70000; break;
        case 14: rec_zoom = 35000; break;
        case 15: rec_zoom = 15000; break;
        case 16: rec_zoom = 8000; break;
    }

    return rec_zoom;
}

Map.prototype.get_initial_coordinates = function() {

/*
    var current_zoom_lv = map.getZoom();
    var earth_circumference = get_circumference_at_lat(this.center_y);
    var zoom_lv_px_target = current_zoom_lv + 1;
    var one_meter_in_pixel_horz = earth_circumference / Math.pow(2, (current_zoom_lv + 8));
    var one_meter_in_pixel_vert = 6356800.0 / Math.pow(2, (current_zoom_lv + 8));

    var current_map_bounds = map.getBounds();
    var current_pixel_bounds = map.getPixelBounds();

    var total_map_meter_vert = this.height_mm * this.scale / 1000;
    var total_map_meter_horz = this.width_mm * this.scale / 1000;

    console.log(total_map_meter_vert);
    console.log(total_map_meter_horz);

    var total_map_px_vert = total_map_meter_vert / one_meter_in_pixel_vert;
    var total_map_px_horz = total_map_meter_horz / one_meter_in_pixel_horz;

    var current_delta_ew_deg = current_map_bounds._northEast.lng - current_map_bounds._southWest.lng;
    var current_delta_ns_deg = current_map_bounds._northEast.lat - current_map_bounds._southWest.lat;
    
    var map_max_width = (current_pixel_bounds.max.x - current_pixel_bounds.min.x) * 90.0 / 100;
    var map_max_height = (current_pixel_bounds.max.y - current_pixel_bounds.min.y) * 90.0 / 100;
    if (window.innerWidth <= 837) {
        // account for search bar
        map_max_height -= 64;
    }

    var map_ratio_h_to_w = this.height_mm / this.width_mm; // should be something like 1.2

    if (current_delta_ew_deg > current_delta_ns_deg) {
        // map is in landscape mode, fit height first and then calc width
        var map_north = this.center_y + (() / 2);
        var map_south = this.center_y - (() / 2);
    } else {
        // map is in portrait mode, fit width first and then calc height
    }
*/
    var total_map_meter_vert = this.height_mm * this.scale / 1000;
    var total_map_meter_horz = this.width_mm * this.scale / 1000;

    var converter = new UtmConverter();
    var wgs_coord = [this.center_x, this.center_y];
    var utm_result = converter.toUtm({coord: wgs_coord});

    var north_utm = utm_result.coord.x + (total_map_meter_vert / 2);
    var south_utm = utm_result.coord.x - (total_map_meter_vert / 2);
    var east_utm = utm_result.coord.y + (total_map_meter_horz / 2);
    var west_utm = utm_result.coord.y - (total_map_meter_horz / 2);


    var north_east_deg = converter.toWgs({ coord: {x: north_utm, y: east_utm}, zone: utm_result.zone, isSouthern: utm_result.isSouthern });
    var south_west_deg = converter.toWgs({ coord: {x: south_utm, y: west_utm}, zone: utm_result.zone, isSouthern: utm_result.isSouthern });
    
    // {"coord":{"x":345196.1971905405,"y":5811540.431764047},"zone":55,"isSouthern":true}
    // {"coord":{"longitude":145.24091699999727,"latitude":-37.83043599999867}}

    return [[north_east_deg.coord.latitude, north_east_deg.coord.longitude], [south_west_deg.coord.latitude, south_west_deg.coord.longitude]];
}

/// Get the horizontal circumference of the earth at a specifi latitude
/// lat in degrees
function get_circumference_at_lat(lat) {

    // missing distance of the latitude to the nearest pole, in degrees
    var lat_to_pole = null;

    if (lat < 0.0) {
        lat_to_pole = -90.0 - lat;
    } else {
        lat_to_pole = 90.0 - lat;
    }

    lat = deg_to_rad(lat);
    
    var f1 = Math.pow((Math.pow(WGS_ELLIPSOID.a, 2) * Math.cos(lat)), 2);
    var f2 = Math.pow((Math.pow(WGS_ELLIPSOID.b, 2) * Math.sin(lat)), 2);
    var f3 = Math.pow((WGS_ELLIPSOID.a * Math.cos(lat)), 2);
    var f4 = Math.pow((WGS_ELLIPSOID.b * Math.sin(lat)), 2);

    // radius of center of earth to surface, on ellipsoid
    var radius_earth_center =  Math.sqrt((f1 + f2) / (f3 + f4));
    var radius_lat_horizontal = Math.sin(deg_to_rad(lat_to_pole)) * radius_earth_center;
    var circumference_horizontal = 2.0 * Math.PI * radius_lat_horizontal;

    return circumference_horizontal;
}

/// Converts degrees to radians
function deg_to_rad(deg)
{
    return (deg * Math.PI  / 180.0);
}


/// Converts radians to degrees
function rad_to_deg(rad)
{
  return (rad * 180.0 / Math.PI);
}

// alert id
function marker_drag_middle_callback(e) {
    var marker_id = e.target._myId;
    // var latlon = e.target;
    // update map data
    // get coordinates
    // rect.setBounds(<LatLngBounds> latLngBounds) - updates screen
    console.log(marker_id);
}

/// Adds a map to the map list as well as the map
function add_map() {

    var map_id = last_map_id;
    last_map_id += 1;

    var map_ordered = new Map("", 210, 297, map.getCenter().lat, map.getCenter().lng, 2000000);
    var coords_init = map_ordered.get_initial_coordinates();
    var map_rect = L.rectangle(coords_init, {color: "#1c92f2", weight: 2}).addTo(map);

    console.log(coords_init);

    // add drag markers
    var marker_mm = L.marker(map.getCenter(), { draggable: true, icon: drag_icon_middle });
    var marker_tl = L.marker([coords_init[0][0], coords_init[1][1]], { draggable: true, icon: drag_icon_normal });
    var marker_tr = L.marker([coords_init[0][0], coords_init[0][1]], { draggable: true, icon: drag_icon_normal });
    var marker_bl = L.marker([coords_init[1][0], coords_init[0][1]], { draggable: true, icon: drag_icon_normal });
    var marker_br = L.marker([coords_init[1][0], coords_init[1][1]], { draggable: true, icon: drag_icon_normal });
    marker_mm._myId = ("middle_middle_" + map_id); /* later on split by '_' to get the positions*/
    marker_tl._myId = ("top_left_" + map_id);
    marker_tr._myId = ("top_right_" + map_id);
    marker_bl._myId = ("bottom_left_" + map_id);
    marker_br._myId = ("bottom_right_" + map_id);
    marker_mm.on('drag', marker_drag_middle_callback);
    marker_tl.on('drag', marker_drag_middle_callback);
    marker_tr.on('drag', marker_drag_middle_callback);
    marker_bl.on('drag', marker_drag_middle_callback);
    marker_br.on('drag', marker_drag_middle_callback);
    marker_mm.addTo(map);
    marker_tl.addTo(map);
    marker_tr.addTo(map);
    marker_bl.addTo(map);
    marker_br.addTo(map);

    marker_tl._myId = ("top_left_" + map_id);
    marker_tl.on('drag', marker_drag_middle_callback);
    marker_tl.addTo(map);

    // end creating markers

    // create actual div element in map list
    var li = document.createElement("li");
        li.setAttribute("id", map_id);
        li.setAttribute("onclick", "activate_map( " + map_id + ")");

        // map name row
        var map_name_div = document.createElement("div");
            map_name_div.innerHTML += "<input type='text' placeholder='Kartenname eingeben' \
                                        onkeyup='map_edit_name(event, "+ map_id +")' \
                                        maxlength='50' />";
            map_name_div.innerHTML += "<i class=\"m4p-map-remove-map noselect\" \
                                       onclick='remove_map("+ map_id +")'>clear</i>";

        li.appendChild(map_name_div)
          .setAttribute("class", "m4p-map-name");

        // map dimension (width, height) row
        var map_name_dimension = document.createElement("div");
            map_name_dimension.innerHTML += "<input type='tel' maxlenght='4' placeholder='Breite' value='" + 
                                             map_ordered.width_mm +"' onkeyup='map_edit_width(event, " + 
                                             map_id +")' />";
            map_name_dimension.innerHTML += "<p>mm&nbsp;x&nbsp;</p>";
            map_name_dimension.innerHTML += "<input type='tel' maxlenght='4' placeholder='Höhe' value='" + 
                                            map_ordered.height_mm
                                            + "' onkeyup='map_edit_height(event, " + 
                                            map_id +")' />";
            map_name_dimension.innerHTML += "<p>mm</p>";

        li.appendChild(map_name_dimension)
          .setAttribute("class", "m4p-map-dimension");

        // map scale row
        var map_scale_div = document.createElement("div");
            map_scale_div.innerHTML += "<p>Maßstab: 1 :&nbsp;</p>";
            map_scale_div.innerHTML += "<input type='tel' placeholder='Maßstab eingeben' value='"+ 
                                        map_ordered.scale +"' onkeyup='map_edit_scale(event, "+ map_id +")' />";
            map_scale_div.innerHTML += "<i id='lock_" + map_id +"'class='noselect' \
                                        onclick='lock_map("+ map_id +")' >lock_open</i>";
            // map_scale_div.innerHTML += "<i class='m4p-locked noselect'>lock</i>";

        li.appendChild(map_scale_div)
          .setAttribute("class", "m4p-map-scale");

    map_list_div.appendChild(li);

    // store visual representation reference + order details in the map list
    order_process_maps[map_id] = { data: map_ordered, 
                                   leaflet: map_rect, };
    check_more_than_one_map();
}

/// Removes an element from the map
function remove_map(map_id) {

    if (map_id > -1) {
        // todo: remove markers
        map.removeLayer(order_process_maps[map_id].leaflet);
        map_list_div.removeChild(document.getElementById(map_id));
        order_process_maps[map_id].data = null;
    }

    check_more_than_one_map();
}

function lock_map(map_id) {
    // todo: display unlock button
    order_process_maps[map_id].data.is_locked = true;
}

function unlock_map(map_id) {
    // todo: display lock button
    order_process_maps[map_id].data.is_locked = false;
}

function map_edit_height(event, map_id) {
    // todo check input = number
    order_process_maps[map_id].data.height = event.srcElement.value;
}

function map_edit_width(event, map_id) {
    // todo check input = number
    order_process_maps[map_id].data.width = event.srcElement.value;
}

function map_edit_name(event, map_id) {
    order_process_maps[map_id].data.name = event.srcElement.value;
}

/// Called when the scale of a map is edited
function map_edit_scale(event, map_id) {
    order_process_maps[map_id].data.scale = event.srcElement.value;
}

/// Activates (draws a blue border) around the active map
function activate_map(map_id) {

    // disable all active maps
    var children = map_list_div.children;

    for (var i = 0; i < children.length; i++) {
        var map_item = children[i];
        map_item.className = map_item.className.replace(new RegExp('(?:^|\\s)'+ 'active' + '(?:\\s|$)'), ' ');
    }

    var current_active_map = document.getElementById(map_id);
    if (current_active_map !== null && current_active_map !== undefined) {
        current_active_map.className += ' active';
    }

    // todo: do the same thing in the map
}

/// Checks if more than one map is present and if yes, unlocks the "proceed" button
function check_more_than_one_map() {

    var actual_map_count = 0;
    for (i = 0; i < order_process_maps.length; i++) { 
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

/// Serializes the chosen maps and markers, passing them on via GET to the next page
function proceed_checkout() {
    if (order_process_maps.length > 0) {
        var checkout_get_json_string = "";
        var map_array_has_error = false;

        var cur_map_id = 0;
        for (i = 0; i < order_process_maps.length; i++) { 
            var cur_data = order_process_maps[i].data;
            if (cur_data === null) { continue; }
            cur_map_id += 1;

            if (cur_data.name.length <= 0) {
                // no name entered
                error_div.innerHTML = ("<p>No name entered for map " + cur_map_id + 
                                       "! Please enter a valid name for your map.</p>");
                map_array_has_error = true;
            } else {
                checkout_get_json_string += JSON.stringify(cur_data);
            }

            // send via GET and redirect to next page
            if (!map_array_has_error) {
                // todo!!
                console.log("all checks passed, redirecting now, JSON string: " + checkout_get_json_string);
            }
        }
    } else {
        error_div.innerHTML = ("<p>Please add at least one map.</p>"); // todo
    }
}