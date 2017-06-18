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
        'nice_name',
        'center_x_deg',
        'center_y_deg',
        'width_mm',
        'height_mm',
        'scale',
        'status',
        'services_id',
        'available_styles',
        'selected_style',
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
}
