@extends('layouts.app')

@section('content')
<div class="mb-3">
    <a href="{{ route('menus.index') }}" class="text-decoration-none text-muted small">
        <i class="bi bi-arrow-left"></i> Katalog Menu
    </a>
    <h1 class="h3 fw-bold mt-1">Tambah Menu</h1>
</div>

@if ($categories->isEmpty())
    <div class="alert alert-warning">
        Buat kategori dulu. <a href="{{ route('categories.index') }}" class="fw-semibold">Ke Halaman Kategori</a>
    </div>
@endif

<div class="pos-card p-4">
    <form action="{{ route('menus.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold small">Nama Menu *</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}"
                           class="form-control @error('name') is-invalid @enderror"
                           placeholder="Contoh: Kopi Susu Aren">
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="category_id" class="form-label fw-semibold small">Kategori *</label>
                    <select name="category_id" id="category_id"
                            class="form-select @error('category_id') is-invalid @enderror">
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="price" class="form-label fw-semibold small">Harga (Rp) *</label>
                        <input type="number" name="price" id="price" value="{{ old('price') }}"
                               class="form-control tabular-nums @error('price') is-invalid @enderror"
                               placeholder="22000">
                        @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="stock" class="form-label fw-semibold small">Stok *</label>
                        <input type="number" name="stock" id="stock" value="{{ old('stock', 0) }}"
                               class="form-control tabular-nums @error('stock') is-invalid @enderror">
                        @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-0">
                    <label for="description" class="form-label fw-semibold small">Deskripsi</label>
                    <textarea name="description" id="description" rows="4" class="form-control"
                              placeholder="Jelaskan rasa dan komposisi singkat">{{ old('description') }}</textarea>
                </div>
            </div>

            <div class="col-lg-5">
                <label class="form-label fw-semibold small">Foto Produk</label>
                <div class="rounded border d-flex align-items-center justify-content-center overflow-hidden mb-2"
                     style="background-color: #F6F1E9; border-style: dashed !important; aspect-ratio: 4/3;">
                    <img id="photoPreview" src="" alt="Pratinjau foto" class="w-100 h-100 d-none" style="object-fit: cover;">
                    <span id="photoPlaceholder" class="text-muted small">Pratinjau foto</span>
                </div>
                <input type="file" name="photo" id="photoInput" accept=".jpg,.jpeg,.png"
                       class="form-control @error('photo') is-invalid @enderror">
                <small class="text-muted d-block mt-1">JPG atau PNG, maksimal 2 MB.</small>
                @if ($errors->any())
                    <small class="text-danger d-block">Jika sebelumnya sudah memilih foto, silakan pilih ulang.</small>
                @endif
                @error('photo') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>
        </div>

        <hr class="my-4">
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('menus.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
            <button type="submit" class="btn btn-primary px-4">Simpan Menu</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script type="module">
    const input = document.getElementById('photoInput');
    const preview = document.getElementById('photoPreview');
    const placeholder = document.getElementById('photoPlaceholder');
    input.addEventListener('change', () => {
        const file = input.files[0];
        if (!file) return;
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('d-none');
        placeholder.classList.add('d-none');
    });
</script>
@endpush
