<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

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
            'scale' => 5100,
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
            'scale' => 7000,
            'status' => 'BEFORE_ORDERING',
            'services_id' => null,
        ]);

        $map_array = [$map1, $map2];

        foreach ($map_array as $index => $map) {
            $map_styles = \App\MapStyle::getAvailableStyles($map1);
            $map["available_styles"] = $map_styles;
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
