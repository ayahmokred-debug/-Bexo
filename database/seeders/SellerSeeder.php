<?php

namespace Database\Seeders;

use App\Models\Seller;
use App\Models\Seller_types;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SellerSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        

        Seller::create([
            'user_id' =>null,
            'first_name' => 'ِAyah',
            'father_name' => 'Waheeb',
            'GF_name' => 'Qaid',
            'surname' => 'Mokred',
            'gender' => 'انثى',
            'phone' => '779538630',
            'email' => 'ayahmokred@gmail.com',
            'country' => 'اليمن',
            'city' => 'صنعاء',
            'street' => 'شارع التحرير',
            'note' => 'مكتب في وسط المدينة',
            'zip_code' => '12345',
            'business_account' => 'قهوة اليمن الأصلية',
            'brand_name' => 'قهوة اليمن',
            'brand_photo' => 'brand1.jpg',
            'front_view' => 'front_id1.jpg',
            'back_view' => 'back_id1.jpg',
            'paypal_email' => 'ahmed@paypal.com',
            'payment_token' => 'token123',
            'kurimi_account' => 'kurimi123',
            'jaip_account' => 'jaip123',
            'added' => true,
        ]);

    }
}
