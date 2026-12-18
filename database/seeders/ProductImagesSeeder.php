<?php

namespace Database\Seeders;

use App\Models\ProductImages;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductImagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ProductImages::create([
            'product_id' => 1,
            'path' => 'products/images/honey1.jpg',
            'type' => 'image',
        ]);

        ProductImages::create([
            'product_id' => 1,
            'path' => 'products/images/honey2.jpg',
            'type' => 'image',
        ]);

        ProductImages::create([
            'product_id' => 2,
            'path' => 'products/images/coffee1.jpg',
            'type' => 'image',
        ]);

        ProductImages::create([
            'product_id' => 2,
            'path' => 'products/images/coffee2.jpg',
            'type' => 'image',
        ]);

        ProductImages::create([
            'product_id' => 3,
            'path' => 'products/images/agro1.jpg',
            'type' => 'image',
        ]);

        ProductImages::create([
            'product_id' => 3,
            'path' => 'products/images/agro2.jpg',
            'type' => 'image',
        ]);
        ProductImages::create([
            'product_id' => 4,
            'path' => 'products/images/honey1.jpg',
            'type' => 'image',
        ]);

        ProductImages::create([
            'product_id' => 4,
            'path' => 'products/images/honey2.jpg',
            'type' => 'image',
        ]);

        ProductImages::create([
            'product_id' => 5,
            'path' => 'products/images/coffee1.jpg',
            'type' => 'image',
        ]);

        ProductImages::create([
            'product_id' => 5,
            'path' => 'products/images/coffee2.jpg',
            'type' => 'image',
        ]);

        ProductImages::create([
            'product_id' => 6,
            'path' => 'products/images/agro1.jpg',
            'type' => 'image',
        ]);

        ProductImages::create([
            'product_id' => 6,
            'path' => 'products/images/agro2.jpg',
            'type' => 'image',
        ]);
        ProductImages::create([
            'product_id' => 7,
            'path' => 'products/images/honey1.jpg',
            'type' => 'image',
        ]);

        ProductImages::create([
            'product_id' => 7,
            'path' => 'products/images/honey2.jpg',
            'type' => 'image',
        ]);

        ProductImages::create([
            'product_id' => 8,
            'path' => 'products/images/coffee1.jpg',
            'type' => 'image',
        ]);

        ProductImages::create([
            'product_id' => 8,
            'path' => 'products/images/coffee2.jpg',
            'type' => 'image',
        ]);

        ProductImages::create([
            'product_id' => 9,
            'path' => 'products/images/agro1.jpg',
            'type' => 'image',
        ]);

        ProductImages::create([
            'product_id' => 9,
            'path' => 'products/images/agro2.jpg',
            'type' => 'image',
        ]);
        ProductImages::create([
            'product_id' => 10,
            'path' => 'products/images/honey1.jpg',
            'type' => 'image',
        ]);

        ProductImages::create([
            'product_id' => 10,
            'path' => 'products/images/honey2.jpg',
            'type' => 'image',
        ]);

        ProductImages::create([
            'product_id' => 11,
            'path' => 'products/images/coffee1.jpg',
            'type' => 'image',
        ]);

        ProductImages::create([
            'product_id' => 11,
            'path' => 'products/images/coffee2.jpg',
            'type' => 'image',
        ]);

        ProductImages::create([
            'product_id' => 12,
            'path' => 'products/images/agro1.jpg',
            'type' => 'image',
        ]);

        ProductImages::create([
            'product_id' => 12,
            'path' => 'products/images/agro2.jpg',
            'type' => 'image',
        ]);
    
    }
}
