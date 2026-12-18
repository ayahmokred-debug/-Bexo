<?php

namespace Database\Seeders;

use App\Models\AgroProduct;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AgroProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AgroProduct::create([
            'type' => 'القمح',
            'description' => 'محصول من سهول زراعية خصبة بجودة عالية',
        ]);

        AgroProduct::create([
            'type' => 'الذرة',
            'description' => 'محصول من مزارع محلية معتنى بها بجودة ممتازة',
        ]);

        AgroProduct::create([
            'type' => 'البطاطس',
            'description' => 'محصول من تربة باردة ملائمة بجودة عالية',
        ]);

        AgroProduct::create([
            'type' => 'الطماطم',
            'description' => 'محصول من بيوت محمية نظيفة بجودة ممتازة',
        ]);

        AgroProduct::create([
            'type' => 'البصل',
            'description' => 'محصول من أراضٍ زراعية غنية بالمعادن بجودة عالية',
        ]);

        AgroProduct::create([
            'type' => 'الجزر',
            'description' => 'محصول من تربة رملية مناسبة بجودة ممتازة',
        ]);

        AgroProduct::create([
            'type' => 'الفلفل الحار',
            'description' => 'محصول من حقول مشمسة معتدلة بجودة عالية',
        ]);
    }
}
