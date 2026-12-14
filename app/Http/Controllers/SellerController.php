<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SellerController extends Controller
{
    public function dashboard()
    {
        $products = Product::where('seller_id', Auth::id())->latest()->get();
        $orders = Order::with(['buyer', 'items.product'])->latest()->get();
        $couriers = User::where('role', 'kurir')->get();

        return view('seller.dashboard', compact('products', 'orders', 'couriers'));
    }

    public function storeProduct(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:1000'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'url'],
        ]);

        Product::create([
            'seller_id' => Auth::id(),
            'name' => $data['name'],
            'slug' => Str::slug($data['name']) . '-' . Str::random(4),
            'category' => $data['category'],
            'price' => $data['price'],
            'stock' => $data['stock'],
            'description' => $data['description'],
            'image' => $data['image'] ?: 'https://images.unsplash.com/photo-1561181286-d3fee7d55364?auto=format&fit=crop&w=800&q=80',
            'wrapping_colors' => ['Blush Pink', 'Lavender Mist', 'Cream Silk', 'Burgundy Velvet'],
            'bouquet_types' => ['Regular', 'Deluxe (+Rp 50rb)', 'Luxury (+Rp 120rb)'],
            'is_active' => true,
        ]);

        return back()->with('success', 'Produk buket berhasil ditambahkan!');
    }

    public function updateStock(Request $request, Product $product)
    {
        $request->validate(['stock' => ['required', 'integer', 'min:0']]);
        $product->update(['stock' => $request->stock]);

        return back()->with('success', 'Stok produk diperbarui.');
    }

    public function updateImage(Request $request, Product $product)
    {
        $request->validate(['image' => ['required', 'url']]);
        $product->update(['image' => $request->image]);

        return back()->with('success', 'Gambar buket berhasil diperbarui.');
    }

    public function destroyProduct(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Produk berhasil dihapus.');
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', 'in:Diproses,Dipacking,Diantar,Dibatalkan'],
            'courier_id' => ['nullable', 'exists:users,id'],
        ]);

        $order->update([
            'status' => $data['status'],
            'courier_id' => $data['courier_id'] ?? $order->courier_id,
        ]);

        return back()->with('success', 'Status pesanan ' . $order->order_number . ' diperbarui menjadi ' . $data['status'] . '.');
    }
}
