<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ProductTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
    public function test_product_can_be_created()
    {
        $response = $this->postJson('/api/products', [
            'name' => 'عسل ',
            'honey_type' => '2',
            'product_seller' => '1',
            'certificates' => 'jfkdjlk',
            'tests' => 'hjfd',
            'production_date' => '01/2/2023',
            'expiry_date' => '01/10/2025',
            'benefits' => 'ابينانتت',
            'warnings' => 'تبيتنتتين',
            'ntritional_values'=>'kjfkdj',
            'product_weight'=>'50',
            'price' => 2500,
            'quantity' => 10
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('products', ['name' => 'عسل سدر']);
    }
}
