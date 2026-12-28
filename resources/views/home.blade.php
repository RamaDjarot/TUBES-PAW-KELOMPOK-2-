@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-0">Dashboard</h1>
        <p class="text-muted small mb-0">{{ $todayFormatted }}</p>
    </div>
    <a href="{{ route('orders.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Transaksi Baru
    </a>
</div>

{{-- 4 KPI Cards --}}
<div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3 mb-4">
    <div class="col">
        <div class="pos-card p-3 h-100">
            <span class="text-muted small d-block mb-1">Omzet Hari Ini</span>
            <div class="fw-bold tabular-nums" style="font-size: 1.75rem;">
                Rp{{ number_format($omzetHariIni, 0, ',', '.') }}
            </div>
            <small class="text-muted">Dari transaksi lunas</small>
        </div>
    </div>

    <div class="col">
        <div class="pos-card p-3 h-100">
            <span class="text-muted small d-block mb-1">Transaksi Hari Ini</span>
            <div class="fw-bold tabular-nums" style="font-size: 1.75rem;">{{ $transaksiHariIni }}</div>
            <small class="text-muted">{{ $transaksiLunasHariIni }} lunas · {{ $transaksiBelumHariIni }} belum lunas</small>
        </div>
    </div>

    <div class="col">
        <div class="pos-card p-3 h-100">
            <span class="text-muted small d-block mb-1">Menu Terlaris</span>
            @if ($topMenu && $topMenu->menu)
                <div class="fw-bold fs-4 text-truncate">{{ $topMenu->menu->name }}</div>
                <small class="text-muted">{{ $topMenu->total_qty }} item terjual</small>
            @else
                <div class="fw-bold fs-5 text-muted">Belum ada</div>
                <small class="text-muted">Menunggu transaksi lunas</small>
            @endif
        </div>
    </div>

    <div class="col">
        <div class="pos-card p-3 h-100" style="border-top: 4px solid #E9A820;">
            <span class="text-muted small d-block mb-1">Belum Lunas</span>
            <div class="fw-bold tabular-nums" style="font-size: 1.75rem;">{{ $totalBelumLunasCount }}</div>
            @if ($totalBelumLunasCount > 0)
                <small>
                    <span class="tabular-nums text-muted">Rp{{ number_format($totalBelumLunasAmount, 0, ',', '.') }}</span> ·
                    <a href="{{ route('orders.index') }}" class="text-secondary fw-semibold text-decoration-none">Lihat tagihan</a>
                </small>
            @else
                <small class="text-success fw-semibold">Semua tagihan beres</small>
            @endif
        </div>
    </div>
</div>

{{-- 2 Grafik Chart.js (8:4) --}}
<div class="row g-3">
    <div class="col-lg-8">
        <div class="pos-card p-3 h-100">
            <h2 class="h6 fw-bold mb-3">Pendapatan 7 Hari Terakhir</h2>
            @if (array_sum($barValues) > 0)
                <div style="height: 290px;"><canvas id="revenueBarChart"></canvas></div>
            @else
                <div class="text-center py-5 text-muted">Belum ada penjualan. Grafik muncul setelah transaksi pertama.</div>
            @endif
        </div>
    </div>

    <div class="col-lg-4">
        <div class="pos-card p-3 h-100">
            <h2 class="h6 fw-bold mb-3">Metode Pembayaran</h2>
            @php $totalPay = $tunaiCount + $qrisCount; @endphp
            @if ($totalPay > 0)
                <div style="height: 210px;" class="mb-3"><canvas id="paymentDoughnutChart"></canvas></div>
                <div class="small d-flex justify-content-around">
                    <span>
                        <i class="bi bi-circle-fill me-1" style="color: #3B2418;"></i>
                        Tunai {{ $tunaiCount }} ({{ round($tunaiCount / $totalPay * 100) }}%)
                    </span>
                    <span>
                        <i class="bi bi-circle-fill me-1" style="color: #9C4F22;"></i>
                        QRIS {{ $qrisCount }} ({{ round($qrisCount / $totalPay * 100) }}%)
                    </span>
                </div>
            @else
                <div class="text-center py-5 text-muted">Belum ada transaksi lunas hari ini.</div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script type="module">
    document.addEventListener('DOMContentLoaded', () => {
        if (!window.Chart) return;

        const barEl = document.getElementById('revenueBarChart');
        if (barEl) {
            new window.Chart(barEl, {
                type: 'bar',
                data: {
                    labels: @json($barLabels),
                    datasets: [{
                        label: 'Omzet (Rp)',
                        data: @json($barValues),
                        backgroundColor: '#9C4F22',
                        borderRadius: 6,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => 'Rp' + Number(ctx.raw).toLocaleString('id-ID'),
                            },
                        },
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { callback: (v) => 'Rp' + (v / 1000).toLocaleString('id-ID') + 'k' },
                        },
                    },
                },
            });
        }

        const donutEl = document.getElementById('paymentDoughnutChart');
        if (donutEl) {
            new window.Chart(donutEl, {
                type: 'doughnut',
                data: {
                    labels: ['Tunai', 'QRIS'],
                    datasets: [{
                        data: [{{ $tunaiCount }}, {{ $qrisCount }}],
                        backgroundColor: ['#3B2418', '#9C4F22'],
                        borderWidth: 2,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '65%',
                    plugins: { legend: { display: false } },
                },
            });
        }
    });
</script>
@endpush