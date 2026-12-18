<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran QRIS - Bloomify</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #fff5f8;
            color: #49343d;
        }
        .container {
            max-width: 650px;
            margin: 40px auto;
            padding: 25px;
        }
        .card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 5px 25px rgba(180, 100, 130, .10);
        }
        .header { text-align: center; }
        .header h1 { color: #d66b91; margin-bottom: 8px; }
        .header p { color: #8c7880; }
        .amount {
            text-align: center;
            background: #fff0f5;
            padding: 20px;
            border-radius: 15px;
            margin: 25px 0;
        }
        .amount small { color: #8c7880; }
        .amount h2 { color: #d45f88; margin: 10px 0 0; }
        .demo-qr {
            width: 210px;
            height: 210px;
            margin: 25px auto;
            border: 5px solid #f2b5ca;
            border-radius: 15px;
            background: repeating-linear-gradient(
                45deg, #ffe4ed, #ffe4ed 10px, #fff 10px, #fff 20px
            );
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .demo-qr div {
            background: white;
            border: 3px dashed #d66b91;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            color: #d66b91;
            font-weight: bold;
        }
        .demo-qr span {
            display: block;
            font-size: 42px;
            margin-bottom: 8px;
        }
        .warning {
            text-align: center;
            color: #b34d70;
            background: #fff0f5;
            border-radius: 10px;
            padding: 12px;
            font-size: 13px;
        }
        .details {
            margin-top: 25px;
            border-top: 1px solid #f2e1e7;
            padding-top: 15px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin: 13px 0;
            font-size: 14px;
        }
        .detail-row span:first-child { color: #8c7880; }
        .products {
            margin-top: 20px;
            padding: 15px;
            background: #fff8fa;
            border-radius: 12px;
        }
        .products h3 { font-size: 15px; }
        .product-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            font-size: 13px;
            margin: 10px 0;
        }
        button, .back {
            display: block;
            width: 100%;
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
        }
        button {
            background: #d66b91;
            color: white;
            margin-top: 25px;
        }
        button:hover { background: #bd557b; }
        .back {
            color: #d66b91;
            margin-top: 10px;
            background: #fff0f5;
        }
        .error {
            background: #ffe1e1;
            color: #a52d2d;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <div class="header">
            <h1>🌷 Bloomify</h1>
            <p>Pembayaran Pesanan</p>
        </div>

        @if(session('error'))
            <div class="error">{{ session('error') }}</div>
        @endif

        <div class="amount">
            <small>Total Pembayaran</small>
            <h2>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</h2>
        </div>

        <h3 style="text-align:center;">Pembayaran QRIS</h3>

        <div class="demo-qr">
            <div>
                <span>🌸</span>
                QRIS DEMO
            </div>
        </div>

        <div class="warning">
            <strong>Perhatian:</strong> Ini merupakan tampilan simulasi QRIS
            untuk keperluan demonstrasi. Kode ini bukan QRIS asli dan tidak
            dapat dipindai untuk melakukan pembayaran.
        </div>

        <div class="details">
            <div class="detail-row">
                <span>Nomor Pesanan</span>
                <strong>{{ $order->order_number }}</strong>
            </div>
            <div class="detail-row">
                <span>Metode Pembayaran</span>
                <strong>{{ $order->payment_method }}</strong>
            </div>
            <div class="detail-row">
                <span>Status Pembayaran</span>
                <strong>Menunggu Pembayaran</strong>
            </div>
        </div>

        <div class="products">
            <h3>Detail Pesanan</h3>
            @foreach($order->items as $item)
                <div class="product-row">
                    <span>
                        {{ $item->product->name ?? 'Produk Bloomify' }}
                        ({{ $item->quantity }}x)
                    </span>
                    <strong>
                        Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                    </strong>
                </div>
            @endforeach
        </div>

        <form action="{{ route('buyer.orders.pay', $order) }}" method="POST"
              onsubmit="return confirm('Apakah kamu yakin ingin menyimulasikan pembayaran berhasil?')">
            @csrf
            <button type="submit">Konfirmasi Pembayaran (Simulasi)</button>
        </form>

        <a href="{{ route('buyer.orders') }}" class="back">
            Kembali ke Pesanan
        </a>
    </div>
</div>
</body>
</html>