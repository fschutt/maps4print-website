// Page setup
var search_results = {};
var autocomplete_results = {};
var full_search = new google.maps.places.PlacesService(document.createElement('div'));
var quick_search = new google.maps.places.AutocompleteService();
var search_box_id = "m4p-search-text";
var search_results_id = "m4p-editor-search-results";
var search_box_div = document.getElementById(search_box_id);
var search_results_div = document.getElementById(search_results_id);
var search_typing_timeout = null;

// listen for search box input
search_box_div.addEventListener('keyup', function (e) {
    if(e.keyCode == 13) {
        clearTimeout(search_typing_timeout);
        search_typing_timeout = setTimeout(full_search_1234, 10);
    } else {
        clearTimeout(search_typing_timeout);
        search_typing_timeout = setTimeout(autocomplete_search, 500);
    }
});

// listen for search button click
search_box_div.addEventListener ('click', function (e) {
    full_search_1234();
});

function autocomplete_search() {
    let search_str = search_box_div.value;
    if (search_str.length > 0) {
        var autocomplete_request = { input: search_str };
        var predictions = quick_search.getQueryPredictions(autocomplete_request, google_autocomplete_search_callback);
    } else {
        clear_search_results();
    }
}

function full_search_1234() {
    console.log("hello");
    /*
    let search_str = search_box_div.value;
    if (search_str.length > 0) {
        var full_search_request = { query: search_str };
        var predictions = full_search.textSearch(full_search_request, google_full_search_callback);
    } else {
        clear_search_results();
    }*/
}

// Callback activated when search finished
function google_full_search_callback(results, status) {
    if (status == google.maps.places.PlacesServiceStatus.OK) {
        search_results = results;
        update_full_search_results();
    }
}

// Callback for autocomplete search
function google_autocomplete_search_callback(results, status) {
    if (status == google.maps.places.PlacesServiceStatus.OK) {
        autocomplete_results = results;
        update_autocomplete_search_results();
     }
 }

// Displays the search results to the user
function update_full_search_results() {
    if (search_results !== undefined && !is_object_empty(search_results)) {
        search_results_div.innerHTML = JSON.stringify(search_results); // todo
    }
}

// Displays the search results to the user
function update_autocomplete_search_results() {
    if (autocomplete_results !== undefined && !is_object_empty(autocomplete_results)) {
        search_results_div.innerHTML = JSON.stringify(autocomplete_results); // todo
    }
}

// Clears the search results
function clear_search_results() {
    search_results = {};
    search_results_div.innerHTML = "";
    search_results_div.style.display = 'none';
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