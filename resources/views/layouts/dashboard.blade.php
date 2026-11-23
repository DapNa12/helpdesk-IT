<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ config('helpdesk.brand_name') }} {{ config('helpdesk.organization_short') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body>
<a class="skip-link" href="#main-content">Lewati ke konten utama</a>

<div class="d-flex" style="min-height: 100vh;">
    <!-- Desktop Sidebar -->
    <aside class="sidebar-rs d-none d-lg-flex flex-column flex-shrink-0" id="sidebarMain">
        <div class="sidebar-header d-flex align-items-center gap-2 px-3 pt-3 pb-2">
            <button class="sidebar-brand sidebar-brand-toggle w-100 d-flex align-items-center text-white" id="sidebarToggle" type="button"
                    aria-label="Ciutkan sidebar" aria-controls="sidebarMain" aria-expanded="true">
                <span class="brand-mark border-0"><x-icon name="monitor" /></span>
                <span class="sidebar-brand-text fw-bold">{{ config('helpdesk.brand_name') }} <span class="fw-light">{{ config('helpdesk.organization_short') }}</span></span>
            </button>
        </div>

        <nav class="flex-grow-1 overflow-auto py-2">
            <ul class="nav nav-pills flex-column gap-1 px-2">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" title="Dashboard">
                        <x-icon name="gauge" class="nav-icon" /><span class="nav-text">Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('dashboard.articles.index') }}" class="nav-link {{ request()->routeIs('dashboard.articles.*') ? 'active' : '' }}" title="Artikel">
                        <x-icon name="file-text" class="nav-icon" /><span class="nav-text">Artikel</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('dashboard.ratings') }}" class="nav-link {{ request()->routeIs('dashboard.ratings') ? 'active' : '' }}" title="Laporan Rating">
                        <x-icon name="bar-chart-3" class="nav-icon" /><span class="nav-text">Laporan Rating</span>
                    </a>
                </li>
                @if (auth()->user()->isAdmin())
                    <li class="nav-item mt-3">
                        <span class="sidebar-section-label d-block text-uppercase small fw-semibold">Manajemen</span>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('dashboard.categories.index') }}" class="nav-link {{ request()->routeIs('dashboard.categories.*') ? 'active' : '' }}" title="Kategori">
                            <x-icon name="tags" class="nav-icon" /><span class="nav-text">Kategori</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('dashboard.users.index') }}" class="nav-link {{ request()->routeIs('dashboard.users.*') ? 'active' : '' }}" title="Pengguna">
                            <x-icon name="users" class="nav-icon" /><span class="nav-text">Pengguna</span>
                        </a>
                    </li>
                @endif
                <li class="nav-item mt-3">
                    <span class="sidebar-section-label d-block text-uppercase small fw-semibold">Lainnya</span>
                </li>
                <li class="nav-item">
                    <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}" title="Profil Saya"><x-icon name="user-cog" class="nav-icon" /><span class="nav-text">Profil Saya</span></a>
                </li>
            </ul>
        </nav>

        <div class="sidebar-user d-flex align-items-center gap-2 text-white px-3 py-3">
            <x-icon name="circle-user" class="fs-4 flex-shrink-0" />
            <div class="sidebar-user-text small lh-sm">
                <div class="fw-semibold">{{ auth()->user()->name }}</div>
                <div class="text-white-50 text-capitalize">{{ ucfirst(auth()->user()->role) }}</div>
            </div>
        </div>
    </aside>

    <div class="dashboard-main">
        <!-- Mobile Topbar with Offcanvas Trigger -->
        <nav class="navbar navbar-light bg-white border-bottom px-3 py-2 d-lg-none sticky-top">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2 text-dark" href="{{ route('home') }}">
                <span class="brand-mark-sm border-0"><x-icon name="monitor" /></span>
                <span>KB IT <span class="fw-normal text-secondary small">{{ config('helpdesk.organization_short') }}</span></span>
            </a>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center" title="Lihat Website">
                    <x-icon name="globe" />
                </a>
                <button class="btn btn-outline-secondary border-1 d-inline-flex align-items-center justify-content-center" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebarOffcanvas" aria-controls="mobileSidebarOffcanvas" aria-label="Buka menu dashboard">
                    <x-icon name="menu" />
                </button>
            </div>
        </nav>

        <!-- Offcanvas Mobile Drawer -->
        <div class="offcanvas offcanvas-start text-white border-0" tabindex="-1" id="mobileSidebarOffcanvas" aria-labelledby="mobileSidebarOffcanvasLabel" style="width: 280px; background-color: var(--rs-text) !important;">
            <div class="offcanvas-header border-bottom border-secondary border-opacity-25 py-3">
                <div class="d-flex align-items-center gap-2" id="mobileSidebarOffcanvasLabel">
                    <span class="brand-mark border-0"><x-icon name="monitor" /></span>
                    <span class="fw-bold text-white">{{ config('helpdesk.brand_name') }} <span class="fw-light text-white-50">{{ config('helpdesk.organization_short') }}</span></span>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
            </div>
            <div class="offcanvas-body d-flex flex-column p-0">
                <nav class="flex-grow-1 overflow-auto py-3 px-2">
                    <ul class="nav nav-pills flex-column gap-1">
                        <li class="nav-item">
                            <a href="{{ route('dashboard') }}" class="nav-link text-white {{ request()->routeIs('dashboard') ? 'active bg-primary' : '' }}">
                                <x-icon name="gauge" class="me-2" />Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('dashboard.articles.index') }}" class="nav-link text-white {{ request()->routeIs('dashboard.articles.*') ? 'active bg-primary' : '' }}">
                                <x-icon name="file-text" class="me-2" />Artikel
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('dashboard.ratings') }}" class="nav-link text-white {{ request()->routeIs('dashboard.ratings') ? 'active bg-primary' : '' }}">
                                <x-icon name="bar-chart-3" class="me-2" />Laporan Rating
                            </a>
                        </li>
                        @if (auth()->user()->isAdmin())
                            <li class="nav-item mt-3 px-3">
                                <span class="text-uppercase small fw-semibold text-white-50" style="font-size: 0.72rem; letter-spacing: 0.08em;">Manajemen</span>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('dashboard.categories.index') }}" class="nav-link text-white {{ request()->routeIs('dashboard.categories.*') ? 'active bg-primary' : '' }}">
                                    <x-icon name="tags" class="me-2" />Kategori
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('dashboard.users.index') }}" class="nav-link text-white {{ request()->routeIs('dashboard.users.*') ? 'active bg-primary' : '' }}">
                                    <x-icon name="users" class="me-2" />Pengguna
                                </a>
                            </li>
                        @endif
                        <li class="nav-item mt-3 px-3">
                            <span class="text-uppercase small fw-semibold text-white-50" style="font-size: 0.72rem; letter-spacing: 0.08em;">Lainnya</span>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('profile.edit') }}" class="nav-link text-white {{ request()->routeIs('profile.edit') ? 'active bg-primary' : '' }}">
                                <x-icon name="user-cog" class="me-2" />Profil Saya
                            </a>
                        </li>
                    </ul>
                </nav>
                <div class="p-3 border-top border-secondary border-opacity-25 mt-auto bg-black bg-opacity-25">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <x-icon name="circle-user" class="fs-4 text-white" />
                        <div class="lh-sm">
                            <div class="fw-semibold small text-white">{{ auth()->user()->name }}</div>
                            <div class="text-white-50 text-capitalize" style="font-size: 0.75rem;">{{ ucfirst(auth()->user()->role) }}</div>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="mt-2">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger w-100 d-inline-flex align-items-center justify-content-center gap-1">
                            <x-icon name="log-out" /> Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Desktop Topbar -->
        <nav class="dashboard-topbar d-none d-lg-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <div class="d-flex align-items-center gap-2 text-muted small">
                    <a href="{{ route('home') }}" class="text-decoration-none text-muted d-inline-flex align-items-center gap-1"><x-icon name="house" /> Beranda</a>
                    <span class="text-muted">/</span>
                    <span class="text-dark fw-semibold">@yield('breadcrumb', 'Dashboard')</span>
                </div>
                <span class="badge bg-success-subtle text-success border border-success-subtle py-1 px-2.5 rounded-pill small fw-normal d-inline-flex align-items-center gap-1">
                    <span class="rounded-circle bg-success d-inline-block" style="width: 6px; height: 6px;"></span> Sistem IT Aktif
                </span>
            </div>
            <div class="d-flex align-items-center gap-3 ms-auto">
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1.5" title="Buka website publik di tab baru">
                    <x-icon name="globe" class="text-primary" />
                    <span>Lihat Website</span>
                    <x-icon name="arrow-up-right" style="width: 0.8em; height: 0.8em;" />
                </a>
                <div class="vr my-1 text-muted opacity-25"></div>
                <div class="dropdown">
                    <button class="btn btn-sm btn-light border d-flex align-items-center gap-2 py-1 px-2.5 rounded-pill dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="bg-primary-subtle text-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 26px; height: 26px;">
                            <x-icon name="circle-user" />
                        </span>
                        <span class="fw-semibold small text-dark">{{ auth()->user()->name }}</span>
                        <span class="badge text-bg-light border text-muted small text-capitalize ms-0.5">{{ auth()->user()->role }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border mt-1">
                        <li class="dropdown-header small text-muted">Akun Petugas IT</li>
                        <li><a class="dropdown-item d-flex align-items-center gap-2 small" href="{{ route('profile.edit') }}"><x-icon name="user-cog" /> Profil Saya</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item d-flex align-items-center gap-2 small text-danger">
                                    <x-icon name="log-out" /> Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <main id="main-content" class="dashboard-content">
            @include('partials.flash')
            @yield('content')
        </main>
    </div>
</div>

<x-search-modal />

@yield('scripts')

</body>
</html>
