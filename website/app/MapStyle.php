<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Map;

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
}
