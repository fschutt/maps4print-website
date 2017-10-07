<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'map_id', 
        'service_type'
    ];

    /// 1 map -> many services
    public function map() {
        return $this->belongsTo('App\Map');
    }
}
