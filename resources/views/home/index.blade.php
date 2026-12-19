@extends('layouts.app')

@section('title', 'Pusat Panduan Mandiri IT')
@section('meta_description', 'Panduan perbaikan mandiri kendala komputer, printer macet, jaringan, dan aplikasi '.config('helpdesk.organization_short').' saat tim IT sedang di lapangan.')

@section('content')
    <section class="hero-split">
        <div class="container">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-7">
                    <div class="hero-split-copy">
                        <h1>
                            Layanan Panduan Mandiri IT<br>
                            {{ config('helpdesk.organization') }}
                        </h1>
                        <p class="hero-split-desc">
                            Mengalami kendala perangkat di lingkungan {{ config('helpdesk.organization_short') }}? Telusuri daftar panduan perbaikan mandiri perangkat IT berdasarkan gejala kerusakan, kategori alat, atau kata kunci kendala.
                        </p>

                        <form action="{{ route('articles.index') }}" method="GET" role="search" class="hero-split-form">
                            <label for="hero-search" class="visually-hidden">Cari Kendala Yang Anda Alami</label>
                            <div class="hero-split-search-row">
                                <div class="search-hero-field hero-split-input-box position-relative">
                                    <x-icon name="search" class="search-hero-icon" />
                                    <input type="text"
                                           id="hero-search"
                                           name="q"
                                           class="search-hero-input"
                                           maxlength="120"
                                           placeholder="Masukkan kata kunci kendala, perangkat, atau kategori..."
                                           aria-label="Cari Kendala Yang Anda Alami"
                                           autocomplete="off"
                                           data-live-search>
                                </div>
                                <button type="submit" class="btn btn-primary hero-split-submit">Cari Panduan</button>
                            </div>
                        </form>

                        <div class="mt-2.5">
                            <button type="button" class="hero-ai-link" data-open-ai-chat>
                                <x-icon name="sparkles" />
                                <span>Tanya kendala langsung dengan Asisten AI {{ config('helpdesk.brand_name') }}</span>
                            </button>
                        </div>

                        <div class="hero-split-stats">
                            <div class="hero-stat-item">
                                <div class="hero-stat-value">{{ number_format($totalArticles, 0, ',', '.') }}</div>
                                <div class="hero-stat-label">Panduan tersedia</div>
                            </div>
                            <div class="hero-stat-item">
                                <div class="hero-stat-value">{{ number_format($totalCategories, 0, ',', '.') }}</div>
                                <div class="hero-stat-label">Kategori perangkat</div>
                            </div>
                            <div class="hero-stat-item">
                                <div class="hero-stat-value">{{ number_format($helpfulCount, 0, ',', '.') }}</div>
                                <div class="hero-stat-label">Terbantu mandiri</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="hero-split-media">
                        <img src="{{ asset(config('helpdesk.hero_image', 'images/rs-melati.jpg')) }}"
                             alt="Gedung {{ config('helpdesk.organization') }}"
                             class="hero-split-img"
                             loading="eager"
                             decoding="async">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Panduan Terbaru & Terpopuler -->
    <section class="article-section article-section-alt" id="panduan-terbaru">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-8">
                    <div class="section-head">
                        <div>
                            <h2>Panduan Perbaikan Terbaru <span class="section-sub">Solusi kendala teknis terbaru yang dirilis oleh tim IT {{ config('helpdesk.organization_short') }}.</span></h2>
                        </div>
                        <a href="{{ route('articles.index') }}" class="section-link">Lihat semua <x-icon name="arrow-right" /></a>
                    </div>
                    <div class="article-list d-flex flex-column">
                        @forelse ($recentArticles as $article)
                            <x-article-row :article="$article" />
                        @empty
                            <x-empty-state icon="file-text" title="Belum ada artikel" description="Panduan belum tersedia. Tim IT akan segera menambahkannya." />
                        @endforelse
                    </div>
                </div>
                <div class="col-lg-4">
                    @if ($popularArticles->isNotEmpty())
                        <div class="card kb-aside-card">
                            <div class="card-body">
                                <div class="d-flex align-items-center gap-2 mb-3">
                                    <x-icon name="flame" class="text-danger" />
                                    <h2 class="h6 fw-bold mb-0">Paling Sering Terjadi</h2>
                                </div>
                                <div class="d-flex flex-column">
                                    @foreach ($popularArticles as $index => $article)
                                        <a href="{{ route('articles.show', $article->slug) }}" class="text-decoration-none py-2 {{ ! $loop->last ? 'border-bottom' : '' }}">
                                            <div class="d-flex align-items-center gap-3">
                                                <span class="fw-bold {{ $index < 3 ? 'text-primary' : 'text-secondary' }}" style="font-size: 0.9rem;">
                                                    {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                                </span>
                                                <span class="fw-semibold small text-dark" style="line-height: 1.4;">{{ $article->title }}</span>
                                            </div>
                                            <div class="d-flex align-items-center gap-2 text-muted small ps-4 ms-4 mt-1">
                                                <x-icon name="eye" />
                                                {{ number_format($article->views_count, 0, ',', '.') }} kali dibaca
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Kategori Perangkat -->
    <section class="category-section category-section-surface" id="kategori-perangkat">
        <div class="container">
            <div class="section-head">
                <div>
                    <div class="section-kicker">Pilih Berdasarkan Perangkat</div>
                    <h2>Kategori Kendala <span class="section-sub">Klik jenis alat yang sedang bermasalah untuk melihat panduan perbaikannya</span></h2>
                </div>
                <a href="{{ route('articles.index') }}" class="section-link">Semua panduan <x-icon name="arrow-right" /></a>
            </div>
            @if ($categories->isNotEmpty())
                @php
                    $categoryThemes = [
                        'printer' => ['icon_bg' => '#eff6ff', 'icon_color' => '#2563eb', 'badge_bg' => '#dbeafe', 'badge_text' => '#1d4ed8'],
                        'komputer-pc' => ['icon_bg' => '#f5f3ff', 'icon_color' => '#7c3aed', 'badge_bg' => '#ede9fe', 'badge_text' => '#6d28d9'],
                        'jaringan' => ['icon_bg' => '#ecfdf5', 'icon_color' => '#059669', 'badge_bg' => '#d1fae5', 'badge_text' => '#065f46'],
                        'software-sistem-operasi' => ['icon_bg' => '#fff7ed', 'icon_color' => '#ea580c', 'badge_bg' => '#ffedd5', 'badge_text' => '#9a3412'],
                        'perangkat-lainnya' => ['icon_bg' => '#fdf2f8', 'icon_color' => '#db2777', 'badge_bg' => '#fce7f3', 'badge_text' => '#be185d'],
                    ];
                @endphp
                <div class="category-grid">
                    @foreach ($categories as $category)
                        @php
                            $theme = $categoryThemes[$category->slug] ?? [
                                'icon_bg' => '#eff6ff',
                                'icon_color' => '#2563eb',
                                'badge_bg' => '#dbeafe',
                                'badge_text' => '#1d4ed8'
                            ];
                        @endphp
                        <a href="{{ route('articles.index', ['category' => $category->slug]) }}" class="category-card">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <span class="cat-icon" style="background-color: {{ $theme['icon_bg'] }}; color: {{ $theme['icon_color'] }};">
                                    <x-icon :name="$category->icon" />
                                </span>
                                <span class="badge rounded-pill cat-badge" style="background-color: {{ $theme['badge_bg'] }}; color: {{ $theme['badge_text'] }};">
                                    {{ $category->articles_count }} panduan
                                </span>
                            </div>
                            <span class="cat-name">{{ $category->name }}</span>
                            @if ($category->description)
                                <span class="cat-desc">{{ $category->description }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            @else
                <x-empty-state icon="tags" title="Belum ada kategori" description="Kategori panduan akan segera ditambahkan oleh tim IT." />
            @endif
        </div>
    </section>

    <!-- Alur Perbaikan Mandiri & Kontak Bantuan -->
    <section class="usage-guide usage-guide-alt" id="alur-praktis">
        <div class="container">
            <div class="usage-guide-head">
                <div>
                    <div class="section-kicker">Alur Praktis</div>
                    <h2>Perbaiki mandiri dalam 3 langkah mudah</h2>
                </div>
                <p class="usage-guide-note mb-0">Dirancang sederhana dan aman untuk seluruh staf rumah sakit tanpa perlu keahlian teknis.</p>
            </div>
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="usage-step bg-white">
                        <span class="usage-step-number" aria-hidden="true">01</span>
                        <span class="usage-step-icon"><x-icon name="search" /></span>
                        <div>
                            <h3>1. Pilih Kendala</h3>
                            <p>Ketik gejala kerusakan pada kolom pencarian atau klik kategori perangkat di atas.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="usage-step bg-white">
                        <span class="usage-step-number" aria-hidden="true">02</span>
                        <span class="usage-step-icon"><x-icon name="book-open" /></span>
                        <div>
                            <h3>2. Ikuti Panduan Praktis</h3>
                            <p>Buka panduan yang sesuai, ikuti instruksi bergambar langkah demi langkah dengan hati-hati.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="usage-step bg-white">
                        <span class="usage-step-number" aria-hidden="true">03</span>
                        <span class="usage-step-icon"><x-icon name="circle-check" /></span>
                        <div>
                            <h3>3. Selesai &amp; Lanjut Bekerja</h3>
                            <p>Perangkat siap digunakan kembali! Jika kendala belum teratasi, tim IT siap dihubungi.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="help-cta-inner mt-5" id="bantuan-it">
                <span class="help-cta-icon"><x-icon name="phone-call" /></span>
                <div class="help-cta-copy">
                    <h2>Sudah coba panduan tapi kendala belum selesai?</h2>
                    <p class="mb-2">Jika kendala membutuhkan penanganan perangkat keras atau penggantian sparepart, tim IT siap meluncur ke ruangan Anda.</p>
                    <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
                        <span class="badge bg-white text-primary border border-primary-subtle py-1.5 px-2.5">
                            <x-icon name="phone" class="me-1" /> Telepon Ruangan: <strong>{{ config('helpdesk.support_phone') }}</strong>
                        </span>
                        <span class="badge bg-white text-secondary border py-1.5 px-2.5">
                            <x-icon name="clock" class="me-1" /> {{ config('helpdesk.office_hours') }}
                        </span>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2 ms-lg-auto mt-3 mt-lg-0">
                    <a href="{{ config('helpdesk.support_phone_link') }}" class="btn btn-primary d-inline-flex align-items-center">
                        <x-icon name="phone" class="me-1" /> Hubungi {{ config('helpdesk.support_phone_label') }}
                    </a>
                    <a href="mailto:{{ config('helpdesk.support_email') }}" class="btn btn-outline-primary d-inline-flex align-items-center">
                        <x-icon name="mail" class="me-1" /> Kirim Email
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
