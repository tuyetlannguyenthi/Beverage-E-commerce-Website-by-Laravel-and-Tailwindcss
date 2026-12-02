<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'category_id' => 1,
            'brand_id' => 1,
            'name' => $this->faker->words(3, true),
            'slug' => $this->faker->slug(),
            'content' => 'Năng lượng: 120 kcal',
            'description' => $this->faker->sentence(),
            'price_buy' => 10000,
            'price_sale' => 12000,
            'qty' => 10,
            'thumbnail' => 'default.png',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 1,
        ];
    }
}
