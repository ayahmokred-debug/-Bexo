<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public function coffeeType(){
        return $this->belongsTo(CoffeeType::class);
    }
    public function honeyType(){
        return $this->belongsTo(HoneyType::class);
    }
    public function agroProduct(){
        return $this->belongsTo(AgroProduct::class);
    }
    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }
    public function images()
    {
        return $this->hasMany(ProductImages::class);
    }
    public function Productratings()
    {
        return $this->hasMany(ProductRatings::class);
    }
    public function rate()
    {
        return $this->Productratings->isNotEmpty() ? $this->Productratings()->sum('value') / $this->Productratings()->count() : 0;
    }
}
