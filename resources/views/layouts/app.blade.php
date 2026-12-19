@php
    $pageTitle = trim($__env->yieldContent('title')) ?: 'Knowledge Base IT';
    $metaDescription = trim($__env->yieldContent('meta_description')) ?: config('helpdesk.brand_description');
    $canonicalUrl = trim($__env->yieldContent('canonical')) ?: url()->current();
    $siteName = config('helpdesk.brand_name').' — '.config('helpdesk.organization');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle }} — {{ config('helpdesk.organization') }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $pageTitle }} — {{ config('helpdesk.organization') }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta name="twitter:card" content="summary">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="d-flex flex-column min-vh-100">
<a class="skip-link" href="#main-content">Lewati ke konten utama</a>

<nav class="navbar navbar-expand-lg navbar-rs sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2.5" href="{{ route('home') }}">
            <span class="brand-mark brand-mark-circle"><x-icon name="monitor" /></span>
            <span class="brand-stack">
                <span class="brand-title">{{ config('helpdesk.brand_name') }}</span>
                <span class="brand-subtitle">{{ config('helpdesk.organization') }}</span>
            </span>
        </a>
        <button class="btn btn-outline-secondary navbar-search-mobile d-lg-none d-inline-flex align-items-center justify-content-center" type="button" data-search-trigger
                title="Buka pencarian (Ctrl+K)" aria-label="Buka pencarian">
            <x-icon name="search" />
        </button>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                aria-controls="mainNavbar" aria-expanded="false" aria-label="Buka menu navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav align-items-lg-center gap-lg-3 ms-lg-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('articles.*') ? 'active-link' : '' }}" href="{{ route('articles.index') }}" @if (request()->routeIs('articles.*')) aria-current="page" @endif>Katalog Panduan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}#alur-praktis">Prosedur</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}#kategori-perangkat">Kategori</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}#bantuan-it">Bantuan</a>
                </li>
                <li class="nav-item d-none d-lg-flex align-items-center">
                    <button type="button" class="navbar-search-icon-btn" data-search-trigger title="Buka pencarian (Ctrl+K)" aria-label="Buka pencarian, tekan Ctrl+K">
                        <x-icon name="search" />
                    </button>
                </li>

                @auth
                    @if (auth()->user()->isAuthor())
                        <li class="nav-item my-2 my-lg-0 ms-lg-2">
                            <a class="btn btn-primary fw-semibold px-3" href="{{ route('dashboard') }}">
                                <x-icon name="gauge" class="me-1" /> Dashboard
                            </a>
                        </li>
                    @endif
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" aria-haspopup="true" aria-expanded="false" data-bs-toggle="dropdown">
                            <x-icon name="circle-user" class="fs-5" /> {{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><x-icon name="user-cog" class="me-2" />Profil Saya</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger"><x-icon name="log-out" class="me-2" />Keluar</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main id="main-content" class="flex-grow-1">
    @include('partials.flash')
    @yield('content')
</main>

<footer class="footer-rs py-5 mt-auto">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="brand-mark bg-white bg-opacity-10 text-white"><x-icon name="monitor" /></span>
                    <div class="footer-brand">{{ config('helpdesk.brand_name') }} — {{ config('helpdesk.organization') }}</div>
                </div>
                <p class="small mb-3" style="max-width: 380px;">
                    {{ config('helpdesk.brand_description') }}
                </p>
            </div>
            <div class="col-6 col-lg-3">
                <div class="fw-semibold text-white small text-uppercase mb-3" style="letter-spacing: 0.06em;">Navigasi</div>
                <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('articles.index') }}">Semua Artikel</a></li>
                    @auth
                        <li><a href="{{ route('profile.edit') }}">Profil Saya</a></li>
                    @endauth
                </ul>
            </div>
            <div class="col-6 col-lg-4">
                <div class="fw-semibold text-white small text-uppercase mb-3" style="letter-spacing: 0.06em;">Departemen IT</div>
                <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                    <li><x-icon name="map-pin" class="me-1" /> {{ config('helpdesk.office_address') }}</li>
                    <li><x-icon name="phone" class="me-1" /> Telepon: {{ config('helpdesk.support_phone') }}</li>
                    <li><a href="mailto:{{ config('helpdesk.support_email') }}"><x-icon name="mail" class="me-1" /> {{ config('helpdesk.support_email') }}</a></li>
                    <li><x-icon name="clock" class="me-1" /> {{ config('helpdesk.office_hours') }}</li>
                </ul>
            </div>
        </div>
        <hr class="my-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small">
            <div>&copy; {{ date('Y') }} {{ config('helpdesk.organization') }} &mdash; Bagian IT</div>
            <div class="text-muted">Dikelola oleh Bagian IT {{ config('helpdesk.organization') }}</div>
        </div>
    </div>
</footer>

<x-search-modal />
<x-ai-chat-widget />

@yield('scripts')
</body>
</html>