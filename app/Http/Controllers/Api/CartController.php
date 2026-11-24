<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $cart = Cart::firstOrCreate([
            'user_id' => $request->user_id,
        ]);

        return response()->json([
            'success' => true,
            'data' => $cart->load('cartItems.product'),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        if ($product->status !== 'active' || $product->stock < $validated['quantity']) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak aktif atau stok tidak mencukupi.',
            ], 422);
        }

        $cart = Cart::firstOrCreate([
            'user_id' => $validated['user_id'],
        ]);

        $item = $cart->cartItems()
            ->where('product_id', $product->id)
            ->first();

        $newQuantity = ($item ? $item->quantity : 0) + $validated['quantity'];

        if ($newQuantity > $product->stock) {
            return response()->json([
                'success' => false,
                'message' => 'Jumlah produk melebihi stok tersedia.',
            ], 422);
        }

        if ($item) {
            $item->update([
                'quantity' => $newQuantity,
            ]);
        } else {
            $item = $cart->cartItems()->create([
                'product_id' => $product->id,
                'quantity' => $validated['quantity'],
                'price' => $product->price,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan ke keranjang.',
            'data' => $item->load('product'),
        ], 201);
    }

    public function show(Cart $cart)
    {
        return response()->json([
            'success' => true,
            'data' => $cart->load('cartItems.product'),
        ]);
    }

    public function update(Request $request, CartItem $cart)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $product = $cart->product;

        if ($product->stock < $validated['quantity']) {
            return response()->json([
                'success' => false,
                'message' => 'Jumlah melebihi stok tersedia.',
            ], 422);
        }

        $cart->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Keranjang berhasil diperbarui.',
            'data' => $cart->load('product'),
        ]);
    }

    public function destroy(CartItem $cart)
    {
        $cart->delete();

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dihapus dari keranjang.',
        ]);
    }
}