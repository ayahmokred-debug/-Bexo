<?php

namespace Database\Seeders;

use App\Models\Offers;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OffersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Offers::create([
            'product_id' => 1,
            'seller_id'  => 1,
            'offer_img'  => 'offers/offer1.jpg',
            'discount'   => 20,
            'offer_price' => 1500,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Offers::create([
                'product_id' => 2,
                'seller_id'  => 1,
                'offer_img'  => 'offers/offer2.jpg',
                'discount'   => 15,
                'offer_price' => 2500,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        Offers::create([
                'product_id' => 3,
                'seller_id'  => 1,
                'offer_img'  => 'offers/offer3.jpg',
                'discount'   => 30,
                'offer_price' => 900,
                'created_at' => now(),
                'updated_at' => now(),
      ]  );

    }
}
