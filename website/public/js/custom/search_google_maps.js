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

var last_marker = 0;
var markers = [];

function set_marker() {
    let id = last_marker;
    var marker = new L.marker(map.getCenter()).addTo(map);
    markers.push(marker);
}