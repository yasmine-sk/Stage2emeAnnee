<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\FavoriteItem;

class FavoriteItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();

        $products = [
            ['id' => 1, 'name' => 'Laptop Pro', 'price' => 1299, 'image' => 'https://via.placeholder.com/300?text=Laptop+Pro'],
            ['id' => 2, 'name' => 'Wireless Headphones', 'price' => 199, 'image' => 'https://via.placeholder.com/300?text=Headphones'],
            ['id' => 3, 'name' => 'USB-C Cable', 'price' => 29, 'image' => 'https://via.placeholder.com/300?text=USB-C+Cable'],
            ['id' => 4, 'name' => '4K Monitor', 'price' => 499, 'image' => 'https://via.placeholder.com/300?text=4K+Monitor'],
            ['id' => 5, 'name' => 'Mechanical Keyboard', 'price' => 149, 'image' => 'https://via.placeholder.com/300?text=Keyboard'],
            ['id' => 6, 'name' => 'Portable SSD', 'price' => 89, 'image' => 'https://via.placeholder.com/300?text=Portable+SSD'],
            ['id' => 7, 'name' => 'Mouse Pad', 'price' => 19, 'image' => 'https://via.placeholder.com/300?text=Mouse+Pad'],
            ['id' => 8, 'name' => 'USB Hub', 'price' => 39, 'image' => 'https://via.placeholder.com/300?text=USB+Hub'],
        ];

        // Assign favorites to users
        foreach ($users as $index => $user) {
            $favoriteCount = rand(2, 4);
            $selectedProducts = array_rand($products, $favoriteCount);
            
            foreach ((array)$selectedProducts as $productIndex) {
                FavoriteItem::create([
                    'user_id' => $user->id,
                    'product_id' => $products[$productIndex]['id'],
                    'product_name' => $products[$productIndex]['name'],
                    'price' => $products[$productIndex]['price'],
                    'image' => $products[$productIndex]['image'],
                ]);
            }
        }
    }
}
