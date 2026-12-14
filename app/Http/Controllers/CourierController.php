<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourierController extends Controller
{
    public function dashboard()
    {
        $deliveries = Order::with(['buyer', 'items.product'])
            ->whereIn('status', ['Diantar', 'Dalam Perjalanan', 'Selesai'])
            ->where(function ($q) {
                $q->where('courier_id', Auth::id())
                  ->orWhereNull('courier_id');
            })
            ->latest()
            ->get();

        return view('courier.dashboard', compact('deliveries'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', 'in:Dalam Perjalanan,Selesai'],
            'delivery_proof' => ['nullable', 'image', 'max:4096'],
        ]);

        $updateData = [
            'status' => $data['status'],
            'courier_id' => Auth::id(),
        ];

        if ($request->hasFile('delivery_proof')) {
            $file = $request->file('delivery_proof');
            $filename = 'proof-' . $order->order_number . '-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/proofs'), $filename);
            $updateData['delivery_proof'] = 'uploads/proofs/' . $filename;
        }

        if ($data['status'] === 'Selesai') {
            $updateData['payment_status'] = 'lunas';
        }

        $order->update($updateData);

        return back()->with('success', 'Status pengiriman ' . $order->order_number . ' diperbarui menjadi ' . $data['status'] . '.');
    }
}
