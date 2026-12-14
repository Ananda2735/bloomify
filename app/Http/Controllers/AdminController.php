<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $period = $request->get('period', 'bulan'); // hari, minggu, bulan, tahun
        $query = Order::with(['buyer', 'items.product'])->where('status', '!=', 'Dibatalkan');

        $now = Carbon::now();
        match ($period) {
            'hari' => $query->whereDate('created_at', $now->toDateString()),
            'minggu' => $query->whereBetween('created_at', [$now->copy()->startOfWeek(), $now->copy()->endOfWeek()]),
            'tahun' => $query->whereYear('created_at', $now->year),
            default => $query->whereMonth('created_at', $now->month)->whereYear('created_at', $now->year),
        };

        $filteredOrders = $query->latest()->get();
        $totalRevenue = $filteredOrders->sum(fn ($o) => $o->subtotal + $o->shipping_cost);
        $allTimeRevenue = Order::where('status', '!=', 'Dibatalkan')->get()->sum(fn ($o) => $o->subtotal + $o->shipping_cost);
        $withdrawnTotal = (float) cache()->get('admin_withdrawn_total', 0);
        $sisaSaldo = max(0, $allTimeRevenue - $withdrawnTotal);
        $totalOrders = $filteredOrders->count();
        $totalProducts = Product::count();
        $allOrders = Order::with(['buyer', 'courier', 'items.product'])->latest()->get();
        $products = Product::with('seller')->latest()->get();
        $couriers = User::where('role', 'kurir')->get();

        return view('admin.dashboard', compact(
            'period',
            'filteredOrders',
            'totalRevenue',
            'sisaSaldo',
            'totalOrders',
            'totalProducts',
            'allOrders',
            'products',
            'couriers'
        ));
    }

    public function exportExcel(Request $request)
    {
        $period = $request->get('period', 'bulan');
        $query = Order::with(['buyer', 'items.product'])->where('status', '!=', 'Dibatalkan');

        $now = Carbon::now();
        match ($period) {
            'hari' => $query->whereDate('created_at', $now->toDateString()),
            'minggu' => $query->whereBetween('created_at', [$now->copy()->startOfWeek(), $now->copy()->endOfWeek()]),
            'tahun' => $query->whereYear('created_at', $now->year),
            default => $query->whereMonth('created_at', $now->month)->whereYear('created_at', $now->year),
        };

        $orders = $query->latest()->get();
        $filename = 'laporan-penjualan-bloomify-' . $period . '-' . date('Ymd') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($orders) {
            $file = fopen('php://output', 'w');
            // UTF-8 BOM agar terbaca rapi di Microsoft Excel
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($file, [
                'No. Pesanan', 'Tanggal', 'Pembeli', 'Penerima', 'Produk',
                'Subtotal (Rp)', 'Ongkir (Rp)', 'Total Bayar (Rp)',
                'Metode Pembayaran', 'Status Pembayaran', 'Status Pesanan'
            ]);

            foreach ($orders as $order) {
                $productNames = $order->items->map(fn ($i) => $i->product->name . ' (x' . $i->quantity . ')')->implode(', ');
                fputcsv($file, [
                    $order->order_number,
                    $order->created_at->format('d-m-Y H:i'),
                    $order->buyer->name ?? '-',
                    $order->recipient_name,
                    $productNames,
                    $order->subtotal,
                    $order->shipping_cost,
                    $order->total_amount,
                    $order->payment_method,
                    $order->payment_status,
                    $order->status,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function withdraw(Request $request)
    {
        $request->merge([
            'amount' => str_replace(['.', ','], '', (string) $request->amount),
        ]);

        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'bank_name' => ['required', 'string', 'max:100'],
            'account_number' => ['required', 'string', 'max:50'],
        ]);

        $allTimeRevenue = Order::where('status', '!=', 'Dibatalkan')
            ->get()
            ->sum(fn ($o) => $o->subtotal + $o->shipping_cost);
        $withdrawnTotal = (float) cache()->get('admin_withdrawn_total', 0);
        $sisaSaldo = max(0, $allTimeRevenue - $withdrawnTotal);

        if ((float) $data['amount'] > $sisaSaldo) {
            return back()->with('error', 'Jumlah penarikan (Rp ' . number_format($data['amount'], 0, ',', '.') . ') tidak boleh melebihi sisa saldo (Rp ' . number_format($sisaSaldo, 0, ',', '.') . ').');
        }

        cache()->forever('admin_withdrawn_total', $withdrawnTotal + (float) $data['amount']);

        return back()->with('success', 'Penarikan saldo pendapatan sebesar Rp ' . number_format($data['amount'], 0, ',', '.') . ' ke ' . $data['bank_name'] . ' (' . $data['account_number'] . ') berhasil diproses!');
    }

    /**
     * Tambah akun kurir baru oleh Admin.
     */
    public function storeCourier(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        \App\Models\User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => \Illuminate\Support\Facades\Hash::make($data['password']),
            'role' => 'kurir',
            'phone' => $data['phone'],
            'address' => $data['address'] ?? 'Pool Kurir Bloomify',
        ]);

        return back()->with('success', 'Akun kurir "' . $data['name'] . '" berhasil dibuat dan siap digunakan untuk login!');
    }
}
