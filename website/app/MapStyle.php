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
        return MapStyle::where([
                ['scale_min', '<=', $map->scale],
                ['scale_max', '>=', $map->scale]])->get();
    }
}
