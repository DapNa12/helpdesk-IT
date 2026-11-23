<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') — {{ config('helpdesk.brand_name') }} {{ config('helpdesk.organization_short') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<a class="skip-link" href="#main-content">Lewati ke konten utama</a>

<div class="auth-shell" id="main-content">
    <div style="width: 100%; max-width: 420px;">
        <a href="{{ route('home') }}" class="auth-brand text-decoration-none">
            <span class="brand-mark"><x-icon name="monitor" /></span>
            <div>
                <div class="fw-bold text-dark">{{ config('helpdesk.brand_name') }}</div>
                <div class="small text-muted">{{ config('helpdesk.organization') }}</div>
            </div>
        </a>
        <div class="auth-card">
            @include('partials.flash')
            @yield('content')
        </div>
        <div class="text-center small text-muted mt-4">
            <div>Karyawan dapat menggunakan website secara langsung tanpa login.</div>
            <a href="{{ route('home') }}" class="d-inline-flex align-items-center gap-1 mt-2 text-decoration-none">
                <x-icon name="arrow-left" /> Kembali ke beranda
            </a>
        </div>
    </div>
</div>

</body>
</html>