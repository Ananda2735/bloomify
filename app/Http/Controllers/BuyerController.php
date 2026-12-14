<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BuyerController extends Controller
{
    // Lokasi Toko Bloomify (Jl. Senopati No. 88, Jakarta Selatan)
    private const STORE_LAT = -6.229728;
    private const STORE_LNG = 106.809545;

    public function catalog(Request $request)
    {
        $query = Product::where('is_active', true)->where('stock', '>', 0);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $products = $query->latest()->get();
        $categories = Product::where('is_active', true)->distinct()->pluck('category');

        return view('buyer.catalog', compact('products', 'categories'));
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $product = Product::findOrFail($request->product_id);
        $quantity = min((int) $request->quantity, $product->stock);

        if ($quantity < 1) {
            return back()->with('error', 'Stok produk sedang habis.');
        }

        $user = Auth::user();
        $distanceKm = $this->calculateDistance(
            self::STORE_LAT,
            self::STORE_LNG,
            $user->latitude ?? -6.245000,
            $user->longitude ?? 106.820000
        );
        $shippingCost = $this->calculateShippingCost($distanceKm);

        return view('buyer.checkout', compact('product', 'quantity', 'user', 'distanceKm', 'shippingCost'));
    }

    public function placeOrder(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'wrapping_color' => ['required', 'string'],
            'bouquet_type' => ['required', 'string'],
            'recipient_name' => ['required', 'string', 'max:255'],
            'recipient_phone' => ['required', 'string', 'max:20'],
            'shipping_address' => ['required', 'string'],
            'distance_km' => ['required', 'numeric', 'min:0.1'],
            'payment_method' => ['required', 'in:COD,Transfer Bank,E-Wallet'],
            'use_saldo' => ['nullable', 'boolean'],
            'use_koin' => ['nullable', 'boolean'],
            'voucher_code' => ['nullable', 'string'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        return DB::transaction(function () use ($data) {
            $product = Product::lockForUpdate()->findOrFail($data['product_id']);
            $user = Auth::user();

            if ($product->stock < $data['quantity']) {
                return back()->with('error', 'Stok tidak mencukupi.');
            }

            $extraTypePrice = 0;
            if (str_contains($data['bouquet_type'], 'Deluxe')) {
                $extraTypePrice = 50000;
            } elseif (str_contains($data['bouquet_type'], 'Luxury')) {
                $extraTypePrice = 120000;
            }

            $unitPrice = $product->price + $extraTypePrice;
            $subtotal = $unitPrice * $data['quantity'];
            $shippingCost = $this->calculateShippingCost((float) $data['distance_km']);

            // Terapkan Voucher Harian (3 Voucher/hari)
            $voucherDiscount = 0;
            $voucherCode = $data['voucher_code'] ?? '';
            if ($voucherCode === 'GRATIS_ONGKIR') {
                $voucherDiscount = $shippingCost;
            } elseif ($voucherCode === 'POTONGAN_ONGKIR_5') {
                $voucherDiscount = round($shippingCost * 0.05);
            } elseif ($voucherCode === 'DISKON_BUKET_10') {
                $voucherDiscount = round($subtotal * 0.10);
            }

            $grossTotal = max(0, ($subtotal + $shippingCost) - $voucherDiscount);

            $koinUsed = 0;
            if (!empty($data['use_koin']) && $user->koin > 0) {
                $koinUsed = min($user->koin, (int) floor($grossTotal));
            }

            $remaining = $grossTotal - $koinUsed;
            $saldoUsed = 0;
            if (!empty($data['use_saldo']) && $user->saldo > 0 && $remaining > 0) {
                $saldoUsed = min((float) $user->saldo, $remaining);
            }

            $finalTotal = max(0, $remaining - $saldoUsed);

            // Kurangi stok, saldo, dan koin, lalu beri bonus koin checkout
            $product->decrement('stock', $data['quantity']);
            $user->decrement('koin', $koinUsed);
            $user->decrement('saldo', $saldoUsed);
            $user->increment('koin', 100);

            $isDigitalPending = $finalTotal > 0 && in_array($data['payment_method'], ['Transfer Bank', 'E-Wallet'], true);
            $paymentStatus = $isDigitalPending || $data['payment_method'] === 'COD' ? 'belum_dibayar' : 'lunas';
            $initialStatus = $isDigitalPending ? 'Menunggu Pembayaran' : 'Menunggu Konfirmasi';

            $order = Order::create([
                'order_number' => 'BLM-' . strtoupper(Str::random(8)),
                'buyer_id' => $user->id,
                'recipient_name' => $data['recipient_name'],
                'recipient_phone' => $data['recipient_phone'],
                'shipping_address' => $data['shipping_address'],
                'latitude' => $user->latitude ?? -6.245000,
                'longitude' => $user->longitude ?? 106.820000,
                'distance_km' => $data['distance_km'],
                'shipping_cost' => $shippingCost,
                'subtotal' => $subtotal,
                'saldo_used' => $saldoUsed,
                'koin_used' => $koinUsed,
                'total_amount' => $finalTotal,
                'payment_method' => $data['payment_method'],
                'payment_status' => $paymentStatus,
                'status' => $initialStatus,
                'notes' => $data['notes'] ?? null,
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $data['quantity'],
                'price' => $unitPrice,
                'wrapping_color' => $data['wrapping_color'],
                'bouquet_type' => $data['bouquet_type'],
            ]);

            // Admin otomatis mengirim chat ucapan terima kasih ke pembeli
            $admin = User::where('role', 'admin')->first();
            if ($admin) {
                Message::create([
                    'sender_id' => $admin->id,
                    'receiver_id' => $user->id,
                    'message' => 'Terima kasih ' . $data['recipient_name'] . ' telah berbelanja di Bloomify! Pesanan ' . $order->order_number . ' (' . $product->name . ') telah kami terima. 🌸',
                ]);
            }

            return redirect()->route('buyer.orders')->with('success', 'Pesanan ' . $order->order_number . ' berhasil dibuat!');
        });
    }

    public function orders()
    {
        $orders = Order::with(['items.product', 'review'])
            ->where('buyer_id', Auth::id())
            ->latest()
            ->get();

        return view('buyer.orders', compact('orders'));
    }

    public function confirmPayment(Order $order)
    {
        if ($order->buyer_id !== Auth::id()) {
            abort(403);
        }

        if ($order->status !== 'Menunggu Pembayaran') {
            return back()->with('error', 'Pesanan ini tidak menunggu pembayaran.');
        }

        $order->update([
            'payment_status' => 'lunas',
            'status' => 'Menunggu Konfirmasi',
        ]);

        return back()->with('success', 'Pembayaran berhasil dikonfirmasi! Pesanan ' . $order->order_number . ' kini siap diproses oleh penjual.');
    }

    public function cancelOrder(Request $request, Order $order)
    {
        if ($order->buyer_id !== Auth::id()) {
            abort(403);
        }

        if (!in_array($order->status, ['Menunggu Pembayaran', 'Menunggu Konfirmasi', 'Diproses'])) {
            return back()->with('error', 'Pesanan yang sudah dipacking/diantar tidak dapat dibatalkan.');
        }

        $request->validate([
            'cancellation_reason' => ['required', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($request, $order) {
            foreach ($order->items as $item) {
                $item->product->increment('stock', $item->quantity);
            }

            $buyer = $order->buyer;
            if ($order->saldo_used > 0) {
                $buyer->increment('saldo', $order->saldo_used);
            }
            if ($order->koin_used > 0) {
                $buyer->increment('koin', $order->koin_used);
            }

            $order->update([
                'status' => 'Dibatalkan',
                'cancellation_reason' => $request->cancellation_reason,
            ]);
        });

        return back()->with('success', 'Pesanan berhasil dibatalkan. Stok, saldo, dan koin telah dikembalikan.');
    }

    public function storeReview(Request $request, Order $order)
    {
        if ($order->buyer_id !== Auth::id() || $order->status !== 'Selesai') {
            abort(403);
        }

        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        Review::updateOrCreate(
            ['order_id' => $order->id],
            [
                'user_id' => Auth::id(),
                'rating' => $data['rating'],
                'comment' => $data['comment'],
            ]
        );

        Auth::user()->increment('koin', 500);

        return back()->with('success', 'Terima kasih atas ulasannya! Anda mendapatkan bonus +500 Koin.');
    }

    public function topup()
    {
        return view('buyer.topup');
    }

    public function storeTopup(Request $request)
    {
        $request->merge([
            'amount' => str_replace(['.', ','], '', (string) $request->amount),
        ]);

        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:10000'],
            'method' => ['required', 'in:Alfamart,Indomaret,Transfer Bank,E-Wallet'],
        ]);

        Auth::user()->increment('saldo', (float) $data['amount']);

        return redirect()->route('buyer.topup')->with(
            'success',
            'Top Up Saldo sebesar Rp ' . number_format($data['amount'], 0, ',', '.') . ' melalui ' . $data['method'] . ' berhasil ditambahkan ke dompet Anda!'
        );
    }

    private function calculateDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return round(max(1.0, $earthRadius * $c), 2);
    }

    private function calculateShippingCost(float $distanceKm): float
    {
        return 5000 + (ceil($distanceKm) * 3000);
    }
}
