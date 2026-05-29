<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductApiTest extends TestCase{

    use RefreshDatabase;

    
    public function test_can_fetch_all_active_products(): void{
        Product::factory()->create(['name' => 'Mechanical Keyboard']);
        Product::factory()->create(['name' => 'Type-C Cable' ]);

        $archived = Product::factory()->create(['name' => 'Old Earphones']);
        $archived->delete();

        $response = $this->getJson('/api/products');

        $response->assertStatus(200)
            ->assertJsonCount(2, 'data')
            ->assertJsonFragment(['name' => 'Mechanical Keyboard']);

    }


    public function test_validation_guards_against_invalid_prices(): void{

        $response = $this->postJson('/api/products', 
            [
                'name' => 'Premium Deskmat',
                'price' =>  -150.00,
                'stock_quantity' => 10,
                'category' => 'Deskmat',
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['price']);

        $this->assertDatabaseCount('products', 0);

    }


}


// test('example', function () {
//     $response = $this->get('/');

//     $response->assertStatus(200);
// });



