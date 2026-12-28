@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
    <div>
        <a href="{{ route('orders.index') }}" class="text-decoration-underline text-muted small">
            <i class="bi bi-arrow-left"></i> Kembali ke Riwayat Transaksi
        </a>
        <h1 class="h3 fw-bold tabular-nums mb-0 mt-1">{{ $order->invoice_number }}</h1>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('orders.receipt', $order) }}" target="_blank" class="btn btn-primary px-3 py-2 fw-semibold">
            <i class="bi bi-printer me-1"></i> Unduh Struk PDF
        </a>
        <a href="{{ route('orders.create') }}" class="btn btn-outline-primary px-3 py-2 fw-semibold">
            Transaksi Baru
        </a>
    </div>
</div>

<div class="row g-4 align-items-start">
    {{-- Kolom Kiri: Kartu Detail Transaksi --}}
    <div class="col-lg-8">
        <div class="pos-card p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h2 class="h6 fw-bold mb-0">Informasi</h2>

                @if ($order->status === 'lunas')
                    <span class="badge badge-status-success rounded-2 px-2 py-1 fw-semibold">
                        <i class="bi bi-check-lg me-1"></i>Lunas
                    </span>
                @elseif ($order->status === 'belum lunas')
                    <span class="badge badge-status-warning rounded-2 px-2 py-1 fw-semibold">
                        <i class="bi bi-clock me-1"></i>Belum Lunas
                    </span>
                @else
                    <span class="badge badge-status-danger rounded-2 px-2 py-1 fw-semibold">
                        <i class="bi bi-x-lg me-1"></i>Batal
                    </span>
                @endif
            </div>

            <div class="row g-3 pb-3 mb-2 border-bottom">
                <div class="col-sm-4">
                    <small class="text-muted d-block mb-1">Waktu</small>
                    <div class="fw-semibold">{{ $order->created_at->format('d M Y, H:i') }}</div>
                </div>
                <div class="col-sm-4">
                    <small class="text-muted d-block mb-1">Kasir</small>
                    <div class="fw-semibold">{{ $order->user->name ?? '-' }}</div>
                </div>
                <div class="col-sm-4">
                    <small class="text-muted d-block mb-1">Metode</small>
                    <div class="fw-semibold">{{ $order->payment_method === 'qris' ? 'QRIS' : ucfirst($order->payment_method) }}</div>
                </div>
            </div>

            <div class="table-responsive mb-3">
                <table class="table align-middle mb-0 bg-transparent" style="--bs-table-bg: transparent;">
                    <thead>
                        <tr>
                            <th class="ps-0 py-2 bg-transparent">Menu</th>
                            <th class="text-end py-2 bg-transparent">Harga Satuan</th>
                            <th class="text-center py-2 bg-transparent">Qty</th>
                            <th class="text-end pe-0 py-2 bg-transparent">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->details as $detail)
                            <tr>
                                <td class="ps-0 py-3 fw-semibold bg-transparent">{{ $detail->menu->name ?? 'Menu terhapus' }}</td>
                                <td class="text-end py-3 tabular-nums bg-transparent">Rp{{ number_format($detail->price_at_purchase, 0, ',', '.') }}</td>
                                <td class="text-center py-3 tabular-nums bg-transparent">{{ $detail->quantity }}</td>
                                <td class="text-end pe-0 py-3 fw-semibold tabular-nums bg-transparent">Rp{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="ms-auto pt-2" style="max-width: 320px;">
                <div class="d-flex justify-content-between align-items-baseline mb-2">
                    <span class="fw-bold">Total Tagihan</span>
                    <strong class="fs-5 text-primary tabular-nums">Rp{{ number_format($order->total_price, 0, ',', '.') }}</strong>
                </div>
                <div class="d-flex justify-content-between small mb-2">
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
    </div>

    {{-- Kolom Kanan: Pratinjau Struk (80 mm) --}}
    <div class="col-lg-4">
        <div class="d-flex flex-column align-items-center">
            <h2 class="h6 fw-bold text-center mb-3">Pratinjau struk (80 mm)</h2>

            <div class="bg-white p-3 p-sm-4 shadow-sm w-100"
                 style="max-width: 302px; border: 1px solid #EDE6DC; font-family: 'Courier New', Courier, monospace; font-size: 12px; line-height: 1.5; color: #231F1C;">
                <div class="text-center mb-2">
                    <div class="fw-bold fs-6" style="letter-spacing: 0.3px;">KEDAI KOPI LOKAL</div>
                    <div>Jl. Contoh No. 12, Nama Kota</div>
                </div>

                <hr class="my-2" style="border-top: 1px dashed #BFB5A8; opacity: 1;">

                <div>
                    <div>No: {{ $order->invoice_number }}</div>
                    <div>Waktu: {{ $order->created_at->format('d/m/Y H:i') }}</div>
                    <div>Kasir: {{ \Illuminate\Support\Str::before($order->user->name ?? '-', ' ') }}</div>
                    <div>Status: {{ strtoupper($order->status) }}</div>
                </div>

                <hr class="my-2" style="border-top: 1px dashed #BFB5A8; opacity: 1;">

                <div class="d-flex flex-column gap-1">
                    @foreach ($order->details as $detail)
                        <div>
                            <div>{{ $detail->menu->name ?? 'Menu terhapus' }}</div>
                            <div class="d-flex justify-content-between">
                                <span>{{ $detail->quantity }} x {{ number_format($detail->price_at_purchase, 0, ',', '.') }}</span>
                                <span>{{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>

                <hr class="my-2" style="border-top: 1px dashed #BFB5A8; opacity: 1;">

                <div>
                    <div class="d-flex justify-content-between fw-bold">
                        <span>TOTAL</span>
                        <span>Rp{{ number_format($order->total_price, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>{{ $order->payment_method === 'qris' ? 'QRIS' : 'Tunai' }}</span>
                        <span>Rp{{ number_format($order->amount_paid, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Kembalian</span>
                        <span>Rp{{ number_format($order->change_amount, 0, ',', '.') }}</span>
                    </div>
                </div>

                <hr class="my-2" style="border-top: 1px dashed #BFB5A8; opacity: 1;">

                <div class="text-center">
                    <div>Terima kasih sudah mampir!</div>
                    <div>Simpan struk ini sebagai bukti.</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
