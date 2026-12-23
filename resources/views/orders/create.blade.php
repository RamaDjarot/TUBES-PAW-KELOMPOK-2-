@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <h1 class="h4 fw-bold mb-0">Kasir / POS</h1>
        <p class="text-muted small mb-0">Pilih menu di kiri untuk ditambahkan ke keranjang transaksi.</p>
    </div>
    <a href="{{ route('orders.index') }}" class="btn btn-outline-primary btn-sm">
        <i class="bi bi-receipt"></i> Riwayat Transaksi
    </a>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0 small">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-3 g-lg-4 align-items-start">
    {{-- Panel Kiri: Daftar Menu --}}
    <div class="col-lg-7 col-xl-8">
        <div class="pos-card p-3 mb-3">
            <div class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                        <input type="text" id="pos-search" class="form-control" placeholder="Cari nama menu...">
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="d-flex flex-wrap gap-1">
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill category-pill active" data-category="all">
                            Semua
                        </button>
                        @foreach ($categories as $category)
                            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill category-pill" data-category="{{ $category->id }}">
                                {{ $category->name }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3" id="pos-menu-grid">
            @forelse ($menus as $menu)
                <div class="col-6 col-md-4 col-xl-3 pos-menu-item"
                     data-name="{{ strtolower($menu->name) }}"
                     data-category="{{ $menu->category_id }}">
                    <button type="button"
                            class="pos-card p-0 w-100 h-100 text-start overflow-hidden d-flex flex-column btn-add-menu {{ $menu->stock <= 0 ? 'menu-card-disabled' : '' }}"
                            data-id="{{ $menu->id }}"
                            data-name="{{ $menu->name }}"
                            data-price="{{ (int) $menu->price }}"
                            data-stock="{{ $menu->stock }}"
                            {{ $menu->stock <= 0 ? 'disabled' : '' }}>
                        <div class="position-relative w-100">
                            @if ($menu->encrypted_filename)
                                <img src="{{ asset('storage/menus/' . $menu->encrypted_filename) }}"
                                     alt="{{ $menu->name }}"
                                     class="menu-ratio-4-3">
                            @else
                                <div class="menu-ratio-4-3 d-flex align-items-center justify-content-center text-muted" style="background-color: #EFE7DA;">
                                    <i class="bi bi-cup-hot fs-2"></i>
                                </div>
                            @endif
                            <span class="badge position-absolute top-0 end-0 m-2 {{ $menu->stock > 0 ? 'badge-status-success' : 'badge-status-danger' }}">
                                Stok: {{ $menu->stock }}
                            </span>
                        </div>
                        <div class="p-2 w-100 flex-grow-1 d-flex flex-column justify-content-between">
                            <div>
                                <small class="text-muted d-block" style="font-size: 0.72rem;">{{ $menu->category->name ?? '-' }}</small>
                                <div class="fw-semibold small text-dark">{{ $menu->name }}</div>
                            </div>
                            <div class="fw-bold text-secondary small tabular-nums mt-2">
                                Rp{{ number_format($menu->price, 0, ',', '.') }}
                            </div>
                        </div>
                    </button>
                </div>
            @empty
                <div class="col-12">
                    <div class="pos-card p-4 text-center text-muted">
                        Belum ada menu. Tambahkan menu terlebih dahulu di halaman Menu.
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Panel Kanan: Keranjang & Pembayaran --}}
    <div class="col-lg-5 col-xl-4">
        <div class="pos-card p-3 sticky-lg-top" style="top: 84px;">
            <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-3">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-cart3 me-1"></i>Keranjang Pesanan</h2>
                <button type="button" id="btn-clear-cart" class="btn btn-sm btn-outline-danger py-0" style="min-height: 30px;">
                    Kosongkan
                </button>
            </div>

            <form action="{{ route('orders.store') }}" method="POST" id="pos-order-form">
                @csrf
                <div id="cart-items-container" class="mb-3" style="max-height: 300px; overflow-y: auto;">
                    <div id="cart-empty" class="text-center text-muted py-4 small">
                        <i class="bi bi-basket fs-2 d-block mb-1"></i>
                        Belum ada item dipilih
                    </div>
                </div>

                <div id="cart-hidden-inputs"></div>

                <div class="border-top pt-3 mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted small">Total Item</span>
                        <span class="fw-semibold tabular-nums" id="summary-qty">0</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold">Total Tagihan</span>
                        <span class="fs-5 fw-bold text-primary tabular-nums" id="summary-total">Rp0</span>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold mb-1">Metode Pembayaran</label>
                    <div class="row g-2">
                        <div class="col-6">
                            <input type="radio" class="btn-check" name="payment_method" id="pay-tunai" value="tunai" checked>
                            <label class="btn btn-outline-primary w-100 btn-pos-touch" for="pay-tunai">
                                <i class="bi bi-cash-stack"></i> Tunai
                            </label>
                        </div>
                        <div class="col-6">
                            <input type="radio" class="btn-check" name="payment_method" id="pay-qris" value="qris">
                            <label class="btn btn-outline-primary w-100 btn-pos-touch" for="pay-qris">
                                <i class="bi bi-qr-code"></i> QRIS
                            </label>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold mb-1">Status Transaksi</label>
                    <select name="status" id="order-status" class="form-select">
                        <option value="lunas" selected>Lunas (Bayar Sekarang)</option>
                        <option value="belum lunas">Belum Lunas (Open Bill)</option>
                    </select>
                </div>

                <div id="cash-payment-section" class="mb-3">
                    <label for="amount-paid" class="form-label small fw-semibold mb-1">Uang Dibayar (Rp)</label>
                    <input type="number" name="amount_paid" id="amount-paid" class="form-control tabular-nums" min="0" step="500" placeholder="0">

                    <div class="d-flex flex-wrap gap-1 mt-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 btn-quick-cash" data-mode="exact" style="min-height: 30px;">Uang Pas</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 btn-quick-cash" data-amount="20000" style="min-height: 30px;">20rb</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 btn-quick-cash" data-amount="50000" style="min-height: 30px;">50rb</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 btn-quick-cash" data-amount="100000" style="min-height: 30px;">100rb</button>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-2 p-2 rounded" style="background-color: #F6F1E9;">
                        <span class="small fw-semibold">Kembalian</span>
                        <span class="fw-bold tabular-nums text-success" id="summary-change">Rp0</span>
                    </div>
                </div>

                <button type="submit" id="btn-submit-order" class="btn btn-primary w-100 btn-pos-touch fw-bold" disabled>
                    <i class="bi bi-check-circle"></i> Simpan Transaksi
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script type="module">
    const cart = new Map();
    const formatRp = (num) => 'Rp' + Number(num || 0).toLocaleString('id-ID');

    const cartContainer = document.getElementById('cart-items-container');
    const hiddenInputs = document.getElementById('cart-hidden-inputs');
    const summaryQty = document.getElementById('summary-qty');
    const summaryTotal = document.getElementById('summary-total');
    const summaryChange = document.getElementById('summary-change');
    const amountPaidInput = document.getElementById('amount-paid');
    const orderStatusSelect = document.getElementById('order-status');
    const cashSection = document.getElementById('cash-payment-section');
    const submitBtn = document.getElementById('btn-submit-order');

    let currentTotal = 0;

    function getPaymentMethod() {
        return document.querySelector('input[name="payment_method"]:checked')?.value || 'tunai';
    }

    function updateChange() {
        const status = orderStatusSelect.value;
        const method = getPaymentMethod();
        const showCash = status === 'lunas' && method === 'tunai';

        cashSection.style.display = showCash ? '' : 'none';

        if (!showCash) {
            summaryChange.textContent = formatRp(0);
            summaryChange.classList.remove('text-danger');
            summaryChange.classList.add('text-success');
            submitBtn.disabled = cart.size === 0;
            return;
        }

        const paid = Number(amountPaidInput.value || 0);
        const diff = paid - currentTotal;
        summaryChange.textContent = formatRp(Math.max(0, diff));

        if (paid < currentTotal) {
            summaryChange.classList.remove('text-success');
            summaryChange.classList.add('text-danger');
            summaryChange.textContent = 'Kurang ' + formatRp(currentTotal - paid);
            submitBtn.disabled = true;
        } else {
            summaryChange.classList.remove('text-danger');
            summaryChange.classList.add('text-success');
            submitBtn.disabled = cart.size === 0;
        }
    }

    function renderCart() {
        let totalQty = 0;
        currentTotal = 0;

        if (cart.size === 0) {
            cartContainer.innerHTML = `
                <div class="text-center text-muted py-4 small">
                    <i class="bi bi-basket fs-2 d-block mb-1"></i>
                    Belum ada item dipilih
                </div>`;
            hiddenInputs.innerHTML = '';
            summaryQty.textContent = '0';
            summaryTotal.textContent = 'Rp0';
            updateChange();
            return;
        }

        let html = '';
        let inputsHtml = '';
        let idx = 0;

        cart.forEach((item) => {
            const subtotal = item.price * item.qty;
            totalQty += item.qty;
            currentTotal += subtotal;

            html += `
                <div class="border rounded p-2 mb-2 bg-white">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <div>
                            <div class="fw-semibold small">${item.name}</div>
                            <div class="text-muted small tabular-nums">${formatRp(item.price)} x ${item.qty}</div>
                        </div>
                        <div class="fw-bold small text-secondary tabular-nums">${formatRp(subtotal)}</div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mt-2">
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn btn-outline-secondary py-0 btn-qty-minus" data-id="${item.id}" style="min-height: 30px; width: 32px;">-</button>
                            <span class="btn btn-light border py-0 disabled tabular-nums" style="min-height: 30px; opacity: 1;">${item.qty}</span>
                            <button type="button" class="btn btn-outline-secondary py-0 btn-qty-plus" data-id="${item.id}" style="min-height: 30px; width: 32px;">+</button>
                        </div>
                        <button type="button" class="btn btn-sm btn-link text-danger text-decoration-none p-0 btn-remove-item" data-id="${item.id}" style="min-height: auto;">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </div>
                </div>`;

            inputsHtml += `
                <input type="hidden" name="items[${idx}][menu_id]" value="${item.id}">
                <input type="hidden" name="items[${idx}][quantity]" value="${item.qty}">`;
            idx++;
        });

        cartContainer.innerHTML = html;
        hiddenInputs.innerHTML = inputsHtml;
        summaryQty.textContent = String(totalQty);
        summaryTotal.textContent = formatRp(currentTotal);
        updateChange();
    }

    // Tambah menu ke keranjang
    document.querySelectorAll('.btn-add-menu').forEach((btn) => {
        btn.addEventListener('click', () => {
            const id = btn.dataset.id;
            const name = btn.dataset.name;
            const price = Number(btn.dataset.price);
            const stock = Number(btn.dataset.stock);

            const existing = cart.get(id);
            if (existing) {
                if (existing.qty >= stock) {
                    window.Swal?.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'warning',
                        title: `Stok ${name} maksimal ${stock}`,
                        showConfirmButton: false,
                        timer: 2000,
                    });
                    return;
                }
                existing.qty += 1;
            } else {
                cart.set(id, { id, name, price, stock, qty: 1 });
            }
            renderCart();
        });
    });

    // Event tombol +, -, hapus di keranjang
    cartContainer.addEventListener('click', (e) => {
        const plusBtn = e.target.closest('.btn-qty-plus');
        const minusBtn = e.target.closest('.btn-qty-minus');
        const removeBtn = e.target.closest('.btn-remove-item');

        if (plusBtn) {
            const item = cart.get(plusBtn.dataset.id);
            if (item && item.qty < item.stock) {
                item.qty += 1;
                renderCart();
            }
        } else if (minusBtn) {
            const item = cart.get(minusBtn.dataset.id);
            if (item) {
                item.qty -= 1;
                if (item.qty <= 0) cart.delete(item.id);
                renderCart();
            }
        } else if (removeBtn) {
            cart.delete(removeBtn.dataset.id);
            renderCart();
        }
    });

    document.getElementById('btn-clear-cart').addEventListener('click', () => {
        cart.clear();
        amountPaidInput.value = '';
        renderCart();
    });

    document.querySelectorAll('.btn-quick-cash').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (btn.dataset.mode === 'exact') {
                amountPaidInput.value = currentTotal;
            } else {
                amountPaidInput.value = btn.dataset.amount;
            }
            updateChange();
        });
    });

    amountPaidInput.addEventListener('input', updateChange);
    orderStatusSelect.addEventListener('change', updateChange);
    document.querySelectorAll('input[name="payment_method"]').forEach((r) => {
        r.addEventListener('change', updateChange);
    });

    // Filter kategori & pencarian menu lokal
    const searchInput = document.getElementById('pos-search');
    const menuItems = document.querySelectorAll('.pos-menu-item');
    let selectedCategory = 'all';

    function filterMenus() {
        const q = searchInput.value.trim().toLowerCase();
        menuItems.forEach((el) => {
            const matchName = el.dataset.name.includes(q);
            const matchCat = selectedCategory === 'all' || el.dataset.category === selectedCategory;
            el.style.display = matchName && matchCat ? '' : 'none';
        });
    }

    searchInput.addEventListener('input', filterMenus);
    document.querySelectorAll('.category-pill').forEach((pill) => {
        pill.addEventListener('click', () => {
            document.querySelectorAll('.category-pill').forEach((p) => p.classList.remove('active'));
            pill.classList.add('active');
            selectedCategory = pill.dataset.category;
            filterMenus();
        });
    });

    renderCart();
</script>
@endpush
