<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $coffee = Category::where('slug', 'signature-coffee')->first()->id;
        $nonCoffee = Category::where('slug', 'non-coffee')->first()->id;
        $snack = Category::where('slug', 'snack')->first()->id;

        $menus = [
            ['category_id' => $coffee, 'name' => 'Kopi Susu Aren', 'description' => 'Espresso arabika dengan susu segar dan gula aren lokal.', 'price' => 22000, 'stock' => 40],
            ['category_id' => $coffee, 'name' => 'Es Kopi Americano', 'description' => 'Double shot espresso dingin yang segar dan ringan.', 'price' => 18000, 'stock' => 25],
            ['category_id' => $nonCoffee, 'name' => 'Matcha Latte', 'description' => 'Bubuk matcha Jepang premium dipadu susu creamy.', 'price' => 25000, 'stock' => 3],
            ['category_id' => $nonCoffee, 'name' => 'Cokelat Panas', 'description' => 'Dark cocoa hangat dengan rasa manis seimbang.', 'price' => 23000, 'stock' => 9],
            ['category_id' => $snack, 'name' => 'Croissant Butter', 'description' => 'Pastry renyah berlapis mentega hangat setiap pagi.', 'price' => 20000, 'stock' => 12],
            ['category_id' => $snack, 'name' => 'Donat Gula', 'description' => 'Donat kampung empuk bertabur gula halus.', 'price' => 12000, 'stock' => 0],
        ];

        foreach ($menus as $m) {
            Menu::firstOrCreate(['name' => $m['name']], $m);
        }

        // Tambah 4 menu dummy lewat Factory (Modul 14)
        Menu::factory()->count(4)->create();
    }
}
