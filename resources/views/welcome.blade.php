<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Menu · Kedai Kopi Lokal</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-coffee sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ route('catalog.index') }}">
                <i class="bi bi-cup-hot-fill"></i>
                <span>Kedai Kopi Lokal</span>
            </a>

            <div class="d-flex align-items-center gap-2">
                @auth
                    <a href="{{ route('orders.create') }}" class="btn btn-secondary btn-sm">
                        <i class="bi bi-calculator"></i> Buka Kasir
                    </a>
                    <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-grid"></i> Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-box-arrow-in-right"></i> Masuk Kasir
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <header class="py-5 border-bottom" style="background: linear-gradient(135deg, #3B2418 0%, #5B3826 100%); color: #FFFFFF;">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="badge rounded-pill px-3 py-2 mb-3" style="background-color: #9C4F22;">
                        <i class="bi bi-stars me-1"></i>Katalog Digital UMKM Kuliner
                    </span>
                    <h1 class="display-6 fw-bold mb-2">Menu Segar dari Kedai Kopi Lokal</h1>
                    <p class="mb-0 opacity-75">
                        Lihat daftar menu, harga, dan ketersediaan stok terbaru sebelum memesan di meja kasir.
                    </p>
                </div>
                <div class="col-lg-4">
                    <form action="{{ route('catalog.index') }}" method="GET" class="d-flex gap-2">
                        @if ($activeCategory)
                            <input type="hidden" name="category" value="{{ $activeCategory }}">
                        @endif
                        <div class="input-group">
                            <span class="input-group-text bg-white border-0 text-muted">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text"
                                   name="q"
                                   class="form-control border-0"
                                   placeholder="Cari kopi, matcha, roti..."
                                   value="{{ $search }}">
                        </div>
                        <button type="submit" class="btn btn-secondary">Cari</button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <main class="container py-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('catalog.index', $search !== '' ? ['q' => $search] : []) }}"
                   class="btn btn-sm btn-outline-primary rounded-pill category-pill {{ !$activeCategory ? 'active' : '' }}">
                    Semua Menu
                </a>
                @foreach ($categories as $category)
                    <a href="{{ route('catalog.index', array_filter(['category' => $category->slug, 'q' => $search !== '' ? $search : null])) }}"
                       class="btn btn-sm btn-outline-primary rounded-pill category-pill {{ $activeCategory === $category->slug ? 'active' : '' }}">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>

            <div class="text-muted small">
                Menampilkan <strong>{{ $menus->count() }}</strong> menu
                @if ($search !== '')
                    untuk pencarian "<strong>{{ $search }}</strong>"
                    <a href="{{ route('catalog.index', $activeCategory ? ['category' => $activeCategory] : []) }}" class="ms-1 text-secondary text-decoration-none">Reset</a>
                @endif
            </div>
        </div>

        @if ($menus->isEmpty())
            <div class="pos-card p-5 text-center">
                <i class="bi bi-cup-straw fs-1 text-muted d-block mb-2"></i>
                <h2 class="h5 fw-bold mb-1">Menu tidak ditemukan</h2>
                <p class="text-muted small mb-3">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                <a href="{{ route('catalog.index') }}" class="btn btn-outline-primary btn-sm">Tampilkan Semua Menu</a>
            </div>
        @else
            <div class="row g-3 g-md-4">
                @foreach ($menus as $menu)
                    <div class="col-6 col-md-4 col-lg-3">
                        <article class="pos-card h-100 overflow-hidden d-flex flex-column {{ $menu->stock <= 0 ? 'menu-card-disabled' : '' }}">
                            <div class="position-relative">
                                @if ($menu->encrypted_filename)
                                    <img src="{{ asset('storage/menus/' . $menu->encrypted_filename) }}"
                                         alt="{{ $menu->name }}"
                                         class="menu-ratio-4-3">
                                @else
                                    <div class="menu-ratio-4-3 d-flex flex-column align-items-center justify-content-center text-muted" style="background-color: #EFE7DA;">
                                        <i class="bi bi-cup-hot fs-1"></i>
                                        <small>Foto menyusul</small>
                                    </div>
                                @endif

                                <span class="badge position-absolute top-0 end-0 m-2 {{ $menu->stock > 0 ? 'badge-status-success' : 'badge-status-danger' }}">
                                    {{ $menu->stock > 0 ? 'Tersedia (' . $menu->stock . ')' : 'Habis' }}
                                </span>
                            </div>

                            <div class="p-3 d-flex flex-column flex-grow-1">
                                <small class="text-muted mb-1">{{ $menu->category->name ?? 'Tanpa Kategori' }}</small>
                                <h2 class="h6 fw-bold mb-1">{{ $menu->name }}</h2>
                                @if ($menu->description)
                                    <p class="text-muted small mb-3 flex-grow-1">{{ Str::limit($menu->description, 65) }}</p>
                                @else
                                    <div class="flex-grow-1"></div>
                                @endif
                                <div class="pt-2 border-top d-flex align-items-center justify-content-between">
                                    <span class="fw-bold text-secondary tabular-nums">
                                        Rp{{ number_format($menu->price, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        @endif
    </main>

    <footer class="border-top py-4 mt-4 text-center text-muted small bg-white">
        <div class="container">
            &copy; {{ date('Y') }} Kedai Kopi Lokal · Sistem Katalog &amp; Kasir UMKM
        </div>
    </footer>
</body>
</html>
