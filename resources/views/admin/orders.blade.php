<table>
    <thead>
        <tr><th>Tamu</th><th>Total</th><th>Status</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        @foreach($orders as $order)
        <tr>
            <td>{{ $order->guest_id }}</td>
            <td>Rp{{ number_format($order->total_price) }}</td>
            <td>{{ $order->status }}</td>
            <td>
                <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="status" value="served">
                    <button type="submit">Sajikan</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>