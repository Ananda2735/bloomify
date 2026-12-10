<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Payment::with('order')->latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'payment_method' => 'required|string|max:100',
        ]);

        $order = Order::findOrFail($validated['order_id']);

        if ($order->payment()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan ini sudah memiliki data pembayaran.',
            ], 422);
        }

        $payment = Payment::create([
            'order_id' => $order->id,
            'payment_method' => $validated['payment_method'],
            'amount' => $order->total_amount,
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data pembayaran berhasil dibuat',
            'data' => $payment,
        ], 201);
    }

    public function show(Payment $payment)
    {
        return response()->json([
            'success' => true,
            'data' => $payment->load('order'),
        ]);
    }

    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,paid,failed,refunded',
            'transaction_reference' => 'nullable|string|max:255',
        ]);

        if ($validated['status'] === 'paid' && $payment->status !== 'paid') {
            $validated['paid_at'] = now();
        }

        $payment->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran berhasil diperbarui',
            'data' => $payment,
        ]);
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data pembayaran berhasil dihapus',
        ]);
    }
}