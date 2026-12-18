<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;
use Laravel\Cashier\Billable;

class User extends Authenticatable
{
    use Billable;
    use HasApiTokens;
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'father_name',
        'GF_name',
        'surname',
        'gender',
        'phone',
        'country',
        'city',
        'street',
        'note',
        'zip_code',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function sellers()
    {
        return $this->hasMany(Seller::class);
    }

    //User Permissions
    public function isSeller()
    {
        return $this->admin_level == 1;
    }

    public function isShippingCompany()
    {
        return $this->admin_level == 2;
    }

    public function isDelivery()
    {
        return $this->admin_level == 3;
    }

    public function isAdmin()
    {
        return $this->admin_level == 4;
    }

    public function isSuperAdmin()
    {
        return $this->admin_level == 10;
    }

    //Ratings
    public function productRatings()
    {
        return $this->hasMany(ProductRatings::class);
    }

    public function productRating(Product $product)
    {
        return $this->rated($product) ? $this->productRatings->where('product_id', $product->id)->first() : NULL;
    }
    public function priceRatings()
    {
        return $this->hasMany(PriceRating::class);
    }

    public function tasteRatings()
    {
        return $this->hasMany(TasteRating::class);
    }

    public function qualityRatings()
    {
        return $this->hasMany(QualityRating::class);
    }

    public function appRatings()
    {
        return $this->hasMany(AppRatings::class);
    }

    public function rated(Product $product)
    {
        return $this->productRatings->where('product_id', $product->id)->isNotEmpty();
    }

    public function ratedPrice(Product $product)
    {
        return $this->priceRatings->where('product_id', $product->id)->where('product_price', $product->price)->isNotEmpty();
    }

    public function ratedQuality(Product $product)
    {
        return $this->qualityRatings->where('product_id', $product->id)->isNotEmpty();
    }

    public function ratedTaste(Product $product)
    {
        return $this->tasteRatings->where('product_id', $product->id)->isNotEmpty();
    }

    public function priceRating(Product $product)
    {
        return $this->ratedPrice($product) ? $this->priceRatings->where('product_id', $product->id)->first() : NULL;
    }

    public function qualityRating(Product $product)
    {
        return $this->ratedQuality($product) ? $this->qualityRatings->where('product_id', $product->id)->first() : NULL;
    }

    public function tasteRating(Product $product)
    {
        return $this->ratedTaste($product) ? $this->tasteRatings->where('product_id', $product->id)->first() : NULL;
    }

    // Cart
    public function productsInCart()
    {
        return $this->BelongsToMany(Product::class, 'purchases')->withPivot(['quantity', 'bought', 'price'])->wherePivot('bought', false);
    }

    public function rateproduct()
    {

        return $this->BelongsToMany(Product::class, 'purchases')->withPivot(['bought'])->wherePivot('bought', true);
    }
    public function userProduct()
    {
        return $this->BelongsToMany(Product::class, 'purchases')->withPivot(['quantity', 'bought', 'price', 'created_at'])->orderByPivot('created_at', 'desc')->wherePivot('bought', true);
    }
}
