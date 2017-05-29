// Page setup
var autocomplete_results = {};
var quick_search = new google.maps.places.AutocompleteService();
var geocoder = new google.maps.Geocoder;
var search_typing_timeout = null;
var page_language = document.documentElement.lang;

var search_results_id = "m4p-search-results";
var search_result_class = "m4p-search-result";
var search_form = document.getElementById("m4p-search-box-form");
var search_box_div = document.getElementById("m4p-search-text");
var search_results_div = document.getElementById("m4p-search-results");

// listen for search box input
search_box_div.addEventListener('keyup', function (e) {
    e.preventDefault();
    clearTimeout(search_typing_timeout);
    search_typing_timeout = setTimeout(google_maps_autocomplete_search, 750);
});

// listen for search button click
search_form.addEventListener ('submit', function (e) {
    e.preventDefault();
    google_maps_autocomplete_search();
});

// listen for clicks on the map, close the search box
search_box_div.addEventListener('focusout', function (e) {
    e.preventDefault();
    clear_search_results();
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
    let position = geocode_place_id(place_id);
    console.log(position);
}

// Converts a place id into a [lat, lon] pair. 
// Returns an array with two elements or null on failure
function geocode_place_id(place_id) {
    geocoder.geocode({'placeId': place_id}, function(results, status) {
        if (status === 'OK') {
            if (results[0]) {
                console.log("res0: " + JSON.stringify(results[0]));
                return results[0].geometry;
            } else {
                console.log('invalid place id');
            }
        } else {
            console.log("Geocode failed with status "+ status)
        }
        return null;
    });
}

// Clears the search results
function clear_search_results() {
    // autocomplete_results = {};
    // search_results_div.innerHTML = "";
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