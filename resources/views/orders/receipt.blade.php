<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk {{ $order->invoice_number }}</title>
    <style>
        @page {
            margin: 8px 10px;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'DejaVu Sans Mono', monospace;
            font-size: 9px;
            color: #111111;
            margin: 0;
            padding: 0;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .bold { font-weight: bold; }
        .divider {
            border-top: 1px dashed #333333;
            margin: 6px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        td {
            vertical-align: top;
            padding: 2px 0;
        }
        .title {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 2px;
        }
        .meta {
            font-size: 8px;
            color: #333333;
        }
        .total-row td {
            font-size: 10px;
            font-weight: bold;
            padding-top: 3px;
        }
    </style>
</head>
<body>
    <div class="text-center">
        <div class="title">KEDAI KOPI LOKAL</div>
        <div class="meta">Sistem Kasir &amp; Katalog UMKM</div>
        <div class="meta">Telp: -</div>
    </div>

    <div class="divider"></div>

    <table>
        <tr>
            <td>Invoice</td>
            <td class="text-right bold">{{ $order->invoice_number }}</td>
        </tr>
        <tr>
            <td>Tanggal</td>
            <td class="text-right">{{ $order->created_at->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td>Kasir</td>
            <td class="text-right">{{ $order->user->name ?? '-' }}</td>
        </tr>
        <tr>
            <td>Status</td>
            <td class="text-right bold">{{ strtoupper($order->status) }}</td>
        </tr>
    </table>

    <div class="divider"></div>

    <table>
        @foreach ($order->details as $detail)
            <tr>
                <td colspan="2" class="bold">{{ $detail->menu->name ?? 'Menu terhapus' }}</td>
            </tr>
            <tr>
                <td>{{ $detail->quantity }} x Rp{{ number_format($detail->price_at_purchase, 0, ',', '.') }}</td>
                <td class="text-right">Rp{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </table>

    <div class="divider"></div>

    <table>
        <tr class="total-row">
            <td>TOTAL</td>
            <td class="text-right">Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Metode</td>
            <td class="text-right">{{ strtoupper($order->payment_method) }}</td>
        </tr>
        <tr>
            <td>Bayar</td>
            <td class="text-right">Rp{{ number_format($order->amount_paid, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Kembali</td>
            <td class="text-right">Rp{{ number_format($order->change_amount, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="divider"></div>

    <div class="text-center meta" style="margin-top: 6px;">
        Terima kasih atas kunjungan Anda!<br>
        Simpan struk sebagai bukti pembayaran.
    </div>
</body>
</html>
