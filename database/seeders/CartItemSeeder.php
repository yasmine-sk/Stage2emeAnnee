<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\CartItem;

class CartItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();

        $products = [
            ['id' => 1, 'name' => 'Laptop Pro', 'price' => 1299, 'image' => 'https://via.placeholder.com/300?text=Laptop+Pro', 'quantity' => 1],
            ['id' => 2, 'name' => 'Wireless Headphones', 'price' => 199, 'image' => 'https://via.placeholder.com/300?text=Headphones', 'quantity' => 2],
            ['id' => 3, 'name' => 'USB-C Cable', 'price' => 29, 'image' => 'https://via.placeholder.com/300?text=USB-C+Cable', 'quantity' => 5],
            ['id' => 4, 'name' => '4K Monitor', 'price' => 499, 'image' => 'https://via.placeholder.com/300?text=4K+Monitor', 'quantity' => 1],
            ['id' => 5, 'name' => 'Mechanical Keyboard', 'price' => 149, 'image' => 'https://via.placeholder.com/300?text=Keyboard', 'quantity' => 1],
            ['id' => 6, 'name' => 'Portable SSD', 'price' => 89, 'image' => 'https://via.placeholder.com/300?text=Portable+SSD', 'quantity' => 3],
            ['id' => 7, 'name' => 'Mouse Pad', 'price' => 19, 'image' => 'https://via.placeholder.com/300?text=Mouse+Pad', 'quantity' => 2],
            ['id' => 8, 'name' => 'USB Hub', 'price' => 39, 'image' => 'https://via.placeholder.com/300?text=USB+Hub', 'quantity' => 1],
        ];

        // Add items to cart for each user
        foreach ($users as $user) {
            $cartItemCount = rand(1, 3);
            $selectedProducts = array_rand($products, $cartItemCount);
            
            foreach ((array)$selectedProducts as $productIndex) {
                CartItem::create([
                    'user_id' => $user->id,
                    'product_id' => $products[$productIndex]['id'],
                    'product_name' => $products[$productIndex]['name'],
                    'price' => $products[$productIndex]['price'],
                    'image' => $products[$productIndex]['image'],
                    'quantity' => $products[$productIndex]['quantity'],
                ]);
            }
        }
    }
}
