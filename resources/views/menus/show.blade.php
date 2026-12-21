@extends('layouts.app')

@section('content')
<a href="{{ route('menus.index') }}" class="text-decoration-none text-muted small">
    <i class="bi bi-arrow-left"></i> Kembali ke Katalog Menu
</a>
<div class="pos-card p-4 mt-2" style="max-width: 720px;">
    <div class="row g-4">
        <div class="col-md-5">
            @if ($menu->encrypted_filename)
                <img src="{{ asset('storage/menus/' . $menu->encrypted_filename) }}" class="menu-ratio-4-3 rounded border" alt="{{ $menu->name }}">
            @else
                <div class="menu-ratio-4-3 rounded border d-flex flex-column align-items-center justify-content-center text-muted" style="background-color:#F6F1E9;">
                    <i class="bi bi-image fs-1"></i><small>Foto menyusul</small>
                </div>
            @endif
        </div>
        <div class="col-md-7">
            <span class="badge bg-light text-dark border mb-2">{{ $menu->category->name }}</span>
            <h1 class="h4 fw-bold">{{ $menu->name }}</h1>
            <p class="fs-5 fw-bold text-secondary tabular-nums">Rp{{ number_format($menu->price, 0, ',', '.') }}</p>
            <p class="text-muted small">{{ $menu->description ?? 'Tidak ada deskripsi.' }}</p>
            <p class="mb-3">Stok tersedia: <strong>{{ $menu->stock }}</strong></p>
            @if ($menu->encrypted_filename)
                <a href="{{ route('menus.download', $menu) }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-download"></i> Unduh Foto
                </a>
            @endif
        </div>
    </div>
</div>
@endsection
