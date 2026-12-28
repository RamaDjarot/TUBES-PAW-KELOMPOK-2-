@extends('layouts.app')

@section('content')
<div class="d-flex flex-column align-items-center py-3 py-md-4">
    <h1 class="h3 fw-bold text-center mb-4">Profil Saya</h1>

    <div class="pos-card w-100 p-4 p-md-5" style="max-width: 540px;">
        <div class="d-flex align-items-center gap-3 pb-4 border-bottom mb-3">
            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold fs-3 flex-shrink-0"
                 style="width: 64px; height: 64px;">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <h2 class="h5 fw-bold mb-1">{{ $user->name }}</h2>
                <span class="badge rounded-2 px-2 py-1 {{ $user->isOwner() ? 'badge-role-owner' : 'badge-role-kasir' }}">
                    {{ ucfirst($user->role) }}
                </span>
            </div>
        </div>

        <table class="table table-borderless align-middle mb-3 bg-transparent" style="--bs-table-bg: transparent;">
            <tbody>
                <tr>
                    <th class="text-muted fw-normal ps-0 py-2 bg-transparent" style="width: 115px;">Nama</th>
                    <td class="px-0 py-2 bg-transparent">{{ $user->name }}</td>
                </tr>
                <tr>
                    <th class="text-muted fw-normal ps-0 py-2 bg-transparent">Email</th>
                    <td class="px-0 py-2 bg-transparent">{{ $user->email }}</td>
                </tr>
                <tr>
                    <th class="text-muted fw-normal ps-0 py-2 bg-transparent">Peran</th>
                    <td class="px-0 py-2 bg-transparent">{{ ucfirst($user->role) }}</td>
                </tr>
            </tbody>
        </table>

        <p class="text-muted small mb-4">Perlu mengubah data? Hubungi Owner.</p>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-danger w-100 py-2 fw-semibold">
                Logout
            </button>
        </form>
    </div>
</div>
@endsection
