<nav class="navbar navbar-expand-lg navbar-dark navbar-coffee sticky-top">
    <div class="container-fluid px-3 px-lg-4">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold"
           href="{{ Route::has('home') ? route('home') : url('/') }}">
            <i class="bi bi-cup-hot-fill"></i>
            <span>Kedai Kopi Lokal</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto ms-lg-3 gap-lg-2">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                       href="{{ Route::has('home') ? route('home') : '#' }}">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('orders.create') ? 'active' : '' }}"
                       href="{{ Route::has('orders.create') ? route('orders.create') : '#' }}">Kasir</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('orders.*') && !request()->routeIs('orders.create') ? 'active' : '' }}"
                       href="{{ Route::has('orders.index') ? route('orders.index') : '#' }}">Transaksi</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('menus.*') ? 'active' : '' }}"
                       href="{{ Route::has('menus.index') ? route('menus.index') : '#' }}">Menu</a>
                </li>
                @if (auth()->user()->isOwner())
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}"
                           href="{{ Route::has('categories.index') ? route('categories.index') : '#' }}">Kategori</a>
                    </li>
                @endif
            </ul>

            <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
                <div class="dropdown">
                    <button class="btn btn-sm text-white dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        {{ Str::before(auth()->user()->name, ' ') }}
                        <span class="badge rounded-pill ms-1 {{ auth()->user()->isOwner() ? 'badge-role-owner border border-light' : 'badge-role-kasir' }}">
                            {{ ucfirst(auth()->user()->role) }}
                        </span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="{{ route('profile.index') }}">
                                <i class="bi bi-person me-2"></i>Profil Saya
                            </a>
                        </li>
                    </ul>
                </div>

                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
