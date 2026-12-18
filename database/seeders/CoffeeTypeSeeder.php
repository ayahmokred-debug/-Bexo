<?php

namespace Database\Seeders;

use App\Models\CoffeeType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CoffeeTypeSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CoffeeType::create([
            'type' => 'أرابيكا',
            'description' => 'حبوب قهوة عالية الجودة',
        ]);

        CoffeeType::create([
            'type' => 'روبوستا',
            'description' => 'حبوب قهوة قوية النكهة',
        ]);

        CoffeeType::create([
            'type' => 'ليبيريكا',
            'description' => 'نوع قهوة نادر',
        ]);

        CoffeeType::create([
            'type' => 'إكسيلسا',
            'description' => 'قهوة ذات نكهة فريدة',
        ]);
    }
}
