<!DOCTYPE html>
<html>
<head>
    <title>Struk Pesanan - {{ $order->order_id_midtrans }}</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; }
        .header { text-align: center; margin-bottom: 30px; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .table th, .table td { border-bottom: 1px solid #eee; padding: 10px; text-align: left; }
        .total { font-weight: bold; font-size: 16px; color: #2563eb; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $order->hotel->property_name }}</h1>
        <p>Struk Pesanan Restoran</p>
    </div>

    <p><strong>Order ID:</strong> {{ $order->order_id_midtrans }}</p>
    <p><strong>Nama:</strong> {{ $order->guest->name }}</p>
    <p><strong>Tanggal:</strong> {{ $order->created_at->format('d M Y H:i') }}</p>

    <table class="table">
        <thead>
            <tr>
                <th>Menu</th>
                <th>Qty</th>
                <th>Harga</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->details as $detail)
            <tr>
                <td>{{ $detail->menu->name }}</td>
                <td>{{ $detail->quantity }}</td>
                <td>Rp{{ number_format($detail->price, 0, ',', '.') }}</td>
                <td>Rp{{ number_format($detail->price * $detail->quantity, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <p class="total">Total Pembayaran: Rp{{ number_format($order->total_price, 0, ',', '.') }}</p>
</body>
</html>