/* -------------------------------- SEACH BOX ----------------------------------*/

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

/// Container to hold all maps
var order_process_maps = [];

/// Constants for scale calculation, units in meter
var UTM_SCALE_FACTOR = 0.9996;
var FALSE_EASTING = 500000.0;
var FALSE_NORTHING = 10000000.0;
var WGS_ELLIPSOID = { a: 6378137.0, b: 6356752.314 };

/// Constructor to create a new map
function Map(name, width_mm, height_mm, center_y, center_x, scale) {
    var current_zoom_lv = map.getZoom();
    var earth_circumference = get_circumference_at_lat(center_y);

    var zoom_lv_px_target = current_zoom_lv + 1;
    var one_meter_in_pixel = earth_circumference / Math.pow(2, (current_zoom_lv + 8));

    var current_map_bounds = map.getBounds();
    var current_pixel_bounds = map.getPixelBounds();

    console.log(current_map_bounds);
    console.log(current_pixel_bounds);

    return { 
      name: name,
      width_mm: width_mm,
      height_mm: height_mm,
      scale: scale,
      center_x: center_x,
      center_y: center_y,
    };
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

    console.log("lat to pole: " + lat_to_pole);
    lat = deg_to_rad(lat);
    
    var f1 = Math.pow((Math.pow(WGS_ELLIPSOID.a, 2) * Math.cos(lat)), 2);
    var f2 = Math.pow((Math.pow(WGS_ELLIPSOID.b, 2) * Math.sin(lat)), 2);
    var f3 = Math.pow((WGS_ELLIPSOID.a * Math.cos(lat)), 2);
    var f4 = Math.pow((WGS_ELLIPSOID.b * Math.sin(lat)), 2);

    // radius of center of earth to surface, on ellipsoid
    var radius_earth_center =  Math.sqrt((f1 + f2) / (f3 + f4));

    console.log("radius earth center: " + radius_earth_center);

    var radius_lat_horizontal = Math.sin(deg_to_rad(lat_to_pole)) * radius_earth_center;

    console.log("radius earth horizontal: " + radius_lat_horizontal);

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

/// Adds a map to the map list as well as the map
function add_map() {
    var map_1_ordered = Map("", 210, 297, /*lat, y*/ map.getCenter().lat,  /*lng*/ map.getCenter().lng, 20000);
    console.log(map_1_ordered);
}

