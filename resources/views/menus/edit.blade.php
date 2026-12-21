@extends('layouts.app')

@section('content')
<div class="mb-3">
    <a href="{{ route('menus.index') }}" class="text-decoration-none text-muted small">
        <i class="bi bi-arrow-left"></i> Katalog Menu
    </a>
    <h1 class="h3 fw-bold mt-1">Edit Menu</h1>
</div>

<div class="pos-card p-4">
    <form action="{{ route('menus.update', $menu) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold small">Nama Menu *</label>
                    <input type="text" name="name" id="name"
                           value="{{ $errors->any() ? old('name') : $menu->name }}"
                           class="form-control @error('name') is-invalid @enderror">
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="category_id" class="form-label fw-semibold small">Kategori *</label>
                    @php $selected = $errors->any() ? old('category_id') : $menu->category_id; @endphp
                    <select name="category_id" id="category_id"
                            class="form-select @error('category_id') is-invalid @enderror">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $selected == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="price" class="form-label fw-semibold small">Harga (Rp) *</label>
                        <input type="number" name="price" id="price"
                               value="{{ $errors->any() ? old('price') : (int) $menu->price }}"
                               class="form-control tabular-nums @error('price') is-invalid @enderror">
                        @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="stock" class="form-label fw-semibold small">Stok *</label>
                        <input type="number" name="stock" id="stock"
                               value="{{ $errors->any() ? old('stock') : $menu->stock }}"
                               class="form-control tabular-nums @error('stock') is-invalid @enderror">
                        @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-0">
                    <label for="description" class="form-label fw-semibold small">Deskripsi</label>
                    <textarea name="description" id="description" rows="4" class="form-control">{{ $errors->any() ? old('description') : $menu->description }}</textarea>
                </div>
            </div>

            <div class="col-lg-5">
                <label class="form-label fw-semibold small">Foto Produk</label>
                <div class="rounded border d-flex align-items-center justify-content-center overflow-hidden mb-2"
                     style="background-color: #F6F1E9; aspect-ratio: 4/3;">
                    @if ($menu->encrypted_filename)
                        <img id="photoPreview" src="{{ asset('storage/menus/' . $menu->encrypted_filename) }}"
                             alt="{{ $menu->name }}" class="w-100 h-100" style="object-fit: cover;">
                    @else
                        <img id="photoPreview" src="" alt="Pratinjau foto" class="w-100 h-100 d-none" style="object-fit: cover;">
                        <span id="photoPlaceholder" class="text-muted small">Foto menyusul</span>
                    @endif
                </div>
                @if ($menu->original_filename)
                    <small class="text-muted d-block mb-1">File saat ini: <strong>{{ $menu->original_filename }}</strong></small>
                @endif
                <input type="file" name="photo" id="photoInput" accept=".jpg,.jpeg,.png"
                       class="form-control @error('photo') is-invalid @enderror">
                <small class="text-muted d-block mt-1">Kosongkan jika foto tidak diganti. JPG/PNG, maks. 2 MB.</small>
                @error('photo') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>
        </div>

        <hr class="my-4">
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('menus.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
            <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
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
        if (placeholder) placeholder.classList.add('d-none');
    });
</script>
@endpush
