<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 
        'payment_type',
        'payment_id'
    ];

    public function user() {
        return $this->belongsTo('App\User');
    }

    public function maps() {
        return $this->hasMany('App\Map');
    }
}
