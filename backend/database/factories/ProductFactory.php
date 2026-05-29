<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        $categories = ['Keyboard', 'Earphones', 'Charger', 'Deskmat'];
        return [

            //
            'name' => $this->faker->randomElement(['OrangeQuest', 'NeonLink', 'Volthub']) . $this->faker->word(),
            'description' => $this->faker->sentence(),
            'price' => $this->faker->randomFloat(2, 150, 5000),
            'stock_quantity' => $this->faker->numberBetween(5, 60),
            'category' => $this->faker->randomElement($categories),
            'image_url' => 'https://picsum.photos/400/400', // A safe placeholder for the image ahehe

        ];
    }
}
