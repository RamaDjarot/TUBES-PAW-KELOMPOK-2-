@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h1 class="h3 fw-bold mb-0">Profil Saya</h1>
</div>

<div class="pos-card p-4" style="max-width: 520px;">
    <div class="d-flex align-items-center gap-3 pb-3 border-bottom mb-3">
        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold fs-3"
             style="width: 64px; height: 64px;">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>
        <div>
            <h2 class="h5 fw-bold mb-1">{{ $user->name }}</h2>
            <span class="badge rounded-pill {{ $user->isOwner() ? 'badge-role-owner' : 'badge-role-kasir' }}">
                {{ ucfirst($user->role) }}
            </span>
        </div>
    </div>

    <table class="table table-borderless mb-3">
        <tbody>
            <tr>
                <th class="text-muted fw-normal ps-0" style="width: 120px;">Nama</th>
                <td class="fw-semibold">{{ $user->name }}</td>
            </tr>
            <tr>
                <th class="text-muted fw-normal ps-0">Email</th>
                <td>{{ $user->email }}</td>
            </tr>
            <tr>
                <th class="text-muted fw-normal ps-0">Peran</th>
                <td>{{ ucfirst($user->role) }}</td>
            </tr>
        </tbody>
    </table>

    <p class="text-muted small mb-4">Perlu mengubah data? Hubungi Owner.</p>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-outline-danger w-100 fw-semibold">
            <i class="bi bi-box-arrow-right"></i> Logout
        </button>
    </form>
</div>
@endsection
