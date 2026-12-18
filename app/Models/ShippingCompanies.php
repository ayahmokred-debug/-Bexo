<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShippingCompanies extends Model
{
    public function shipping(){
        return $this->hasMany(Shipping::class);
    }
}
