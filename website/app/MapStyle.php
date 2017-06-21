<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Map;
use Lang;

class MapStyle extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'name', 
        'description',
        'scale_min',
        'scale_max',
        'preview_image_url',
        'height_contours_allowed',
        'hill_shading_allowed',
        'street_index_allowed',
    ];

    public $timestamps = false;

    public function map() {
        return $this->belongsTo('App\Map');
    }

    /**
     * Get the available styles for the given map
     *
     * @var Map: The map to get the style for
     */
    public static function getAvailableStyles(Map $map)
    {
        $map_styles =  MapStyle::where([
                ['scale_min', '<=', $map->scale],
                ['scale_max', '>=', $map->scale]])->get();

        foreach ($map_styles as $i => $map) {
            $map_styles[$i]["hill_shading_allowed"] = ($map_styles[$i]["hill_shading_allowed"] == 1);
            $map_styles[$i]["height_contours_allowed"] = ($map_styles[$i]["height_contours_allowed"] == 1);
            $map_styles[$i]["street_index_allowed"] = ($map_styles[$i]["street_index_allowed"] == 1);
        }

        return $map_styles;
    }

    public static function validate($input)
    {
        $map_data_clean = [];
        $map_errors = [];

        // validate styles
        foreach ($input as $index => $map) {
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

        return [$map_data_clean, $map_errors];
    }
}
