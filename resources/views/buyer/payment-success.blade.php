
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Berhasil - Bloomify</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #fff5f8;
            color: #49343d;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
        }
        .card {
            background: white;
            border-radius: 20px;
            padding: 35px 25px;
            text-align: center;
            box-shadow: 0 5px 25px rgba(180, 100, 130, .10);
        }
        .success-icon {
            width: 85px;
            height: 85px;
            line-height: 85px;
            margin: auto;
            border-radius: 50%;
            background: #e7f8ed;
            color: #35a567;
            font-size: 45px;
        }
        h1 { color: #d66b91; margin-bottom: 10px; }
        .description { color: #8c7880; line-height: 1.6; }
        .detail {
            background: #fff0f5;
            padding: 18px;
            border-radius: 13px;
            margin: 25px 0;
            text-align: left;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin: 12px 0;
            font-size: 14px;
        }
        .detail-row span { color: #8c7880; }
        .total {
            color: #d45f88;
            font-size: 21px;
        }
        a {
            display: block;
            padding: 14px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 12px;
        }
        .invoice {
            background: #d66b91;
            color: white;
        }
        .orders {
            background: #fff0f5;
            color: #d66b91;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <div class="success-icon">✓</div>

        <h1>Pembayaran Berhasil!</h1>
        <p class="description">
            Terima kasih telah melakukan pemesanan di Bloomify.
            Pembayaran simulasi kamu berhasil dikonfirmasi.
        </p>

        <div class="detail">
            <div class="detail-row">
                <span>Nomor Pesanan</span>
                <strong>{{ $order->order_number }}</strong>
            </div>
            <div class="detail-row">
                <span>Metode Pembayaran</span>
                <strong>{{ $order->payment_method }}</strong>
            </div>
            <div class="detail-row">
                <span>Status</span>
                <strong style="color:#35a567;">Lunas</strong>
            </div>
            <hr style="border:0;border-top:1px solid #f2dce5;">
            <div class="detail-row">
                <span>Total Pembayaran</span>
                <strong class="total">
                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                </strong>
            </div>
        </div>

        <a href="{{ route('buyer.orders.invoice', $order) }}" class="invoice">
            Lihat Invoice
        </a>

        <a href="{{ route('buyer.orders') }}" class="orders">
            Kembali ke Pesanan
        </a>
    </div>
</div>
</body>
</html>
