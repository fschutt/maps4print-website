"use strict";

/// Displays a popover with an enlarged version of the image
function zoom_picture(id) {
    var current_area_style = areas[id].selected_style;
    var current_image_path = areas[id].available_styles[current_area_style].preview_image_url;

    document.body.innerHTML += 
        '<div id="image-popover" onclick="remove_popover()"> \
            <span id="close-icon" onclick="remove_popover()"> \
                <i class="material-icons">close</i> \
            </span> \
            <div>       \
                <img src="' + current_image_path + '"></img> \
            </div> \
        </div>';
}

/// Removes the popover
function remove_popover() {
    var elem = document.getElementById("image-popover");
    if (elem !== null) {
        document.body.removeChild(elem);
    }
}

/// Displays the left (previous) style from the current one
function left_style(section_id) {
    var current_style = areas[section_id].selected_style;
    var max_area_styles = areas[section_id].available_styles.length;

    if (current_style == 0) {
        current_style = max_area_styles - 1;
    } else {
        current_style -= 1;
    }

    areas[section_id].selected_style = current_style;
    update_section(section_id);
}

/// Displays the right (next) style from the current one
function right_style(section_id) {
    var current_style = areas[section_id].selected_style;
    var max_area_styles = areas[section_id].available_styles.length;

    if (current_style == (max_area_styles - 1)) {
        current_style = 0;
    } else {
        current_style += 1;
    }

    areas[section_id].selected_style = current_style;
    update_section(section_id);
}

/// Updates the display of an area 
function update_section(section_id) {
    var current_style = areas[section_id].selected_style;
    var style_info = areas[section_id].available_styles[current_style];

    document.getElementById(("preview_image_" + section_id)).src = style_info.preview_image_url;
    document.getElementById(("heading_" + section_id)).innerHTML = transl_map_style + ": " + style_info.name;
    document.getElementById(("description_" + section_id)).innerHTML = style_info.description;
    document.getElementById(("scale_" + section_id)).innerHTML = transl_map_scale + ": 1:" +  style_info.scale_min + " - 1:" + style_info.scale_max;
    document.getElementById(("font_density_" + section_id)).value = style_info.options.label_density;
    document.getElementById(("symbol_set_" + section_id)).value = style_info.options.symbol_set;
    
    var street_index_div = document.getElementById(("street_index_" + section_id));
    var hill_shading_div = document.getElementById(("hill_shading_" + section_id));
    var height_contours_div = document.getElementById(("height_contours_" + section_id));

    if (style_info.street_index_allowed) {
        street_index_div.parentElement.style.display = "flex";
        street_index_div.innerHTML = style_info.options.street_index ? "check_box" : "check_box_outline_blank";
    } else {
        street_index_div.parentElement.style.display = "none";
    }

    if (style_info.hill_shading_allowed) {
        hill_shading_div.parentElement.style.display = "flex";
        hill_shading_div.innerHTML = style_info.options.hill_shading ? "check_box" : "check_box_outline_blank";
    } else {
        hill_shading_div.parentElement.style.display = "none";
    }

    if (style_info.height_contours_allowed) {
        height_contours_div.parentElement.style.display = "flex";
        height_contours_div.innerHTML = style_info.options.height_contours ? "check_box" : "check_box_outline_blank";
    } else {
        height_contours_div.parentElement.style.display = "none";
    }

    update_price(section_id);
}

/// Calculate the pricing. This is not binding, will be 
/// checked on the server side to prevent fraud
function update_price(section_id) {

    var current_price = areas[section_id].width_mm * areas[section_id].height_mm / 900;
    var current_style = areas[section_id].selected_style;
    var current_options = areas[section_id].available_styles[current_style].options;
    
    switch(current_options.label_density) {
        case "default":
        break;
        case "many":
            current_price *= 1.15;
        break;
        case "lesser":
            current_price *= 0.9;
        break;
        case "admin":
            current_price *= 0.7;
        break;
        case "streets":
            current_price *= 0.95;
        break;
        case "none":
            current_price *= 0.6;
        break;
    }

    switch(current_options.symbol_set) {
        case "none":
            current_price *= 0.8;
        break;
    }

    if (current_options.height_contours) {
        current_price += 20;
    }

    if (current_options.street_index) {
        current_price += 10;
    }

    if (current_options.hill_shading) {
        current_price += 20;
    }

    areas[section_id].price = current_price;
    document.getElementById(("price_" + section_id)).innerHTML = Math.round(current_price) + "€";
}

function change_font_density(section_id) {
    var current_style = areas[section_id].selected_style;
    var current_options = areas[section_id].available_styles[current_style].options;
    var current_value = document.getElementById("font_density_" + section_id).value;
    current_options.label_density = current_value;
    update_price(section_id); 
}

function change_symbol_set(section_id) {
    var current_style = areas[section_id].selected_style;
    var current_options = areas[section_id].available_styles[current_style].options;
    var current_value = document.getElementById("symbol_set_" + section_id).value;
    current_options.symbol_set = current_value;
    update_price(section_id);
}

function toggle_street_index(section_id) {
    var current_style = areas[section_id].selected_style;
    var current_options = areas[section_id].available_styles[current_style].options;
    current_options.street_index = !current_options.street_index;
    document.getElementById(("street_index_" + section_id)).innerHTML = current_options.street_index ? "check_box" : "check_box_outline_blank";
    update_price(section_id); 
}

function toggle_hill_shading(section_id) {
    var current_style = areas[section_id].selected_style;
    var current_options = areas[section_id].available_styles[current_style].options;
    current_options.hill_shading = !current_options.hill_shading;
    document.getElementById(("hill_shading_" + section_id)).innerHTML = current_options.hill_shading ? "check_box" : "check_box_outline_blank";
    update_price(section_id); 
}

function toggle_height_contours(section_id) {
    var current_style = areas[section_id].selected_style;
    var current_options = areas[section_id].available_styles[current_style].options;
    current_options.height_contours = !current_options.height_contours;
    document.getElementById(("height_contours_" + section_id)).innerHTML = current_options.height_contours ? "check_box" : "check_box_outline_blank";
    update_price(section_id);
}

/// Initializes the maps on document load (there may be maps to 
/// instantiate maps from a cookie / session)
function initialize_maps() {
    for (var i = init_styles.length - 1; i >= 0; i--) {
        var cur_style = init_styles[i];
        if (cur_style === null || cur_style === undefined) { continue; }
        areas[i] = cur_style;
        update_section(i);
    }
}

// initialize the map list on document load
document.onreadystatechange = function () {
  if (document.readyState == "complete") {
    initialize_maps();
  }
}

function proceed_checkout() {

    if (areas.length > 0) {
        var checkout_styles = [];

        for (var i = 0; i < areas.length; i++) {
            var cur_data = areas[i];
            if (cur_data === null || cur_data === undefined) { continue; }
            checkout_styles.push(cur_data);
        }
                
        var site_url = window.location.protocol + '//' + window.location.hostname;
        var post_json_url = site_url + '/editor/select-style';
        
        post_json(post_json_url, JSON.stringify(checkout_styles), 'maps_with_styles');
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