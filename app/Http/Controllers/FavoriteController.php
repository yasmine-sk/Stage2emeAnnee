<?php

namespace App\Http\Controllers;

use App\Models\FavoriteItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        $items = FavoriteItem::where('user_id', $validated['user_id'])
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
        ]);

        $item = FavoriteItem::updateOrCreate(
            [
                'user_id' => $validated['user_id'],
                'product_id' => $validated['product_id'],
            ],
            $validated
        );

        return response()->json($item, 201);
    }

    public function destroy(Request $request, int $productId): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        FavoriteItem::where('user_id', $validated['user_id'])
            ->where('product_id', $productId)
            ->delete();

        return response()->json(['message' => 'Favori supprime']);
    }
}
