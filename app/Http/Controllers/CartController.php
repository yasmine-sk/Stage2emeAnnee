<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        $items = CartItem::where('user_id', $validated['user_id'])
            ->latest()
            ->get();

        return response()->json($items);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'product_id' => ['required', 'integer'],
            'product_name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:0'],
            'image' => ['required', 'string'],
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $item = CartItem::firstOrNew([
            'user_id' => $validated['user_id'],
            'product_id' => $validated['product_id'],
        ]);

        $item->fill([
            'product_name' => $validated['product_name'],
            'price' => $validated['price'],
            'image' => $validated['image'],
        ]);
        $item->quantity = ($item->exists ? $item->quantity : 0) + ($validated['quantity'] ?? 1);
        $item->save();

        return response()->json($item, 201);
    }

    public function update(Request $request, int $productId): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $item = CartItem::where('user_id', $validated['user_id'])
            ->where('product_id', $productId)
            ->firstOrFail();

        $item->quantity = $validated['quantity'];
        $item->save();

        return response()->json($item);
    }

    public function destroy(Request $request, int $productId): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        CartItem::where('user_id', $validated['user_id'])
            ->where('product_id', $productId)
            ->delete();

        return response()->json(['message' => 'Produit supprime du panier']);
    }
}
