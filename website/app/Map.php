<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Lang;

class Map extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */

    // actual properties saved in DB: 

    // id  
    // order_id    
    // map_style_id    
    // nice_name   
    // center_x_deg    
    // center_y_deg    
    // width_mm    
    // height_mm   
    // scale   
    // status      
    // has_street_index has_hill_shading 
    // has_height_contours

    // properties only available during checkout process:

    // available_styles
    // selected_style
    
    protected $fillable = [
        'map_style_id',
        'nice_name',
        'center_x_deg',
        'center_y_deg',
        'width_mm',
        'height_mm',
        'scale',
        'status',
        'available_styles',
        'selected_style',
        'has_street_index',
        'has_hill_shading',
        'has_height_contours',
        'label_density',
        'symbol_set',
    ];

    public function getPrice()
    {
        $current_price = $this->width_mm * $this->height_mm / 900;
        $current_options = $this->available_styles[$this->selected_style]->options;
        
        switch($current_options->label_density) {
            case 'default':
            break;
            case 'many':
                $current_price *= 1.15;
            break;
            case 'lesser':
                $current_price *= 0.9;
            break;
            case 'admin':
                $current_price *= 0.7;
            break;
            case 'streets':
                $current_price *= 0.95;
            break;
            case 'none':
                $current_price *= 0.6;
            break;
        }

        switch($current_options->symbol_set) {
            case 'none':
                $current_price *= 0.8;
            break;
        }

        if ($current_options->height_contours == 1) {
            $current_price += 20;
        }

        if ($current_options->street_index == 1) {
            $current_price += 10;
        }

        if ($current_options->hill_shading == 1) {
            $current_price += 20;
        }

        return $current_price;
    }

    public function order() {
        return $this->belongsTo('App\Order');
    }

    public function style() {
        return $this->hasOne('App\MapStyle');
    }

    public function services() {
        return $this->hasMany('App\Service');
    }

    // Validates that the arbitrary input data ($input)
    // conforms to the Map model (for validating that the user hasn't messed with the cookies)
    // and to prevent possible errors
    public static function validate($input) {

        $map_errors = [];
        $map_data_clean = [];

        // a bit ugly, but laravels request validate does not output any good error messages   
        foreach ($input as $index => $map) {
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

        return [$map_data_clean, $map_errors];
    }
}
