<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $products = $this->products();

        if ($request->filled('category')) {
            $category = mb_strtolower($request->input('category'));
            $products = array_filter($products, fn ($product) => mb_strtolower($product['category_slug']) === $category || mb_strtolower($product['category']) === $category);
        }

        if ($request->filled('min_price')) {
            $minPrice = (int) $request->input('min_price');
            $products = array_filter($products, fn ($product) => $product['price'] >= $minPrice);
        }

        if ($request->filled('max_price')) {
            $maxPrice = (int) $request->input('max_price');
            $products = array_filter($products, fn ($product) => $product['price'] <= $maxPrice);
        }

        if ($request->filled('search')) {
            $search = mb_strtolower($request->input('search'));
            $products = array_filter($products, fn ($product) => str_contains(mb_strtolower($product['name']), $search));
        }

        if ($request->filled('sort')) {
            $sort = $request->input('sort');

            if ($sort === 'price_asc') {
                usort($products, fn ($a, $b) => $a['price'] <=> $b['price']);
            } elseif ($sort === 'price_desc') {
                usort($products, fn ($a, $b) => $b['price'] <=> $a['price']);
            }
        }

        return response()->json(array_values($products));
    }

    public function categories(): JsonResponse
    {
        return response()->json($this->categoriesList());
    }

    private function products(): array
    {
        return [
            [
                'id' => 1,
                'name' => 'iPhone 15 Pro',
                'price' => 14999,
                'category' => 'Telephones',
                'category_slug' => 'telephones',
                'image' => 'https://images.unsplash.com/photo-1695048133142-1a20484d2569?q=80&w=1000&auto=format&fit=crop',
            ],
            [
                'id' => 2,
                'name' => 'PC Gamer RGB',
                'price' => 18999,
                'category' => 'Gaming',
                'category_slug' => 'gaming',
                'image' => 'https://images.unsplash.com/photo-1587202372775-e229f172b9d7?q=80&w=1000&auto=format&fit=crop',
            ],
            [
                'id' => 3,
                'name' => 'Montre Luxe',
                'price' => 2999,
                'category' => 'Montres',
                'category_slug' => 'montres',
                'image' => 'https://images.unsplash.com/photo-1523170335258-f5ed11844a49?q=80&w=1000&auto=format&fit=crop',
            ],
            [
                'id' => 4,
                'name' => 'Casque Gaming',
                'price' => 899,
                'category' => 'Accessoires',
                'category_slug' => 'accessoires',
                'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?q=80&w=1000&auto=format&fit=crop',
            ],
            [
                'id' => 5,
                'name' => 'Chaussures Nike',
                'price' => 1299,
                'category' => 'Mode',
                'category_slug' => 'mode',
                'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=1000&auto=format&fit=crop',
            ],
            [
                'id' => 6,
                'name' => 'Sac Femme',
                'price' => 799,
                'category' => 'Mode',
                'category_slug' => 'mode',
                'image' => 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?q=80&w=1000&auto=format&fit=crop',
            ],
            [
                'id' => 7,
                'name' => 'Canapé Moderne',
                'price' => 599,
                'category' => 'Maison',
                'category_slug' => 'maison',
                'image' => 'https://images.unsplash.com/photo-1494526585095-c41746248156?q=80&w=1000&auto=format&fit=crop',
            ],
            [
                'id' => 8,
                'name' => 'Palette Maquillage',
                'price' => 499,
                'category' => 'Beaute',
                'category_slug' => 'beaute',
                'image' => 'https://images.unsplash.com/photo-1512436991641-6745cdb1723f?q=80&w=1000&auto=format&fit=crop',
            ],
            [
                'id' => 9,
                'name' => 'Ordinateur Portable',
                'price' => 10999,
                'category' => 'Ordinateurs',
                'category_slug' => 'ordinateurs',
                'image' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?q=80&w=1000&auto=format&fit=crop',
            ],
        ];
    }

    private function categoriesList(): array
    {
        $categories = [
            'telephones' => [
                'id' => 'telephones',
                'name' => 'Telephones',
                'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?q=80&w=1000&auto=format&fit=crop',
                'products_count' => 0,
            ],
            'ordinateurs' => [
                'id' => 'ordinateurs',
                'name' => 'Ordinateurs',
                'image' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?q=80&w=1000&auto=format&fit=crop',
                'products_count' => 0,
            ],
            'montres' => [
                'id' => 'montres',
                'name' => 'Montres',
                'image' => 'https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?q=80&w=1000&auto=format&fit=crop',
                'products_count' => 0,
            ],
            'accessoires' => [
                'id' => 'accessoires',
                'name' => 'Accessoires',
                'image' => 'https://images.unsplash.com/photo-1512436991641-6745cdb1723f?q=80&w=1000&auto=format&fit=crop',
                'products_count' => 0,
            ],
            'gaming' => [
                'id' => 'gaming',
                'name' => 'Gaming',
                'image' => 'https://images.unsplash.com/photo-1511512578047-dfb367046420?q=80&w=1000&auto=format&fit=crop',
                'products_count' => 0,
            ],
            'mode' => [
                'id' => 'mode',
                'name' => 'Mode',
                'image' => 'https://images.unsplash.com/photo-1521334884684-d80222895322?q=80&w=1000&auto=format&fit=crop',
                'products_count' => 0,
            ],
            'maison' => [
                'id' => 'maison',
                'name' => 'Maison',
                'image' => 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?q=80&w=1000&auto=format&fit=crop',
                'products_count' => 0,
            ],
            'beaute' => [
                'id' => 'beaute',
                'name' => 'Beaute',
                'image' => 'https://images.unsplash.com/photo-1512418490979-92798cec2f2f?q=80&w=1000&auto=format&fit=crop',
                'products_count' => 0,
            ],
        ];

        foreach ($this->products() as $product) {
            $slug = $product['category_slug'];
            if (isset($categories[$slug])) {
                $categories[$slug]['products_count']++;
            }
        }

        return array_values($categories);
    }
}
