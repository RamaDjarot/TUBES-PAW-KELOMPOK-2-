@extends('layouts.app')

@section('content')
<div class="d-flex flex-column justify-content-center align-items-center py-4" style="min-height: calc(100vh - 3rem);">
    <div class="w-100" style="max-width: 420px;">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="fw-bold text-primary fs-5">
                <i class="bi bi-cup-hot-fill me-1"></i>Kedai Kopi Lokal
            </span>
            <a href="{{ url('/') }}" class="text-decoration-none text-muted small">
                <i class="bi bi-arrow-left"></i> Kembali ke Menu
            </a>
        </div>

        <div class="pos-card p-4 p-md-5">
            <h1 class="h4 fw-bold mb-1">Masuk ke Sistem Kasir</h1>
            <p class="text-muted small mb-4">Khusus Owner dan Kasir</p>

            <form action="{{ route('login.post') }}" method="POST" id="loginForm" novalidate>
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold small">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="nama@kedai.id" autofocus>
                    @error('email')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold small">Kata Sandi</label>
                    <div class="input-group">
                        <input type="password" name="password" id="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Masukkan kata sandi">
                        <button type="button" class="btn btn-outline-secondary" id="togglePassword"
                                aria-label="Tampilkan atau sembunyikan kata sandi">
                            <i class="bi bi-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember"
                           {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label small" for="remember">Ingat saya</label>
                </div>

                <button type="submit" class="btn btn-primary w-100 fw-semibold" style="height: 48px;" id="btnLogin">
                    Masuk
                </button>
            </form>

            <p class="text-center text-muted small mt-3 mb-0">Lupa kata sandi? Hubungi Owner.</p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script type="module">
    const pwd = document.getElementById('password');
    const icon = document.getElementById('toggleIcon');
    document.getElementById('togglePassword').addEventListener('click', () => {
        const show = pwd.type === 'password';
        pwd.type = show ? 'text' : 'password';
        icon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
    });

    document.getElementById('loginForm').addEventListener('submit', () => {
        const btn = document.getElementById('btnLogin');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memeriksa...';
    });
</script>
@endpush
