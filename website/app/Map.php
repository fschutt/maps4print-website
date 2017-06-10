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

    public function getPrice()
    {
        $current_price = $this->width_mm * $this->height_mm / 900;
        $current_options = $this->options;
        
        switch($current_options["label_density"]) {
            case 'default':
            break;
            case 'many':
            break;
            case 'lesser':
            break;
            case 'admin':
            break;
            case 'streets':
            break;
            case 'none':
            break;
        }

        switch($current_options["symbol_set"]) {
            case 'none':
            break;
        }

        if ($current_options["height_contours"]) {
            $current_price += 20;
        }

        if ($current_options["street_index"]) {
            $current_price += 10;
        }

        if ($current_options["hill_shading"]) {
            $current_price += 30;
        }

        return $current_price;
    }
}
