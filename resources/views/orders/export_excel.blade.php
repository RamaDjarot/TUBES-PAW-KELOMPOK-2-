<table>
    <thead>
        <tr><th colspan="6"><strong>LAPORAN TRANSAKSI KEDAI KOPI LOKAL ({{ $startDate }} s/d {{ $endDate }})</strong></th></tr>
        <tr>
            <th><strong>Invoice</strong></th>
            <th><strong>Waktu</strong></th>
            <th><strong>Kasir</strong></th>
            <th><strong>Total (Rp)</strong></th>
            <th><strong>Metode</strong></th>
            <th><strong>Status</strong></th>
        </tr>
    </thead>
    <tbody>
        @foreach ($orders as $order)
            <tr>
                <td>{{ $order->invoice_number }}</td>
                <td>{{ $order->created_at->format('d/m/Y H.i') }} WIB</td>
                <td>{{ $order->user->name }}</td>
                <td>{{ (int) $order->total_price }}</td>
                <td>{{ strtoupper($order->payment_method) }}</td>
                <td>{{ ucfirst($order->status) }}</td>
            </tr>
        @endforeach
        <tr>
            <td colspan="3"><strong>Total Omzet Lunas</strong></td>
            <td colspan="3"><strong>{{ (int) $totalOmzet }}</strong></td>
        </tr>
    </tbody>
</table>