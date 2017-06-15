<?php

namespace App\Http\Controllers;

use Lang;
use URL;
use Illuminate\Support\Facades\Input;
use Session;
use Cookie;
use \Illuminate\Http\Request;

class EditorController extends Controller
{
    /// First page: select map
    public function selectMap(Request $request) {
        $map_data = "[]";
        $data_session = $request->session()->get('maps');
        $data_cookie = $request->cookie('maps');

        if ($data_session !== null) {
            $map_data = $data_session;
            $request->session()->forget('maps');
        } else if ($data_cookie !== null) {
            $map_data = $data_cookie;
        }

        if ($data_cookie !== null) {
            Cookie::queue(Cookie::forget('maps'));
        } 
        
        return view('editor.select-map')->with('maps', $map_data);
    }

    /// Second page: select style
    public function selectStyle(Request $request) {

        $map_data = null;
        $data_session = $request->session()->get('maps');
        $data_cookie = $request->cookie('maps');

        if ($data_session !== null) {
            $map_data = json_decode($data_session);
        } else if ($data_cookie !== null) {
            $map_data = json_decode($data_cookie);
        }

        if ($map_data === null) {
            // could not json decode or get the value
            return redirect(route('editor.select-map'));
        }

        $map_data_clean = [];
        $map_errors = [];

        // a bit ugly, but laravels request validate does not output any good error messages   
        foreach ($map_data as $index => $map) {
            if (isset($map)) {
                $current_map = [];

                if (!isset($map->name) || strlen($map->name) <= 0) {
                    array_push($map_errors, "Please enter a name for map ".$index);
                    // continue;
                }

                $current_map["nice_name"] = $map->name;


                if (!isset($map->width_mm) || $map->width_mm <= 0) {
                    array_push($map_errors, "Please enter a valid width for map \"".$map->name."\"");
                    // continue;
                }

                $current_map["width_mm"] = $map->width_mm;

                if (!isset($map->height_mm) || $map->height_mm <= 0) {
                    array_push($map_errors, "Please enter a valid height for map \"".$map->name."\"");
                    // continue;
                }

                $current_map["height_mm"] = $map->height_mm;

                if (!isset($map->lon) || $map->lon <= -180 || $map->lon >= 180) {
                    array_push($map_errors, "Please enter a valid longitude for map \"".$map->name."\"");
                    // continue;
                }

                $current_map["center_x_deg"] = $map->lon;

                if (!isset($map->lat) || $map->lat <= -90 || $map->lat >= 90) {
                    array_push($map_errors, "Please enter a valid latitude for map \"".$map->name."\"");
                    // continue;
                }

                $current_map["center_y_deg"] = $map->lat;


                if (!isset($map->scale) || $map->scale <= 0) {
                    array_push($map_errors, "Please enter a valid scale for map \"".$map->name."\"");
                    // continue;
                }

                $current_map["scale"] = $map->scale;

                $map = new \App\Map($current_map);
                array_push($map_data_clean, $map);

            } else {
                array_push($map_errors, "Please enter at least one map.");
            }
        }

        if (!empty($map_errors) || empty($map_data_clean)) {
            return redirect(route('editor.select-map'))->with('errors', $map_errors);
        }

        // get available styles for the maps
        foreach ($map_data_clean as $index => $map) {
            $map_styles = \App\MapStyle::getAvailableStyles($map);

            // replace language translations
            // replace the relative image paths with absolute ones
            if(!$map_styles->isEmpty()) {
                for ($i=0; $i < sizeof($map_styles); $i++) { 
                    $map_styles[$i]["description"] = Lang::get($map_styles[$i]["description"]);
                    $map_styles[$i]["name"] = Lang::get($map_styles[$i]["name"]);
                    $map_styles[$i]["preview_image_url"] = URL::asset($map_styles[$i]["preview_image_url"]);

                    // set hill shading if available for this style
                    $map_styles[$i]["options"] = [
                        'label_density' => 'default',
                        'symbol_set' => 'default',
                        'street_index' => false,
                        'hill_shading' => $map_styles[$i]["hill_shading_allowed"],
                        'height_contours' => false,
                    ];
                }

                $map["available_styles"] = $map_styles;
                $map["selected_style"] = 0;
                // calculate initial price. after user submits, check options again
                $map["price"] = $map->getPrice();
            }
        }

        return view('editor.select-style')->with("map_areas", $map_data_clean);
    }

    /// Third page: login (partial)
    public function loginUser() {
        return view('editor.login');
    }

    /// Third page: login (partial)
    public function orderMap() {
        return view('editor.order-map');
    }

    /// --------------- POST ROUTES ------------------ ///

    /// User has finished selecting his map, transition from 1st to second page
    public function selectMapFinished(\Illuminate\Http\Request $request)
    {
        if (Input::has('maps')) {
            $raw_data = Input::get('maps');
            if ($data = json_decode($raw_data)) {
                // validate array
                $request->session()->put('maps', json_encode($data));
                return redirect()->route('editor.select-style')->withCookie(cookie('maps', json_encode($data), 45000));
            }
        }
        
        return redirect()->route('editor.select-map');
    }

    /// User has finished selecting the style, transition from 2nd to 3rd page
    public function selectStyleFinished()
    {

        $data = json_decode(Request::all());
    }

    /// 
    public function loginFinished()
    {
        
    }

    /// 
    public function orderMapFinished()
    {

    }
}

