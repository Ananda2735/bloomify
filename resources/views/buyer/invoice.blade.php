
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - Bloomify</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 25px 15px;
            font-family: Arial, sans-serif;
            background: #fff5f8;
            color: #49343d;
        }
        .container {
            max-width: 750px;
            margin: auto;
        }
        .invoice {
            background: white;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 5px 25px rgba(180, 100, 130, .10);
        }
        .header {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
            border-bottom: 2px solid #f5dce6;
            padding-bottom: 20px;
        }
        .brand h1 { color: #d66b91; margin: 0 0 8px; }
        .brand p, .muted { color: #8c7880; font-size: 13px; }
        .invoice-title { text-align: right; }
        .invoice-title h2 { margin: 0; color: #49343d; }
        .status {
            display: inline-block;
            background: #e7f8ed;
            color: #278650;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-top: 10px;
        }
        .section { margin-top: 25px; }
        .section h3 { color: #d66b91; font-size: 16px; }
        .info-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin: 12px 0;
            font-size: 14px;
        }
        .info-row span:first-child { color: #8c7880; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 13px;
        }
        th {
            background: #fff0f5;
            color: #a64f70;
            text-align: left;
        }
        th, td {
            padding: 13px 10px;
            border-bottom: 1px solid #f3e5eb;
        }
        .right { text-align: right; }
        .total-box {
            margin-top: 20px;
            padding: 18px;
            background: #fff0f5;
            border-radius: 12px;
        }
        .total-box .info-row:last-child {
            color: #d45f88;
            font-size: 19px;
            font-weight: bold;
        }
        .actions {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }
        .actions a, .actions button {
            flex: 1;
            padding: 13px;
            border: none;
            border-radius: 10px;
            text-align: center;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }
        .print { background: #d66b91; color: white; }
        .back { background: #fff0f5; color: #d66b91; }
        .footer {
            text-align: center;
            color: #a18c95;
            font-size: 12px;
            margin-top: 30px;
        }
        @media print {
            body { background: white; padding: 0; }
            .invoice { box-shadow: none; }
            .actions { display: none; }
        }
        @media(max-width: 500px) {
            .invoice { padding: 20px 15px; }
            .invoice-title { text-align: left; }
            table { font-size: 11px; }
            th, td { padding: 10px 5px; }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="invoice">
        <div class="header">
            <div class="brand">
                <h1>🌷 Bloomify</h1>
                <p>Bouquet Cantik untuk Setiap Momen</p>
            </div>
            <div class="invoice-title">
                <h2>INVOICE</h2>
                <div class="muted">{{ $order->order_number }}</div>
                <span class="status">
                    {{ $order->payment_status === 'lunas' ? 'LUNAS' : 'BELUM DIBAYAR' }}
                </span>
            </div>
        </div>

        <div class="section">
            <h3>Informasi Pesanan</h3>
            <div class="info-row">
                <span>Nomor Pesanan</span>
                <strong>{{ $order->order_number }}</strong>
            </div>
            <div class="info-row">
                <span>Nama Penerima</span>
                <strong>{{ $order->recipient_name }}</strong>
            </div>
            <div class="info-row">
                <span>Nomor Telepon</span>
                <strong>{{ $order->recipient_phone }}</strong>
            </div>
            <div class="info-row">
                <span>Alamat Pengiriman</span>
                <strong>{{ $order->shipping_address }}</strong>
            </div>
            <div class="info-row">
                <span>Metode Pembayaran</span>
                <strong>{{ $order->payment_method }}</strong>
            </div>
        </div>

        <div class="section">
            <h3>Rincian Produk</h3>
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th class="right">Jumlah</th>
                        <th class="right">Harga</th>
                        <th class="right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td>{{ $item->product->name ?? 'Produk Bloomify' }}</td>
                            <td class="right">{{ $item->quantity }}</td>
                            <td class="right">
                                Rp {{ number_format($item->price, 0, ',', '.') }}
                            </td>
                            <td class="right">
                                Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="total-box">
            <div class="info-row">
                <span>Subtotal Produk</span>
                <strong>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</strong>
            </div>
            <div class="info-row">
                <span>Ongkos Kirim</span>
                <strong>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</strong>
            </div>
            <div class="info-row">
                <span>Saldo Digunakan</span>
                <strong>Rp {{ number_format($order->saldo_used, 0, ',', '.') }}</strong>
            </div>
            <div class="info-row">
                <span>Total Pembayaran</span>
                <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
            </div>
        </div>

        <div class="footer">
            Terima kasih telah berbelanja di Bloomify 🌸<br>
            Invoice ini merupakan bukti transaksi dari sistem Bloomify.
        </div>
    </div>

    <div class="actions">
        <button class="print" onclick="window.print()">Cetak Invoice</button>
        <a href="{{ route('buyer.orders') }}" class="back">Kembali</a>
    </div>
</div>
</body>
</html>
