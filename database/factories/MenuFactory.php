<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class MenuFactory extends Factory
{
    public function definition(): array
    {
        $minuman = [
            'Es Kopi Pandan', 'Caramel Macchiato', 'Vanilla Latte',
            'Kopi Tubruk Gula', 'Es Kopi Susu Regal', 'Teh Tarik Lokal',
            'Lemon Tea Dingin', 'Roti Bakar Cokelat', 'Pisang Goreng Keju',
        ];

        return [
            'category_id' => Category::inRandomOrder()->value('id') ?? Category::factory(),
            'name' => fake()->unique()->randomElement($minuman),
            'description' => fake()->sentence(8),
            'price' => fake()->randomElement([15000, 18000, 20000, 22000, 25000, 28000]),
            'stock' => fake()->numberBetween(0, 40),
            'original_filename' => null,
            'encrypted_filename' => null,
        ];
    }
}
