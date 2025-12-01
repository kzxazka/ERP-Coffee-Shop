<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Kopi ' . fake()->words(2, true),
            'slug' => fake()->slug(),
            'description' => fake()->paragraph(),
            'price' => fake()->numberBetween(15000, 50000),
            'image' => null,
            'category' => fake()->randomElement(['coffee', 'non-coffee', 'pastry']),
            'is_active' => true,
        ];
    }
}