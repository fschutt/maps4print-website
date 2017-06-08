<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Map extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id', 
        'nice_name',
        'center_x_deg',
        'center_y_deg',
        'width_mm',
        'height_mm',
        'scale',
        'status',
        'services_id',
    ];
}
