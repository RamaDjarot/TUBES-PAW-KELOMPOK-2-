<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #231F1C; }
        h2 { margin-bottom: 2px; color: #3B2418; }
        p { margin-top: 0; color: #6B5E53; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #E2D8C8; padding: 6px; text-align: left; }
        th { background-color: #3B2418; color: #FFFFFF; }
        .right { text-align: right; }
        .total-row td { background-color: #F6F1E9; font-weight: bold; }
    </style>
</head>
<body>
    <h2>Laporan Transaksi — Kedai Kopi Lokal</h2>
    <p>Periode: {{ $startDate }} s/d {{ $endDate }}</p>

    <table>
        <thead>
            <tr>
                <th>Invoice</th>
                <th>Waktu</th>
                <th>Kasir</th>
                <th class="right">Total</th>
                <th>Metode</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orders as $order)
                <tr>
                    <td>{{ $order->invoice_number }}</td>
                    <td>{{ $order->created_at->format('d/m/Y H.i') }}</td>
                    <td>{{ $order->user->name }}</td>
                    <td class="right">Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                    <td>{{ strtoupper($order->payment_method) }}</td>
                    <td>{{ ucfirst($order->status) }}</td>
                </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="3" class="right">Total Omzet Lunas</td>
                <td colspan="3">Rp{{ number_format($totalOmzet, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>