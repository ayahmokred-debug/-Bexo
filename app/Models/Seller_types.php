<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seller_types extends Model
{
   public function sellers()
   {
      return $this->belongsToMany(Seller::class , 'sellers_types');
   }
}
