<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index($userId)
    {
        $wishlist = Wishlist::with('product.category')
            ->where('user_id', $userId)
            ->get()
            ->map(function ($item) {
                if ($item->product && $item->product->image) {
                    $item->product->image = asset('storage/' . $item->product->image);
                }
                return $item;
            });

        return response()->json($wishlist);
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
        ]);

        $wishlist = Wishlist::firstOrCreate([
            'user_id' => $request->user_id,
            'product_id' => $request->product_id,
        ]);

        return response()->json([
            'message' => 'Added to wishlist',
            'wishlist' => $wishlist
        ], 201);
    }

    public function destroy(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
        ]);

        Wishlist::where('user_id', $request->user_id)
            ->where('product_id', $request->product_id)
            ->delete();

        return response()->json([
            'message' => 'Removed from wishlist'
        ]);
    }
}