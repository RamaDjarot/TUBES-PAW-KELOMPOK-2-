@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold mb-0">Katalog Menu</h1>
    @if (auth()->user()->isOwner())
        <a href="{{ route('menus.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Menu
        </a>
    @endif
</div>

<div class="pos-card p-3">
    @if ($menus->isEmpty())
        <div class="text-center py-5 text-muted">
            <i class="bi bi-cup-hot fs-1 d-block mb-2"></i>
            <p class="mb-3">Belum ada menu.</p>
            @if (auth()->user()->isOwner())
                <a href="{{ route('menus.create') }}" class="btn btn-primary">Tambah Menu Pertama</a>
            @endif
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="menusTable">
                <thead>
                    <tr>
                        <th style="width: 72px;">Foto</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th class="text-end">Harga</th>
                        <th>Stok</th>
                        <th style="width: 210px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($menus as $menu)
                        <tr>
                            <td>
                                @if ($menu->encrypted_filename)
                                    <img src="{{ asset('storage/menus/' . $menu->encrypted_filename) }}"
                                         alt="{{ $menu->name }}" class="menu-thumb-56 border">
                                @else
                                    <div class="menu-thumb-56 d-flex align-items-center justify-content-center border text-muted"
                                         style="background-color: #F6F1E9;">
                                        <i class="bi bi-image"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $menu->name }}</td>
                            <td>{{ $menu->category->name }}</td>
                            <td class="text-end tabular-nums">Rp{{ number_format($menu->price, 0, ',', '.') }}</td>
                            <td>
                                @if ($menu->stock > 5)
                                    <span class="badge badge-status-success">{{ $menu->stock }} · Aman</span>
                                @elseif ($menu->stock > 0)
                                    <span class="badge badge-status-warning">{{ $menu->stock }} · Tipis</span>
                                @else
                                    <span class="badge badge-status-danger">0 · Habis</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <button type="button" class="btn btn-outline-secondary btn-sm"
                                            data-bs-toggle="modal" data-bs-target="#modalDetailMenu{{ $menu->id }}">
                                        Detail
                                    </button>
                                    @if (auth()->user()->isOwner())
                                        <a href="{{ route('menus.edit', $menu) }}" class="btn btn-outline-secondary btn-sm">Edit</a>
                                        <form action="{{ route('menus.destroy', $menu) }}" method="POST"
                                              class="form-confirm"
                                              data-title="Hapus {{ $menu->name }}?"
                                              data-text="Data dan fotonya akan dihapus permanen."
                                              data-confirm-text="Ya, Hapus">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

{{-- Modal Detail diletakkan di luar <table> agar HTML valid --}}
@foreach ($menus as $menu)
    <div class="modal fade" id="modalDetailMenu{{ $menu->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">{{ $menu->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @if ($menu->encrypted_filename)
                        <img src="{{ asset('storage/menus/' . $menu->encrypted_filename) }}"
                             alt="{{ $menu->name }}" class="menu-ratio-4-3 rounded mb-3 border">
                    @else
                        <div class="menu-ratio-4-3 rounded mb-3 border d-flex flex-column align-items-center justify-content-center text-muted"
                             style="background-color: #F6F1E9;">
                            <i class="bi bi-image fs-1"></i>
                            <small>Foto menyusul</small>
                        </div>
                    @endif
                    <p class="mb-1"><span class="text-muted">Kategori:</span> <strong>{{ $menu->category->name }}</strong></p>
                    <p class="mb-1"><span class="text-muted">Harga:</span> <strong class="text-secondary">Rp{{ number_format($menu->price, 0, ',', '.') }}</strong></p>
                    <p class="mb-2"><span class="text-muted">Stok:</span> <strong>{{ $menu->stock }}</strong></p>
                    <p class="text-muted small mb-0">{{ $menu->description ?? 'Tidak ada deskripsi.' }}</p>
                </div>
                <div class="modal-footer">
                    @if ($menu->encrypted_filename)
                        <a href="{{ route('menus.download', $menu) }}" class="btn btn-outline-primary">
                            <i class="bi bi-download"></i> Unduh Foto
                        </a>
                    @endif
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endforeach
@endsection

@push('scripts')
<script type="module">
    document.addEventListener('DOMContentLoaded', () => {
        if (document.getElementById('menusTable') && window.DataTable) {
            new window.DataTable('#menusTable', {
                pageLength: 10,
                lengthMenu: [10, 25, 50],
                columnDefs: [{ orderable: false, searchable: false, targets: [0, 5] }],
                language: {
                    search: 'Cari:',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_–_END_ dari _TOTAL_ menu',
                    infoEmpty: 'Tidak ada data',
                    zeroRecords: 'Tidak ada menu yang cocok.',
                    paginate: { previous: '<', next: '>' },
                },
            });
        }
    });
</script>
@endpush
