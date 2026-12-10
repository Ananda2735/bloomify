<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Delivery;
use Illuminate\Http\Request;

class DeliveryController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Delivery::with(['order', 'courier'])->latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id|unique:deliveries,order_id',
            'courier_id' => 'nullable|exists:users,id',
            'courier_name' => 'nullable|string|max:255',
            'courier_phone' => 'nullable|string|max:20',
            'status' => 'sometimes|in:waiting,assigned,picked_up,on_delivery,delivered,failed',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        $delivery = Delivery::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data pengiriman berhasil dibuat',
            'data' => $delivery,
        ], 201);
    }

    public function show(Delivery $delivery)
    {
        return response()->json([
            'success' => true,
            'data' => $delivery->load(['order', 'courier']),
        ]);
    }

    public function update(Request $request, Delivery $delivery)
    {
        $validated = $request->validate([
            'courier_id' => 'nullable|exists:users,id',
            'courier_name' => 'nullable|string|max:255',
            'courier_phone' => 'nullable|string|max:20',
            'status' => 'sometimes|in:waiting,assigned,picked_up,on_delivery,delivered,failed',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        if (isset($validated['status']) && $validated['status'] === 'picked_up') {
            $validated['shipped_at'] = now();
        }

        if (isset($validated['status']) && $validated['status'] === 'delivered') {
            $validated['delivered_at'] = now();
        }

        $delivery->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data pengiriman berhasil diperbarui',
            'data' => $delivery,
        ]);
    }

    public function destroy(Delivery $delivery)
    {
        $delivery->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data pengiriman berhasil dihapus',
        ]);
    }
}