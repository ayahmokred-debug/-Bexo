<?php

namespace Database\Seeders;

use App\Models\HoneyType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HoneyTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        HoneyType::create([
            'type' => 'عسل السدر',
            'description' => 'عسل فاخر ذو نكهة قوية وفوائد عالية',
        ]);

        HoneyType::create([
            'type' => 'عسل السمر',
            'description' => 'عسل داكن بطعم غني ومناسب للطاقة',
        ]);

        HoneyType::create([
            'type' => 'عسل الزهور',
            'description' => 'عسل متعدد المصادر بنكهة خفيفة',
        ]);

        HoneyType::create([
            'type' => 'عسل المانوكا',
            'description' => 'عسل علاجي عالي الجودة من الأشجار النيوزيلندية',
        ]);

        HoneyType::create([
            'type' => 'عسل الكينا',
            'description' => 'عسل ذو رائحة مميزة وفوائد تنفسية',
        ]);
    }
}
