@extends('layouts.dashboard')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@push('head')
    @vite('resources/js/chart.js')
@endpush

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-0">Dashboard</h1>
            <p class="text-muted small mb-0">Ringkasan kinerja knowledge base {{ config('helpdesk.organization_short') }}.</p>
        </div>
        <a href="{{ route('dashboard.articles.create') }}" class="btn btn-primary"><x-icon name="plus" class="me-1" />Artikel Baru</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <a href="{{ route('dashboard.articles.index') }}" class="stat-card-link">
                <div class="card stat-card border-0 h-100 rounded-4">
                    <div class="card-body d-flex align-items-center gap-3">
                        <span class="stat-icon bg-primary-subtle text-primary"><x-icon name="file-text" /></span>
                        <div>
                            <div class="text-muted small">Total Artikel</div>
                            <div class="stat-value">{{ number_format($totalArticles, 0, ',', '.') }}</div>
                            <div class="small text-muted">{{ $publishedCount }} terbit &middot; {{ $draftCount }} draft</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="{{ route('dashboard.articles.index') }}" class="stat-card-link">
                <div class="card stat-card border-0 h-100 rounded-4">
                    <div class="card-body d-flex align-items-center gap-3">
                        <span class="stat-icon bg-info-subtle text-info"><x-icon name="eye" /></span>
                        <div>
                            <div class="text-muted small">Total Dilihat</div>
                            <div class="stat-value">{{ number_format($totalViews, 0, ',', '.') }}</div>
                            <div class="small text-muted">akumulasi views artikel</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="{{ route('dashboard.ratings') }}" class="stat-card-link">
                <div class="card stat-card border-0 h-100 rounded-4">
                    <div class="card-body d-flex align-items-center gap-3">
                        <span class="stat-icon bg-success-subtle text-success"><x-icon name="thumbs-up" /></span>
                        <div>
                            <div class="text-muted small">Penilaian Masuk</div>
                            <div class="stat-value">{{ number_format($totalRatings, 0, ',', '.') }}</div>
                            <div class="small text-success">{{ number_format($helpfulRatings, 0, ',', '.') }} menganggap membantu</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="{{ route('dashboard.ratings') }}" class="stat-card-link">
                <div class="card stat-card border-0 h-100 rounded-4">
                    <div class="card-body d-flex align-items-center gap-3">
                        <span class="stat-icon bg-warning-subtle text-warning"><x-icon name="trophy" /></span>
                        <div>
                            <div class="text-muted small">Tingkat Bermanfaat</div>
                            <div class="stat-value">{{ $totalRatings > 0 ? round(($helpfulRatings / $totalRatings) * 100) : 0 }}%</div>
                            <div class="small text-success fw-medium d-inline-flex align-items-center gap-1"><x-icon name="circle-check" /> Mandiri Selesai</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-lg-8">
            <div class="card border-0 h-100 rounded-4">
                <div class="d-flex align-items-center justify-content-between px-4 pt-4 pb-3 border-bottom">
                    <h2 class="h6 fw-bold mb-0 d-flex align-items-center gap-2"><x-icon name="bar-chart-3" class="text-primary" />Artikel Paling Banyak Dilihat</h2>
                    <a href="{{ route('dashboard.articles.index') }}" class="small text-decoration-none">Lihat semua <x-icon name="arrow-right" /></a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="px-4">#</th>
                                    <th>Judul Panduan</th>
                                    <th>Kategori</th>
                                    <th class="text-center">Dilihat</th>
                                    <th class="text-center">Rating</th>
                                    <th class="text-end px-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($popularArticles as $index => $article)
                                    <tr>
                                        <td class="fw-bold text-primary px-4">{{ $index + 1 }}</td>
                                        <td class="fw-semibold small">
                                            <a href="{{ route('articles.show', $article->slug) }}" target="_blank" rel="noopener" class="text-decoration-none text-dark d-inline-flex align-items-center gap-1" title="Buka panduan publik">
                                                <span>{{ Str::limit($article->title, 42) }}</span>
                                                <x-icon name="arrow-up-right" class="text-muted" style="width: 0.85em; height: 0.85em;" />
                                            </a>
                                        </td>
                                        <td><span class="badge text-bg-light border">{{ $article->category?->name }}</span></td>
                                        <td class="text-center text-muted small">{{ number_format($article->views_count, 0, ',', '.') }}</td>
                                        <td class="text-center">
                                            <span class="badge text-bg-success"><x-icon name="thumbs-up" /> {{ $article->helpful_count }}</span>
                                            <span class="badge text-bg-danger"><x-icon name="thumbs-down" /> {{ $article->not_helpful_count }}</span>
                                        </td>
                                        <td class="text-end px-4">
                                            <a href="{{ route('dashboard.articles.edit', $article) }}" class="btn btn-sm btn-outline-primary py-0 px-2" title="Edit panduan" aria-label="Edit artikel {{ $article->title }}">
                                                <x-icon name="pencil" style="width: 0.85em; height: 0.85em;" /> Edit
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 h-100 rounded-4">
                <div class="d-flex align-items-center justify-content-between px-4 pt-4 pb-3 border-bottom">
                    <h2 class="h6 fw-bold mb-0 d-flex align-items-center gap-2"><x-icon name="layers" class="text-info" />Artikel per Kategori</h2>
                    <span class="badge text-bg-light border">{{ $articlesPerCategory->count() }} kategori</span>
                </div>
                <div class="card-body">
                    <div style="height: 260px; position: relative;">
                        <canvas id="articlesPerCategoryChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card border-0 h-100 rounded-4">
                <div class="d-flex align-items-center justify-content-between px-4 pt-4 pb-3 border-bottom">
                    <h2 class="h6 fw-bold mb-0 d-flex align-items-center gap-2"><x-icon name="thumbs-up" class="text-success" />Tingkat Bermanfaat per Kategori</h2>
                    <span class="small text-muted">{{ round(($helpfulRatings / max($totalRatings, 1)) * 100) }}% rata-rata</span>
                </div>
                <div class="card-body p-4">
                    @forelse ($helpfulnessPerCategory as $item)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="fw-semibold">{{ $item['name'] }}</span>
                                <span class="text-muted">{{ $item['persentase'] }}%</span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar {{ $item['persentase'] >= 70 ? 'bg-success' : ($item['persentase'] >= 50 ? 'bg-warning' : 'bg-danger') }}"
                                     style="width: {{ $item['persentase'] }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted small">Belum ada data rating.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 h-100 rounded-4">
                <div class="d-flex align-items-center justify-content-between px-4 pt-4 pb-3 border-bottom">
                    <h2 class="h6 fw-bold mb-0 d-flex align-items-center gap-2"><x-icon name="history" class="text-warning" />Artikel Terbaru</h2>
                    <a href="{{ route('dashboard.articles.index') }}" class="small text-decoration-none">Lihat semua</a>
                </div>
                <ul class="list-group list-group-flush">
                    @forelse ($recentArticles as $article)
                        <li class="list-group-item d-flex justify-content-between align-items-center gap-2 px-4 py-3">
                            <div style="min-width: 0;">
                                <div class="fw-semibold small text-truncate">{{ Str::limit($article->title, 42) }}</div>
                                <div class="small text-muted">{{ $article->created_at->diffForHumans() }}</div>
                            </div>
                            <span class="badge {{ $article->status === 'published' ? 'text-bg-success' : 'text-bg-secondary' }} flex-shrink-0">{{ $article->status === 'published' ? 'Terbit' : 'Draft' }}</span>
                        </li>
                    @empty
                        <li class="list-group-item text-muted small text-center py-4">Belum ada artikel.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    @if ($articlesPerCategory->isNotEmpty())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const ctx = document.getElementById('articlesPerCategoryChart');
                if (!ctx) return;

                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: {!! Js::from($articlesPerCategory->pluck('name')) !!},
                        datasets: [
                            {
                                label: 'Total',
                                data: {!! Js::from($articlesPerCategory->pluck('total')) !!},
                                backgroundColor: 'rgba(37, 99, 235, 0.75)',
                                borderRadius: 6,
                                barPercentage: 0.55,
                                categoryPercentage: 0.6,
                            },
                            {
                                label: 'Terbit',
                                data: {!! Js::from($articlesPerCategory->pluck('published')) !!},
                                backgroundColor: 'rgba(96, 165, 250, 0.75)',
                                borderRadius: 6,
                                barPercentage: 0.55,
                                categoryPercentage: 0.6,
                            },
                        ],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: { boxWidth: 12, boxHeight: 12, usePointStyle: true, pointStyle: 'circle', padding: 16 },
                            },
                        },
                        scales: {
                            y: { beginAtZero: true, ticks: { precision: 0 } },
                        },
                    },
                });
            });
        </script>
    @endif
@endsection