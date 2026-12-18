<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seller extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function product()
    {
        return $this->hasMany(Product::class);
    }
    public function offers()
    {
        return $this->hasMany(Offers::class);
    }
    public function types()
    {
        return $this->belongsToMany(Seller_types::class, 'sellers_types');
    }
}
