<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shipping extends Model
{
    public function shippingCompany(){
        return $this->belongsTo(ShippingCompanies::class);
    }
}
