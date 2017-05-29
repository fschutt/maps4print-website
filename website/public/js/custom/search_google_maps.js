// Page setup
var search_results = {};
var autocomplete_results = {};
var full_search = new google.maps.places.PlacesService(document.createElement('div'));
var quick_search = new google.maps.places.AutocompleteService();
var search_typing_timeout = null;
var page_language = document.documentElement.lang;

var search_results_id = "m4p-search-results";
var search_form = document.getElementById("m4p-search-box-form");
var search_box_div = document.getElementById("m4p-search-text");
var search_results_div = document.getElementById("m4p-search-results");


// listen for search box input
search_box_div.addEventListener('keyup', function (e) {
    clearTimeout(search_typing_timeout);
    search_typing_timeout = setTimeout(google_maps_autocomplete_search, 500);
});

// listen for search button click
search_form.addEventListener ('submit', function (e) {
    google_maps_full_search();
});

// listen for clicks on the map, close the search box
search_box_div.addEventListener('focusout', function (e) {
    clear_search_results();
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

/// Initial call for autocomplete search
function google_maps_full_search() {
    let search_str = search_box_div.value;
    if (search_str.length > 0) {
        var full_search_request = { query: search_str, types: ['geocode'] };
        full_search.textSearch(full_search_request, google_full_search_callback);
    } else {
        clear_search_results();
    }
}

// Callback activated when search finished
function google_full_search_callback(results, status) {
    if (status == google.maps.places.PlacesServiceStatus.OK) {
        search_results = results;
        update_full_search_results();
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

// Callback for autocomplete search
function google_autocomplete_search_callback(results, status) {
    console.log("google_autocomplete_search_callback called!");
    if (status == google.maps.places.PlacesServiceStatus.OK) {
        console.log("ok!");
        autocomplete_results = results;
        console.log(autocomplete_results);
        update_autocomplete_search_results();
    } else {
        console.log(status);
        search_results_div.innerHTML = "<li>No results</li>"; // todo
    }
 }

// Displays the search results to the user
function update_full_search_results() {
    if (search_results !== undefined && !is_object_empty(search_results)) {
        search_results_div.innerHTML = JSON.stringify(search_results); // todo
    }
}

// Displays the autocomplete results to the user
function update_autocomplete_search_results() {
    if (autocomplete_results !== undefined && !is_object_empty(autocomplete_results)) {
        var inner_string = "";

        for (var j = 0; j < autocomplete_results.length; j++){
            inner_string += "<li>";
            inner_string += "<p class=\"main_text\">" + autocomplete_results[j].structured_formatting.main_text + "</p>";
            inner_string += "<p class=\"secondary_text\">";
                var secondary_text = autocomplete_results[j].structured_formatting.secondary_text;
                if (secondary_text !== undefined) { inner_string += secondary_text; }
            inner_string += "</p>";
            inner_string += "</li>";
        }

        search_results_div.innerHTML = inner_string;
    }
}

// Clears the search results
function clear_search_results() {
    search_results = {};
    autocomplete_results = {};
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