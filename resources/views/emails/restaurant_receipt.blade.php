<div style="font-family: sans-serif; max-width: 600px; margin: auto; color: #334155;">
    <h2 style="color: #0f172a;">Terima Kasih atas Pesanan Anda!</h2>
    <p>Halo <strong>{{ $order->guest->name }}</strong>,</p>
    <p>Pesanan Anda di <strong>{{ $order->hotel->property_name }}</strong> telah berhasil diproses. Berikut adalah ringkasan pesanan Anda:</p>
    
    <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 20px 0;">
    
    <table style="width: 100%; border-collapse: collapse;">
        @foreach($order->details as $detail)
        <tr>
            <td style="padding: 10px 0; font-size: 14px;">
                {{ $detail->menu->name }} <br>
                <small style="color: #64748b;">{{ $detail->quantity }} x Rp{{ number_format($detail->price, 0, ',', '.') }}</small>
            </td>
            <td style="text-align: right; font-weight: bold; font-size: 14px;">
                Rp{{ number_format($detail->price * $detail->quantity, 0, ',', '.') }}
            </td>
        </tr>
        @endforeach
        <tr style="font-weight: bold; border-top: 2px solid #f1f5f9;">
            <td style="padding: 15px 0; font-size: 16px;">Total Bayar</td>
            <td style="text-align: right; font-size: 16px; color: #2563eb;">
                Rp{{ number_format($order->total_price, 0, ',', '.') }}
            </td>
        </tr>
    </table>

    <div style="margin-top: 30px; padding: 15px; bg-color: #f8fafc; border-radius: 12px; text-align: center; background: #f8fafc;">
        <p style="margin: 0; font-size: 12px; color: #64748b;">
            Status Pembayaran: <strong style="color: #10b981;">SUCCESS</strong><br>
            Order ID: {{ $order->order_id_midtrans }}
        </p>
    </div>

    <p style="font-size: 13px; color: #94a3b8; margin-top: 20px;">
        *Detail resmi pesanan telah kami lampirkan dalam format PDF pada email ini.
    </p>
</div>