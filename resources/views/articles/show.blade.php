@extends('layouts.app')

@section('title', $article->title)
@section('meta_description', Str::limit(strip_tags($article->excerpt ?: $article->content), 155))
@section('canonical', route('articles.show', $article->slug))

@push('head')
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $article->title,
            'description' => Str::limit(strip_tags($article->excerpt ?: $article->content), 155),
            'datePublished' => $article->created_at?->toAtomString(),
            'dateModified' => $article->updated_at?->toAtomString(),
            'author' => ['@type' => 'Person', 'name' => $article->author?->name],
            'publisher' => ['@type' => 'Organization', 'name' => config('helpdesk.organization')],
            'articleSection' => $article->category?->name,
            'mainEntityOfPage' => route('articles.show', $article->slug),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>
@endpush

@php
    $readingMinutes = max(1, (int) ceil(str_word_count(strip_tags($article->content)) / 200));
    $breadcrumbItems = array_filter([
        ['label' => 'Artikel', 'url' => route('articles.index')],
        $article->category ? ['label' => $article->category->name, 'url' => route('articles.index', ['category' => $article->category->slug])] : null,
        ['label' => Str::limit($article->title, 40)],
    ]);
@endphp

@section('content')
    <div class="container py-4">
        <div class="mb-4">
            <x-breadcrumb :items="$breadcrumbItems" />
        </div>

        <div class="row g-5">
            <div class="col-lg-8">
                <header>
                    <div class="article-tags mb-3">
                        @if ($article->category)
                            <a href="{{ route('articles.index', ['category' => $article->category->slug]) }}" class="kb-tag kb-tag-link"><x-icon :name="$article->category->icon" class="kb-tag-icon" />{{ $article->category->name }}</a>
                        @endif
                        @foreach ($article->tags as $tag)
                            <a href="{{ route('articles.index', ['tag' => $tag->slug]) }}" class="kb-tag kb-tag-link"><x-icon name="tags" class="kb-tag-icon" />{{ $tag->name }}</a>
                        @endforeach
                    </div>
                    <h1 class="article-title">{{ $article->title }}</h1>
                    @if ($article->excerpt)
                        <p class="article-lede">{{ $article->excerpt }}</p>
                    @endif
                    <div class="article-meta mb-4 pb-4" style="border-bottom: 1px solid var(--rs-border);">
                        <span class="meta-item"><x-icon name="user" />{{ $article->author?->name }}</span>
                        <span class="meta-item"><x-icon name="calendar" />{{ $article->updated_at->format('d M Y') }}</span>
                        <span class="meta-item"><x-icon name="clock" />Baca {{ $readingMinutes }} menit</span>
                        <span class="meta-item"><x-icon name="eye" />{{ number_format($article->views_count, 0, ',', '.') }} dilihat</span>
                        <button type="button" class="btn btn-sm btn-outline-secondary ms-md-auto d-print-none d-inline-flex align-items-center gap-1" data-print-article title="Cetak panduan ini untuk ditempel di ruangan" aria-label="Cetak panduan">
                            <x-icon name="printer" /> Cetak Panduan
                        </button>
                    </div>
                </header>

                <div class="toc-mobile d-lg-none mb-4" hidden>
                    <button class="toc-mobile-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#tocMobilePanel"
                            aria-expanded="false" aria-controls="tocMobilePanel">
                        <span class="d-inline-flex align-items-center gap-2"><x-icon name="list" /> Daftar Isi</span>
                        <x-icon name="chevron-down" class="toc-mobile-chevron" />
                    </button>
                    <div class="collapse" id="tocMobilePanel">
                        <ul class="toc-list toc-list-mobile"></ul>
                    </div>
                </div>

                <article class="article-body">
                    {!! $article->content !!}
                </article>

                @if ($article->images->isNotEmpty())
                    <div class="mt-5">
                        <h2 class="h5 fw-bold mb-3 d-flex align-items-center gap-2"><x-icon name="images" class="text-primary" />Gambar Panduan</h2>
                        <div class="row g-3">
                            @foreach ($article->images as $image)
                                <div class="col-md-6">
                                    <figure class="mb-0">
                                        <img src="{{ asset('storage/'.$image->path) }}" alt="{{ $image->caption ?: $article->title }}" class="img-fluid w-100 article-body-img" loading="lazy" decoding="async">
                                        @if ($image->caption)
                                            <figcaption class="text-muted small mt-2 text-center">{{ $image->caption }}</figcaption>
                                        @endif
                                    </figure>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="rating-panel mt-5">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <x-icon name="thumbs-up" class="text-primary" />
                        <h2 class="h6 fw-bold mb-0">Apakah artikel ini membantu?</h2>
                    </div>
                    @if ($hasRated)
                        <p class="rating-thanks mb-2"><x-icon name="circle-check" />Terima kasih, penilaian Anda telah kami catat.</p>
                        <div class="d-flex align-items-center gap-3 text-muted small">
                            <span class="d-inline-flex align-items-center gap-1"><x-icon name="thumbs-up" class="text-success" /> {{ $article->helpfulCount() }} menganggap membantu</span>
                            <span class="d-inline-flex align-items-center gap-1"><x-icon name="thumbs-down" class="text-danger" /> {{ $article->notHelpfulCount() }} menganggap tidak membantu</span>
                        </div>
                    @else
                        <p class="small text-muted mb-3">Tidak perlu login. Dengan memberi penilaian, Anda membantu staf IT meningkatkan kualitas panduan.</p>
                        <div class="d-flex gap-3">
                            <button type="button" class="btn btn-outline-success btn-rating" data-helpful="1" data-article="{{ $article->id }}">
                                <x-icon name="thumbs-up" /> Membantu ({{ $article->helpfulCount() }})
                            </button>
                            <button type="button" class="btn btn-outline-danger btn-rating" data-helpful="0" data-article="{{ $article->id }}">
                                <x-icon name="thumbs-down" /> Tidak Membantu ({{ $article->notHelpfulCount() }})
                            </button>
                        </div>
                    @endif

                    <div class="progress mt-3" style="height: 8px;">
                        <div class="progress-bar bg-success" style="width: {{ $article->helpfulPercentage() }}%"></div>
                    </div>
                    <div class="small text-muted mt-1">{{ $article->helpfulPercentage() }}% pengguna merasa artikel ini membantu</div>
                </div>

                <div class="article-help mt-4">
                    <span class="article-help-icon"><x-icon name="phone-call" /></span>
                    <div>
                        <div class="fw-semibold">Langkah di atas belum menyelesaikan kendala?</div>
                        <div class="small text-muted">Tim IT siap membantu di <strong>{{ config('helpdesk.support_phone') }}</strong></div>
                    </div>
                    <a href="{{ config('helpdesk.support_phone_link') }}" class="btn btn-sm btn-primary ms-auto text-nowrap">
                        <x-icon name="phone" class="me-1" /> Hubungi {{ config('helpdesk.support_phone_label') }}
                    </a>
                </div>

                <form id="rating-form" method="POST" class="d-none">
                    @csrf
                    <input type="hidden" name="helpful" id="rating-helpful">
                </form>
            </div>

            <div class="col-lg-4">
                <div class="d-flex flex-column gap-4" style="position: sticky; top: 80px;">
                    <div class="toc-wrap d-none d-lg-block" hidden>
                        <div class="toc-card">
                            <div class="toc-title">Pada Halaman Ini</div>
                            <ul class="toc-list"></ul>
                        </div>
                    </div>

                    @if ($related->isNotEmpty())
                        <div class="card kb-aside-card">
                            <div class="card-body">
                                <div class="d-flex align-items-center gap-2 mb-3">
                                    <x-icon name="layout-grid" class="text-primary" />
                                    <h2 class="h6 fw-bold mb-0">Artikel Terkait</h2>
                                </div>
                                <div class="d-flex flex-column">
                                    @foreach ($related as $item)
                                        <a href="{{ route('articles.show', $item->slug) }}" class="text-decoration-none py-2 {{ ! $loop->last ? 'border-bottom' : '' }}">
                                            <div class="fw-semibold small text-dark" style="line-height: 1.4;">{{ $item->title }}</div>
                                            <div class="text-muted small mt-1 d-flex align-items-center gap-1">
                                                <x-icon name="eye" /> {{ number_format($item->views_count, 0, ',', '.') }} dilihat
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
    </div>
@endsection

@section('scripts')
    <script>
        document.querySelectorAll('.btn-rating').forEach(button => {
            button.addEventListener('click', function () {
                const form = document.getElementById('rating-form');
                const articleId = this.dataset.article;
                form.action = `/artikel/${articleId}/rating`;
                document.getElementById('rating-helpful').value = this.dataset.helpful;
                form.submit();
            });
        });
    </script>
@endsection