<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'name' => 'عسل سدر جبلي',
            'honey_type_id' => 1, 
            'coffee_type_id' => null,
            'agro_product_id' => null,

            'video' => 'videos/honey1.mp4',
            'seller_id' => 1,

            'certificates' => 'شهادة فحص مخبري معتمدة',
            'tests' => 'نسبة الرطوبة أقل من 14%',
            'production_date' => '2024-05-01',
            'expiry_date' => '2026-05-01',

            'benefits' => 'مفيد للمناعة والطاقة ويُعتبر غذاءً طبيعياً نقياً',
            'warnings' => 'غير مناسب للأطفال أقل من سنة',
            'ntritional_values' => 'سكريات طبيعية، معادن، مضادات أكسدة',
            'additional_detils' => 'محصول من وديان جبلية نقية بجودة ممتازة',

            'product_weight' => 1.0,
            'quantity' => '500',
            'price' => 15000,
            'discount' => 0,
        ]);

        Product::create([
            'name' => 'قهوة عربية مطحونة',
            'honey_type_id' => null,
            'coffee_type_id' => 2, 
            'agro_product_id' => null,

            'video' => 'videos/coffee1.mp4',
            'seller_id' => 1,

            'certificates' => 'محصول محمص ومعتمد من محمصة محلية',
            'tests' => 'فحص جودة التحميص والرطوبة',
            'production_date' => '2024-03-20',
            'expiry_date' => '2025-03-20',

            'benefits' => 'تركيز عالٍ ونكهة قوية مع رائحة طبيعية',
            'warnings' => 'ينصح بعدم الإكثار لمن يعاني من ارتفاع الضغط',
            'ntritional_values' => 'كافيين طبيعي ومضادات أكسدة',
            'additional_detils' => 'بن من مزارع مرتفعة بجودة عالية',

            'product_weight' => 0.5,
            'quantity' => '500',
            'price' => 8000,
            'discount' => 10,
        ]);

        Product::create([
            'name' => 'بطاطس زراعية طازجة',
            'honey_type_id' => null,
            'coffee_type_id' => null,
            'agro_product_id' => 3, 

            'video' => 'videos/agro1.mp4',
            'seller_id' => 1,

            'certificates' => 'محصول مطابق لمعايير الزراعة المحلية',
            'tests' => 'فحص للتربة وجودة المحصول',
            'production_date' => '2024-11-01',
            'expiry_date' => '2024-12-10',

            'benefits' => 'غنية بالطاقة والفيتامينات وتصلح للطبخ والقلي',
            'warnings' => 'يحفظ في مكان جاف وبارد',
            'ntritional_values' => 'نشويات، ألياف، معادن',
            'additional_detils' => 'محصول من تربة مناسبة بجودة ممتازة',

            'product_weight' => 1.0,
            'quantity' => '500',
            'price' => 1200,
            'discount' => 0,
        ]);
    }
}
