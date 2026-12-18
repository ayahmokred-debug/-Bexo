<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CoffeeType extends Model

{
    protected $table = 'coffee_types';
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
