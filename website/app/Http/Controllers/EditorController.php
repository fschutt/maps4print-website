<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Lang;
use URL;

class EditorController extends Controller
{
    
    /// First page: select map
    public function selectMap() {
        return view('editor.select-map');
    }

    /// Second page: select style
    public function selectStyle() {

        // Testing, these maps should be loaded from session or from cookie
        $map1 = new \App\Map([
            'id' => 0, 
            'nice_name' => "Hello World Map",
            'center_x_deg' => 23.234324,
            'center_y_deg' => 3.3332,
            'width_mm' => 210,
            'height_mm' => 219,
            'scale' => 7000,
            'status' => 'BEFORE_ORDERING',
            'services_id' => null,
        ]);

        $map2 = new \App\Map([
            'id' => 1, 
            'nice_name' => "Test 2 Map",
            'center_x_deg' => 23.234324,
            'center_y_deg' => 3.3332,
            'width_mm' => 320,
            'height_mm' => 219,
            'scale' => 20000,
            'status' => 'BEFORE_ORDERING',
            'services_id' => null,
        ]);

        $map3 = new \App\Map([
            'id' => 2, 
            'nice_name' => "Map 3",
            'center_x_deg' => 23.234324,
            'center_y_deg' => 3.3332,
            'width_mm' => 320,
            'height_mm' => 219,
            'scale' => 530000,
            'status' => 'BEFORE_ORDERING',
            'services_id' => null,
        ]);

        $map_array = [$map1, $map2, $map3];

        // get available styles for the maps
        foreach ($map_array as $index => $map) {
            $map_styles = \App\MapStyle::getAvailableStyles($map);

            // replace language translations
            // replace the relative image paths with absolute ones
            if(!empty($map_styles)) {
                for ($i=0; $i < sizeof($map_styles); $i++) { 
                    $map_styles[$i]["description"] = Lang::get($map_styles[$i]["description"]);
                    $map_styles[$i]["name"] = Lang::get($map_styles[$i]["name"]);
                    $map_styles[$i]["preview_image_url"] = URL::asset($map_styles[$i]["preview_image_url"]);

                    // todo: check if map style is allowed to have street index, hill shading or height_contours
                    // some styles may look bad if a user accidentally selects this
                    $map_styles[$i]["options"] = [
                        'label_density' => 'default',
                        'symbol_set' => 'default',
                        'street_index' => false,
                        'hill_shading' => false,
                        'height_contours' => false,
                    ];
                }
            }

            $map["available_styles"] = $map_styles;

            // calculate initial price. after user submits, check options again
            $map["price"] = $map->getPrice();
        }

        return view('editor.select-style')->with("map_areas", $map_array);
    }

    /// Third page: login (partial)
    public function loginUser() {
        return view('editor.login');
    }

    /// Third page: login (partial)
    public function orderMap() {
        return view('editor.order-map');
    }
}
