@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold mb-0">Kategori Menu</h1>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreateCategory">
        <i class="bi bi-plus-lg"></i> Tambah Kategori
    </button>
</div>

<div class="pos-card p-3">
    @if ($categories->isEmpty())
        <div class="text-center py-5 text-muted">
            <i class="bi bi-tags fs-1 d-block mb-2"></i>
            <p class="mb-3">Belum ada kategori.</p>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreateCategory">
                Tambah Kategori
            </button>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Slug</th>
                        <th>Deskripsi</th>
                        <th class="text-end">Menu</th>
                        <th style="width: 170px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td class="fw-semibold">{{ $category->name }}</td>
                            <td class="text-muted"><code>{{ $category->slug }}</code></td>
                            <td>{{ $category->description ?? '-' }}</td>
                            <td class="text-end tabular-nums">{{ $category->menus_count }}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-outline-secondary btn-sm"
                                            data-bs-toggle="modal" data-bs-target="#modalEditCategory{{ $category->id }}">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>
                                    <form action="{{ route('categories.destroy', $category) }}" method="POST"
                                          class="form-confirm"
                                          data-title="Hapus kategori {{ $category->name }}?"
                                          data-text="Kategori akan dihapus permanen."
                                          data-confirm-text="Ya, Hapus">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            <i class="bi bi-trash3"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        {{-- Modal Edit Kategori --}}
                        <div class="modal fade" id="modalEditCategory{{ $category->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <form action="{{ route('categories.update', $category) }}" method="POST" class="modal-content">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold">Edit Kategori</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold small">Nama Kategori *</label>
                                            <input type="text" name="name" class="form-control slug-source"
                                                   data-target="editSlugPreview{{ $category->id }}"
                                                   value="{{ session('open_modal') === 'edit-'.$category->id ? old('name') : $category->name }}">
                                            @if (session('open_modal') === 'edit-'.$category->id)
                                                @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                            @endif
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold small">Pratinjau Slug</label>
                                            <input type="text" class="form-control bg-light" id="editSlugPreview{{ $category->id }}"
                                                   value="{{ $category->slug }}" readonly>
                                        </div>
                                        <div class="mb-0">
                                            <label class="form-label fw-semibold small">Deskripsi</label>
                                            <textarea name="description" class="form-control" rows="2">{{ session('open_modal') === 'edit-'.$category->id ? old('description') : $category->description }}</textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

{{-- Modal Tambah Kategori --}}
<div class="modal fade" id="modalCreateCategory" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('categories.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nama Kategori *</label>
                    <input type="text" name="name" class="form-control slug-source" data-target="createSlugPreview"
                           value="{{ session('open_modal') === 'create' ? old('name') : '' }}" placeholder="Contoh: Manual Brew">
                    @if (session('open_modal') === 'create')
                        @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    @endif
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Pratinjau Slug</label>
                    <input type="text" class="form-control bg-light" id="createSlugPreview" readonly>
                </div>
                <div class="mb-0">
                    <label class="form-label fw-semibold small">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Keterangan singkat kategori">{{ session('open_modal') === 'create' ? old('description') : '' }}</textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script type="module">
    const toSlug = (str) => str.toLowerCase().trim().replace(/[^a-z0-9\s-]/g, '').replace(/\s+/g, '-');
    document.querySelectorAll('.slug-source').forEach((input) => {
        input.addEventListener('input', () => {
            const target = document.getElementById(input.dataset.target);
            if (target) target.value = toSlug(input.value);
        });
    });

    @if (session('open_modal') === 'create')
        document.addEventListener('DOMContentLoaded', () => {
            new window.bootstrap.Modal('#modalCreateCategory').show();
        });
    @elseif (str_starts_with(session('open_modal', ''), 'edit-'))
        document.addEventListener('DOMContentLoaded', () => {
            const id = "{{ str_replace('edit-', '', session('open_modal', '')) }}";
            const el = document.getElementById('modalEditCategory' + id);
            if (el) new window.bootstrap.Modal(el).show();
        });
    @endif
</script>
@endpush
