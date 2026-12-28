@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h3 fw-bold mb-0">Riwayat Transaksi</h1>
        <p class="text-muted small mb-0">
            Pantau pesanan, lunasi open bill, batalkan transaksi, atau cetak struk PDF 80 mm.
        </p>
    </div>

    <div class="d-flex flex-wrap gap-2">
        @if (auth()->user()->isOwner())
            <a href="{{ route('orders.export.excel', request()->query()) }}"
               class="btn btn-outline-success btn-sm d-flex align-items-center gap-1">
                <i class="bi bi-file-earmark-excel"></i> Export Excel
            </a>
            <a href="{{ route('orders.export.pdf', request()->query()) }}"
               target="_blank"
               class="btn btn-outline-danger btn-sm d-flex align-items-center gap-1">
                <i class="bi bi-file-earmark-pdf"></i> Export PDF
            </a>
        @endif

        <a href="{{ route('orders.create') }}" class="btn btn-primary btn-sm">
            + Transaksi Baru
        </a>
    </div>
</div>


<div class="pos-card p-3 mb-3">
    <form action="{{ route('orders.index') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label for="start_date" class="form-label small fw-semibold mb-1">Dari Tanggal</label>
            <input type="date" id="start_date" name="start_date" class="form-control" value="{{ $startDate }}">
        </div>
        <div class="col-md-3">
            <label for="end_date" class="form-label small fw-semibold mb-1">Sampai Tanggal</label>
            <input type="date" id="end_date" name="end_date" class="form-control" value="{{ $endDate }}">
        </div>
        <div class="col-md-3">
            <label for="status" class="form-label small fw-semibold mb-1">Status</label>
            <select id="status" name="status" class="form-select">
                <option value="">Semua Status</option>
                <option value="lunas" {{ $status === 'lunas' ? 'selected' : '' }}>Lunas</option>
                <option value="belum lunas" {{ $status === 'belum lunas' ? 'selected' : '' }}>Belum Lunas</option>
                <option value="batal" {{ $status === 'batal' ? 'selected' : '' }}>Batal</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-grow-1">
                <i class="bi bi-funnel"></i> Filter
            </button>
            <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<div class="pos-card p-3">
    <div class="table-responsive">
        <table id="orders-table" class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Waktu</th>
                    <th>Kasir</th>
                    <th>Item</th>
                    <th>Metode</th>
                    <th class="text-end">Total</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr>
                        <td class="fw-semibold tabular-nums">{{ $order->invoice_number }}</td>
                        <td class="small text-muted tabular-nums" data-order="{{ $order->created_at->timestamp }}">
                            {{ $order->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td>{{ $order->user->name ?? '-' }}</td>
                        <td class="tabular-nums">{{ $order->details->sum('quantity') }}</td>
                        <td class="text-uppercase small fw-semibold">{{ $order->payment_method }}</td>
                        <td class="text-end fw-semibold tabular-nums">Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td>
                            @if ($order->status === 'lunas')
                                <span class="badge badge-status-success rounded-pill px-2 py-1">
                                    <i class="bi bi-check-circle me-1"></i>Lunas
                                </span>
                            @elseif ($order->status === 'belum lunas')
                                <span class="badge badge-status-warning rounded-pill px-2 py-1">
                                    <i class="bi bi-clock me-1"></i>Belum Lunas
                                </span>
                            @else
                                <span class="badge badge-status-danger rounded-pill px-2 py-1">
                                    <i class="bi bi-x-circle me-1"></i>Batal
                                </span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-primary" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('orders.receipt', $order) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Struk PDF">
                                    <i class="bi bi-printer"></i>
                                </a>

                                @if ($order->status === 'belum lunas')
                                    <button type="button"
                                            class="btn btn-sm btn-success btn-open-settle"
                                            data-bs-toggle="modal"
                                            data-bs-target="#settleModal"
                                            data-url="{{ route('orders.settle', $order) }}"
                                            data-invoice="{{ $order->invoice_number }}"
                                            data-total="{{ (int) $order->total_price }}"
                                            title="Lunasi">
                                        <i class="bi bi-cash-coin"></i>
                                    </button>
                                @endif

                                @if ($order->status !== 'batal')
                                    <form action="{{ route('orders.cancel', $order) }}"
                                          method="POST"
                                          class="d-inline form-confirm"
                                          data-title="Batalkan transaksi?"
                                          data-text="Stok menu pada {{ $order->invoice_number }} akan dikembalikan."
                                          data-confirm-text="Ya, Batalkan">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Batalkan">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Pelunasan --}}
<div class="modal fade" id="settleModal" tabindex="-1" aria-labelledby="settleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="settle-form" method="POST" class="modal-content">
            @csrf
            @method('PATCH')
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="settleModalLabel">Lunasi Transaksi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small text-muted mb-1">Nomor Invoice</label>
                    <input type="text" id="settle-invoice" class="form-control bg-light fw-semibold" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted mb-1">Total Tagihan</label>
                    <input type="text" id="settle-total-display" class="form-control bg-light fw-bold tabular-nums" readonly>
                </div>
                <div class="mb-3">
                    <label for="settle-method" class="form-label small fw-semibold mb-1">Metode Pembayaran</label>
                    <select name="payment_method" id="settle-method" class="form-select">
                        <option value="tunai">Tunai</option>
                        <option value="qris">QRIS</option>
                    </select>
                </div>
                <div id="settle-cash-group" class="mb-2">
                    <label for="settle-amount-paid" class="form-label small fw-semibold mb-1">Uang Dibayar (Rp)</label>
                    <input type="number" name="amount_paid" id="settle-amount-paid" class="form-control tabular-nums" min="0" step="500">
                    <div class="small mt-2 d-flex justify-content-between p-2 rounded" style="background-color: #F6F1E9;">
                        <span>Kembalian</span>
                        <strong id="settle-change" class="tabular-nums text-success">Rp0</strong>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" id="settle-submit" class="btn btn-success">
                    <i class="bi bi-check-circle"></i> Konfirmasi Lunas
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script type="module">
    document.addEventListener('DOMContentLoaded', () => {
        if (window.DataTable) {
            new window.DataTable('#orders-table', {
                order: [[1, 'desc']],
                pageLength: 10,
                language: {
                    search: 'Cari:',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_–_END_ dari _TOTAL_ transaksi',
                    infoEmpty: 'Belum ada transaksi',
                    emptyTable: 'Belum ada data transaksi.',
                    zeroRecords: 'Transaksi tidak ditemukan.',
                    paginate: {
                        first: 'Awal',
                        last: 'Akhir',
                        next: 'Berikutnya',
                        previous: 'Sebelumnya',
                    },
                },
            });
        }

        const settleForm = document.getElementById('settle-form');
        const settleInvoice = document.getElementById('settle-invoice');
        const settleTotalDisplay = document.getElementById('settle-total-display');
        const settleMethod = document.getElementById('settle-method');
        const settleCashGroup = document.getElementById('settle-cash-group');
        const settlePaid = document.getElementById('settle-amount-paid');
        const settleChange = document.getElementById('settle-change');
        const settleSubmit = document.getElementById('settle-submit');

        let activeTotal = 0;
        const formatRp = (num) => 'Rp' + Number(num || 0).toLocaleString('id-ID');

        function recalcSettle() {
            const isTunai = settleMethod.value === 'tunai';
            settleCashGroup.style.display = isTunai ? '' : 'none';

            if (!isTunai) {
                settleSubmit.disabled = false;
                return;
            }

            const paid = Number(settlePaid.value || 0);
            if (paid < activeTotal) {
                settleChange.textContent = 'Kurang ' + formatRp(activeTotal - paid);
                settleChange.classList.remove('text-success');
                settleChange.classList.add('text-danger');
                settleSubmit.disabled = true;
            } else {
                settleChange.textContent = formatRp(paid - activeTotal);
                settleChange.classList.remove('text-danger');
                settleChange.classList.add('text-success');
                settleSubmit.disabled = false;
            }
        }

        document.addEventListener('click', (e) => {
            const btn = e.target.closest('.btn-open-settle');
            if (!btn) return;

            activeTotal = Number(btn.dataset.total || 0);
            settleForm.action = btn.dataset.url;
            settleInvoice.value = btn.dataset.invoice;
            settleTotalDisplay.value = formatRp(activeTotal);
            settleMethod.value = 'tunai';
            settlePaid.value = activeTotal;
            recalcSettle();
        });

        settleMethod.addEventListener('change', recalcSettle);
        settlePaid.addEventListener('input', recalcSettle);
    });
</script>
@endpush
