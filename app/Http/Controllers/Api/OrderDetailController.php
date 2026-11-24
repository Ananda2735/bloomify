<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OrderDetail;
use Illuminate\Http\Request;

class OrderDetailController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => OrderDetail::with(['order', 'product'])->latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'subtotal' => 'required|numeric|min:0',
        ]);

        $detail = OrderDetail::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Detail pesanan berhasil ditambahkan',
            'data' => $detail,
        ], 201);
    }

    public function show(OrderDetail $orderDetail)
    {
        return response()->json([
            'success' => true,
            'data' => $orderDetail->load(['order', 'product']),
        ]);
    }

    public function update(Request $request, OrderDetail $orderDetail)
    {
        $validated = $request->validate([
            'quantity' => 'sometimes|required|integer|min:1',
            'price' => 'sometimes|required|numeric|min:0',
            'subtotal' => 'sometimes|required|numeric|min:0',
        ]);

        $orderDetail->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Detail pesanan berhasil diperbarui',
            'data' => $orderDetail,
        ]);
    }

    public function destroy(OrderDetail $orderDetail)
    {
        $orderDetail->delete();

        return response()->json([
            'success' => true,
            'message' => 'Detail pesanan berhasil dihapus',
        ]);
    }
}