@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <a href="{{ route('orders.index') }}" class="text-decoration-none text-muted small">
        <i class="bi bi-arrow-left"></i> Kembali ke Riwayat Transaksi
    </a>
    <div class="d-flex gap-2">
        <a href="{{ route('orders.create') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-plus-circle"></i> Transaksi Baru
        </a>
        <a href="{{ route('orders.receipt', $order) }}" target="_blank" class="btn btn-primary btn-sm">
            <i class="bi bi-printer"></i> Cetak Struk PDF (80 mm)
        </a>
    </div>
</div>

<div class="pos-card p-4" style="max-width: 780px;">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 border-bottom pb-3 mb-3">
        <div>
            <small class="text-muted d-block">Nomor Invoice</small>
            <h1 class="h4 fw-bold tabular-nums mb-1">{{ $order->invoice_number }}</h1>
            <div class="small text-muted">
                {{ $order->created_at->format('d M Y, H:i') }} · Kasir: <strong>{{ $order->user->name ?? '-' }}</strong>
            </div>
        </div>
        <div class="text-md-end">
            @if ($order->status === 'lunas')
                <span class="badge badge-status-success rounded-pill px-3 py-2 fs-6">
                    <i class="bi bi-check-circle me-1"></i>Lunas
                </span>
            @elseif ($order->status === 'belum lunas')
                <span class="badge badge-status-warning rounded-pill px-3 py-2 fs-6">
                    <i class="bi bi-clock me-1"></i>Belum Lunas
                </span>
            @else
                <span class="badge badge-status-danger rounded-pill px-3 py-2 fs-6">
                    <i class="bi bi-x-circle me-1"></i>Batal
                </span>
            @endif
            <div class="small text-muted mt-1 text-uppercase">Metode: <strong>{{ $order->payment_method }}</strong></div>
        </div>
    </div>

    <div class="table-responsive mb-3">
        <table class="table table-sm align-middle mb-0">
            <thead>
                <tr>
                    <th>Menu</th>
                    <th class="text-end">Harga Satuan</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->details as $detail)
                    <tr>
                        <td>{{ $detail->menu->name ?? 'Menu terhapus' }}</td>
                        <td class="text-end tabular-nums">Rp{{ number_format($detail->price_at_purchase, 0, ',', '.') }}</td>
                        <td class="text-center tabular-nums">{{ $detail->quantity }}</td>
                        <td class="text-end fw-semibold tabular-nums">Rp{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="border-top pt-3 ms-auto" style="max-width: 300px;">
        <div class="d-flex justify-content-between mb-1">
            <span class="text-muted">Total Tagihan</span>
            <strong class="fs-5 text-primary tabular-nums">Rp{{ number_format($order->total_price, 0, ',', '.') }}</strong>
        </div>
        <div class="d-flex justify-content-between small mb-1">
            <span class="text-muted">Uang Dibayar</span>
            <span class="tabular-nums">Rp{{ number_format($order->amount_paid, 0, ',', '.') }}</span>
        </div>
        <div class="d-flex justify-content-between small">
            <span class="text-muted">Kembalian</span>
            <span class="tabular-nums fw-semibold text-success">Rp{{ number_format($order->change_amount, 0, ',', '.') }}</span>
        </div>
    </div>

    @if ($order->status !== 'batal')
        <div class="border-top pt-3 mt-4 d-flex flex-wrap gap-2 justify-content-end">
            @if ($order->status === 'belum lunas')
                <form action="{{ route('orders.settle', $order) }}" method="POST" class="d-flex flex-wrap gap-2 align-items-center">
                    @csrf
                    @method('PATCH')
                    <select name="payment_method" class="form-select form-select-sm" style="width: 110px;">
                        <option value="tunai">Tunai</option>
                        <option value="qris">QRIS</option>
                    </select>
                    <input type="number" name="amount_paid" class="form-control form-control-sm tabular-nums" style="width: 140px;" min="0" value="{{ (int) $order->total_price }}" placeholder="Uang dibayar">
                    <button type="submit" class="btn btn-success btn-sm">
                        <i class="bi bi-check-circle"></i> Lunasi Sekarang
                    </button>
                </form>
            @endif

            <form action="{{ route('orders.cancel', $order) }}"
                  method="POST"
                  class="form-confirm"
                  data-title="Batalkan transaksi?"
                  data-text="Stok menu pada {{ $order->invoice_number }} akan dikembalikan."
                  data-confirm-text="Ya, Batalkan">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-x-circle"></i> Batalkan Transaksi
                </button>
            </form>
        </div>
    @endif
</div>
@endsection
