<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Delivery_representative extends Model
{
    public function purchases()
    {
        return $this->hasMany(Product::class);
    }
}
