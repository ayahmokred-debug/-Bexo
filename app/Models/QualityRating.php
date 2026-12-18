<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QualityRating extends Model
{
    protected $fillable = ['user_id', 'product_id', 'value'];
}
