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

        // Testing
        $map1 = new \App\Map([
            'id' => 0, 
            'nice_name' => "Hello World Map",
            'center_x_deg' => 23.234324,
            'center_y_deg' => 3.3332,
            'width_mm' => 210,
            'height_mm' => 219,
            'scale' => 50000,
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

        // load available styles
        $map_1_styles = \App\MapStyle::getAvailableStyles($map1);
        $map_2_styles = \App\MapStyle::getAvailableStyles($map2);

        dd($map_1_styles);
        
        $test_map_array = [$map1, $map2];

        return view('editor.select-style')->with("map_areas", $test_map_array);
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
