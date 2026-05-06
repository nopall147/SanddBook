<!DOCTYPE html>
<html>
<head>
    <title>Struk Pembayaran</title>
    <style>
        body { font-family: sans-serif; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #444; padding-bottom: 10px; }
        .table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .table td { padding: 10px; border: 1px solid #eee; }
        .total { font-size: 1.2rem; font-weight: bold; color: #2563eb; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SanddBook Luxury</h1>
        <p>Invoice Resmi Pemesanan Kamar</p>
    </div>

    <p>Halo <strong>{{ $user->name }}</strong>,</p>
    <p>Terima kasih telah melakukan pembayaran. Berikut adalah rincian pesanan Anda:</p>

    <table class="table">
        <tr><td>Order ID</td><td><strong>#DRG-{{ $booking->id }}</strong></td></tr>
        <tr><td>Check-in</td><td>{{ $booking->check_in }}</td></tr>
        <tr><td>Check-out</td><td>{{ $booking->check_out }}</td></tr>
        <tr><td>Opsi Layanan</td><td>{{ $booking->position == 'breakfast' ? 'Termasuk Sarapan' : 'Hanya Kamar' }}</td></tr>
        <tr><td>Nomor HP</td><td>{{ $booking->phone_number }}</td></tr>
        <tr>
            <td><strong>Total Bayar</strong></td>
            <td class="total">Rp{{ number_format($booking->total_price, 0, ',', '.') }}</td>
        </tr>
    </table>

    <p style="margin-top: 30px; font-size: 0.8rem; color: #888;">
        *Harap simpan struk ini dan tunjukkan saat melakukan check-in di resepsionis.
    </p>
</body>
</html>