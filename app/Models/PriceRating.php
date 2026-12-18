<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PriceRating extends Model
{
    protected $fillable = ['user_id', 'product_id', 'value'];
}
