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

        // If there is a styles cookie we have to forget it because there is no
        // way that we can assume that the user might change the map and then the style will be wrong
        $possible_style_session = $request->session()->get('maps_with_styles');
        $possible_style_cookie = $request->cookie('maps_with_styles');

        if ($possible_style_session !== null) {
            $request->session()->forget('maps_with_styles');
        }
        
        if ($data_cookie !== null) {
            Cookie::queue(Cookie::forget('maps_with_styles'));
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
                    continue;
                }

                $current_map["nice_name"] = $map->name;


                if (!isset($map->width_mm) || $map->width_mm <= 0) {
                    array_push($map_errors, Lang::get("editor.err_invalid_width", ['map_name' => $map->name]));
                    continue;
                }

                $current_map["width_mm"] = $map->width_mm;

                if (!isset($map->height_mm) || $map->height_mm <= 0) {
                    array_push($map_errors, Lang::get("editor.err_invalid_height", ['map_name' => $map->name]));
                    continue;
                }

                $current_map["height_mm"] = $map->height_mm;

                if (!isset($map->lon) || $map->lon <= -180 || $map->lon >= 180) {
                    array_push($map_errors, Lang::get("editor.err_invalid_longitude", ['map_name' => $map->name]));
                    continue;
                }

                $current_map["center_x_deg"] = $map->lon;

                if (!isset($map->lat) || $map->lat <= -90 || $map->lat >= 90) {
                    array_push($map_errors, Lang::get("editor.err_invalid_latitude", ['map_name' => $map->name]));
                    continue;
                }

                $current_map["center_y_deg"] = $map->lat;


                if (!isset($map->scale) || $map->scale <= 0) {
                    array_push($map_errors, Lang::get("editor.err_invalid_scale", ['map_name' => $map->name]));
                    continue;
                }

                $current_map["scale"] = $map->scale;

                $map = new \App\Map($current_map);
                array_push($map_data_clean, $map);

            } else {
                array_push($map_errors, Lang::get("editor.err_no_map"));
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
                    $map_styles[$i]->options = (object) array(
                        'label_density' => 'default',
                        'symbol_set' => 'default',
                        'street_index' => false,
                        'hill_shading' => $map_styles[$i]->hill_shading_allowed,
                        'height_contours' => false,
                    );
                }

                $map->available_styles = $map_styles;
                $map->selected_style = 0;
                // calculate initial price. after user submits, check options again
                $map->price = $map->getPrice();
            }
        }
        
        // check if a cookie contains information about the styles
        $maps_with_styles = [];
        $styles_session = $request->session()->get('maps_with_styles');
        $styles_cookie = $request->cookie('maps_with_styles');

        if ($styles_session !== null) {
            $maps_with_styles = json_decode($styles_session);
        } else if ($styles_cookie !== null) {
            $maps_with_styles = json_decode($styles_cookie);
        }

        return view('editor.select-style')->with(["map_areas" => $map_data_clean, 'maps_with_styles' => json_encode($maps_with_styles)]);
    }

    /// Third page: login (partial)
    public function loginUser(Request $request) {
        return view('editor.login');
    }

    /// Fourth page: order / payment screen
    public function orderMap(Request $request) {
        $map_data = null;
        $data_session = $request->session()->get('maps_with_styles');
        $data_cookie = $request->cookie('maps_with_styles');

        if ($data_session !== null) {
            $map_data = json_decode($data_session);
        } else if ($data_cookie !== null) {
            $map_data = json_decode($data_cookie);
        }

        if ($map_data === null) {
            return redirect(route('editor.select-style'));
        }

        $map_data_clean = [];

        // validate styles
        foreach ($map_data as $index => $map) {
            if (isset($map)) {
                $current_map = [];

                if (!isset($map->nice_name) || strlen($map->nice_name) <= 0) {
                    array_push($map_errors, "Please enter a name for map".$index);
                    continue;
                }

                $current_map["nice_name"] = $map->nice_name;


                if (!isset($map->width_mm) || $map->width_mm <= 0) {
                    array_push($map_errors, Lang::get("editor.err_invalid_width", ['map_name' => $map->name]));
                    continue;
                }

                $current_map["width_mm"] = $map->width_mm;

                if (!isset($map->height_mm) || $map->height_mm <= 0) {
                    array_push($map_errors, Lang::get("editor.err_invalid_height", ['map_name' => $map->name]));
                    continue;
                }

                $current_map["height_mm"] = $map->height_mm;

                if (!isset($map->center_x_deg) || $map->center_x_deg <= -180 || $map->center_x_deg >= 180) {
                    array_push($map_errors, Lang::get("editor.err_invalid_longitude", ['map_name' => $map->name]));
                    continue;
                }

                $current_map["center_x_deg"] = $map->center_x_deg;

                if (!isset($map->center_y_deg) || $map->center_y_deg <= -90 || $map->center_y_deg >= 90) {
                    array_push($map_errors, Lang::get("editor.err_invalid_latitude", ['map_name' => $map->name]));
                    continue;
                }

                $current_map["center_y_deg"] = $map->center_y_deg;


                if (!isset($map->scale) || $map->scale <= 0) {
                    array_push($map_errors, Lang::get("editor.err_invalid_scale", ['map_name' => $map->name]));
                    continue;
                }

                $current_map["scale"] = $map->scale;

                // check style
                if (!isset($map->selected_style)) {
                    array_push($map_errors, Lang::get("editor.err_no_style_selected", ['map_name' => $map->name]));
                    continue;
                }

                $current_map["selected_style"] = $map->selected_style;

                if (!isset($map->available_styles) || 
                    !isset($map->available_styles[$map->selected_style]) || 
                    !isset($map->available_styles[$map->selected_style]->options) || 
                    !isset($map->available_styles[$map->selected_style]->id)) {
                    array_push($map_errors, Lang::get("editor.err_no_style", ['map_name' => $map->name]));
                    continue;
                }

                $current_map["available_styles"] = $map->available_styles;

                $cur_selected_style = $map->available_styles[$map->selected_style];
                $cur_selected_options = $cur_selected_style->options;

                // style out of range
                if ( $map->scale > $cur_selected_style->scale_max || 
                     $map->scale < $cur_selected_style->scale_min) {
                    array_push($map_errors, Lang::get("editor.err_no_style", ['map_name' => $map->name]));
                    continue;
                }

                // style has invalid options (street index, etc not allowed for this style)
                // should not happen
                if ( ($cur_selected_options->street_index && !$cur_selected_style->street_index_allowed) || 
                     ($cur_selected_options->height_contours && !$cur_selected_style->height_contours_allowed) || 
                     ($cur_selected_options->hill_shading && !$cur_selected_style->hill_shading_allowed)) {
                    array_push($map_errors, Lang::get("editor.err_invalid_options", ['map_name' => $map->name]));
                    continue;
                }

                $cur_map = new \App\Map($current_map);

                array_push($map_data_clean, $cur_map);

            } else {
                array_push($map_errors, Lang::get("editor.err_no_map"));
            }
        }

        if (!empty($map_errors) || empty($map_data_clean)) {
            return redirect(route('editor.select-style'))->with('errors', $map_errors);
        }

        return view('editor.order-map')->with('maps_with_styles', $map_data_clean)->withCookie(cookie('maps_with_styles', json_encode($map_data_clean), 45000));

    }

    /// --------------- POST ROUTES ------------------ ///

    /// User has finished selecting his map, transition from 1st to second page
    public function selectMapFinished(Request $request)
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
    public function selectStyleFinished(Request $request)
    {
        // maps_with_styles = final data
        if (Input::has('maps_with_styles')) {
            $raw_data = Input::get('maps_with_styles');
            if ($data = json_decode($raw_data)) {
                // validate array
                $request->session()->put('maps_with_styles', json_encode($data));
                return redirect()->route('editor.order-map')->withCookie(cookie('maps_with_styles', json_encode($data), 45000));
            }
        }
        
        return redirect()->route('editor.select-style');
    }

    /// User has clicked "login" button
    public function loginFinished(Request $request)
    {
        
    }

    /// User wants to pay after filling out form

    // todo: this should only process credit cards
    public function orderMapFinished(Request $request)
    {
        $map_data = null;
        $data_session = $request->session()->get('maps_with_styles');
        $data_cookie = $request->cookie('maps_with_styles');

        if ($data_session !== null) {
            $map_data = json_decode($data_session);
        } else if ($data_cookie !== null) {
            $map_data = json_decode($data_cookie);
        }

        if ($map_data === null) {
            return redirect(route('editor.select-style'));
        }

        // Set your secret key: remember to change this to your live secret key in production
        // See your keys here: https://dashboard.stripe.com/account/apikeys
        $api_key_secret = env('STRIPE_SECRET_API_KEY', null);
        $api_test2 = env('FB_APP_ID', null);
        dd($api_test2);

        \Stripe\Stripe::setApiKey($api_key_secret);

        // Token is created using Stripe.js or Checkout!
        // Get the payment token submitted by the form:
        $token = $request->input('stripeToken');

        if (!isset($token) || $token == null) {
            return redirect(route('editor.order-map'))->with('credit_card_errors', array("Error: Invalid form sent."));
        }

        // Charge the user's card:
        $customer = \Stripe\Customer::create(array(
            'email' => 'customer@example.com',
            'source'  => $token
        ));

        $charge = \Stripe\Charge::create(array(
            'customer' => $customer->id,
            'amount'   => 5000,
            'currency' => 'usd',
            "description" => "Thank you for shopping at Maps4Print.com",
        ));

        return redirect(route('user.account'));
    }
}

