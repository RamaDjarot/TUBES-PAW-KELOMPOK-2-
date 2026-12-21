<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle ?? 'Kedai Kopi Lokal' }} · Kedai Kopi Lokal</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    @auth
        @include('layouts.nav')
    @endauth

    <main class="container-fluid px-3 px-lg-4 py-4">
        @if (session('error'))
            <div class="alert alert-danger d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-exclamation-circle-fill"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    @if (session('toast'))
        <script type="module">
            document.addEventListener('DOMContentLoaded', () => {
                if (window.Swal) {
                    const data = @json(session('toast'));
                    window.Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: data.icon || 'success',
                        title: data.title,
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true,
                    });
                }
            });
        </script>
    @endif

    @stack('scripts')
</body>
</html>
