@extends('layouts.app')

@section('title', 'Artikel')
@section('meta_description', 'Kumpulan artikel panduan troubleshooting perangkat IT di '.config('helpdesk.organization').'. Cari solusi berdasarkan kata kunci atau kategori.')

@section('content')
    <div class="container py-4">
        <div class="mb-4">
            <x-breadcrumb :items="[['label' => 'Artikel']]" />
        </div>

        <div class="mb-4 pb-2">
            <h1 class="article-title" style="font-size: clamp(1.6rem, 3vw, 2rem);">Daftar Artikel Panduan</h1>
            <p class="article-lede mb-0">Temukan solusi troubleshooting perangkat IT di {{ config('helpdesk.organization_short') }} berdasarkan kategori atau kata kunci.</p>
        </div>

        @php
            $activeFilterCount = ($activeCategory ? 1 : 0) + ($activeTag ? 1 : 0) + ($keyword !== '' ? 1 : 0);
        @endphp

        <div class="row g-4">
            <div class="col-lg-3">
                <form action="{{ route('articles.index') }}" method="GET" class="filter-search mb-3">
                    @if ($activeCategory)
                        <input type="hidden" name="category" value="{{ $activeCategory->slug }}">
                    @endif
                    @if ($activeTag)
                        <input type="hidden" name="tag" value="{{ $activeTag->slug }}">
                    @endif
                    <div class="input-group position-relative">
                        <span class="input-group-text"><x-icon name="search" /></span>
                        <input type="text" name="q" class="form-control" placeholder="Cari artikel&hellip;" aria-label="Cari artikel" value="{{ $keyword }}" autocomplete="off" data-live-search>
                        <button type="submit" class="btn btn-primary">Cari</button>
                    </div>
                </form>

                <button class="btn btn-outline-secondary w-100 d-lg-none d-flex align-items-center justify-content-center gap-2 mb-3"
                        type="button" data-bs-toggle="collapse" data-bs-target="#articleFilters"
                        aria-expanded="false" aria-controls="articleFilters">
                    <x-icon name="funnel" />
                    Filter &amp; Kategori
                    @if ($activeFilterCount > 0)
                        <span class="badge text-bg-primary">{{ $activeFilterCount }}</span>
                    @endif
                </button>

                <div class="collapse d-lg-block" id="articleFilters">
                    <div class="filter-panel article-filter-panel">
                        <div class="filter-title mb-2">Kategori</div>
                        <div class="filter-list">
                            <a href="{{ route('articles.index', array_merge(request()->except(['category', 'page']), ['category' => null])) }}"
                               class="filter-link {{ ! $activeCategory ? 'active' : '' }}">
                                <span>Semua Kategori</span>
                                <span class="count">{{ $categories->sum('articles_count') }}</span>
                            </a>
                            @foreach ($categories as $category)
                                <a href="{{ route('articles.index', array_merge(request()->except(['category', 'page']), ['category' => $category->slug])) }}"
                                   class="filter-link {{ $activeCategory?->id === $category->id ? 'active' : '' }}">
                                    <span class="d-inline-flex align-items-center gap-2">
                                        <x-icon :name="$category->icon" />
                                        {{ $category->name }}
                                    </span>
                                    <span class="count">{{ $category->articles_count }}</span>
                                </a>
                            @endforeach
                        </div>

                        @if ($tags->isNotEmpty())
                            <div class="filter-title mb-2 mt-4">Tag</div>
                            <div class="filter-list">
                                @foreach ($tags as $tag)
                                    <a href="{{ route('articles.index', array_merge(request()->except(['tag', 'page']), ['tag' => $tag->slug])) }}"
                                       class="filter-link {{ $activeTag?->id === $tag->id ? 'active' : '' }}">
                                        <span class="d-inline-flex align-items-center gap-2">
                                            <x-icon name="tags" />
                                            {{ $tag->name }}
                                        </span>
                                        <span class="count">{{ $tag->articles_count }}</span>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-9">
                @if ($keyword !== '' || $activeCategory || $activeTag)
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                        <div class="filter-chips">
                            @if ($activeCategory)
                                <span class="filter-chip">
                                    {{ $activeCategory->name }}
                                    <a href="{{ route('articles.index', array_merge(request()->except(['category', 'page']), ['category' => null])) }}" class="chip-clear" aria-label="Hapus filter kategori"><x-icon name="x" /></a>
                                </span>
                            @endif
                            @if ($activeTag)
                                <span class="filter-chip">
                                    <x-icon name="tags" class="me-1" />{{ $activeTag->name }}
                                    <a href="{{ route('articles.index', array_merge(request()->except(['tag', 'page']), ['tag' => null])) }}" class="chip-clear" aria-label="Hapus filter tag"><x-icon name="x" /></a>
                                </span>
                            @endif
                            @if ($keyword !== '')
                                <span class="filter-chip">
                                    &ldquo;{{ $keyword }}&rdquo;
                                    <a href="{{ route('articles.index', array_merge(request()->except(['q', 'page']), ['q' => null])) }}" class="chip-clear" aria-label="Hapus kata kunci"><x-icon name="x" /></a>
                                </span>
                            @endif
                        </div>
                        <a href="{{ route('articles.index') }}" class="btn btn-sm btn-outline-secondary text-nowrap">Reset</a>
                    </div>
                @endif

                <div class="results-count mb-3">
                    @if ($keyword !== '')
                        {{ number_format($articles->total(), 0, ',', '.') }} hasil untuk &ldquo;{{ $keyword }}&rdquo;
                    @else
                        Menampilkan {{ number_format($articles->total(), 0, ',', '.') }} artikel
                    @endif
                </div>

                @if ($articles->isEmpty())
                    <x-empty-state icon="search-x" title="Panduan belum ditemukan" description="Coba gunakan kata kunci lain (misal: 'kertas', 'printer', 'wifi'), atau hubungi tim IT di {{ config('helpdesk.support_phone') }}."
                                    actionLabel="Reset Pencarian" actionUrl="{{ route('articles.index') }}"
                                    secondaryLabel="Hubungi IT ({{ config('helpdesk.support_phone_label') }})" secondaryUrl="{{ config('helpdesk.support_phone_link') }}" />
                @else
                    <div class="article-list d-flex flex-column">
                        @foreach ($articles as $article)
                            <x-article-row :article="$article" :query="$keyword" />
                        @endforeach
                    </div>

                    <div class="mt-4">
                        {{ $articles->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection