<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HoneyType extends Model
{
    protected $table = 'honey_types';
     public function products()
    {
        return $this->hasMany(Product::class);
    }
}
