<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Signature Coffee', 'slug' => 'signature-coffee', 'description' => 'Racikan kopi khas kedai'],
            ['name' => 'Non-Coffee', 'slug' => 'non-coffee', 'description' => 'Minuman tanpa kopi'],
            ['name' => 'Snack', 'slug' => 'snack', 'description' => 'Teman minum kopi'],
        ];

        foreach ($items as $item) {
            Category::updateOrCreate(['slug' => $item['slug']], $item);
        }
    }
}
