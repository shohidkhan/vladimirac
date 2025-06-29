<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShippingRate extends Model
{

    protected $guarded=[];

    public function unloadCountry(){
        return $this->belongsTo(Country::class,'unload_country_id');
    }

    public function loadCountry(){
        return $this->belongsTo(Country::class,'load_country_id');
    }
}
