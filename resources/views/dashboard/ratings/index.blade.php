@extends('layouts.dashboard')

@section('title', 'Laporan Rating')
@section('breadcrumb', 'Laporan Rating')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h4 fw-bold mb-0">Laporan Penilaian Artikel</h1>
            <p class="text-muted small mb-0">Rekapitulasi rating &ldquo;apakah artikel ini membantu&rdquo; per artikel.</p>
        </div>
    </div>

    <div class="card border-0 rounded-4">
        <div class="card-body">
            <form action="{{ route('dashboard.ratings') }}" method="GET" class="row g-2 mb-3">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text"><x-icon name="search" /></span>
                        <input type="text" name="q" class="form-control" placeholder="Cari judul artikel..." aria-label="Cari judul artikel" value="{{ request('q') }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-outline-primary px-3"><x-icon name="search" /> Cari</button>
                    <a href="{{ route('dashboard.ratings') }}" class="btn btn-outline-secondary px-3" aria-label="Reset pencarian" title="Reset pencarian"><x-icon name="rotate-ccw" /></a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Judul Artikel</th>
                            <th>Kategori</th>
                            <th class="text-center">Total Rating</th>
                            <th class="text-center">Membantu</th>
                            <th class="text-center">Tidak Membantu</th>
                            <th>Tingkat Bermanfaat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($articles as $article)
                            @php $pc = $article->ratings_count > 0 ? round(($article->helpful_count / $article->ratings_count) * 100, 1) : 0; @endphp
                            <tr>
                                <td class="fw-semibold" style="max-width: 300px;">
                                    @if ($article->isPublished())
                                        <a href="{{ route('articles.show', $article->slug) }}" target="_blank" rel="noopener" class="text-decoration-none text-dark">{{ Str::limit($article->title, 55) }}</a>
                                    @else
                                        <span class="text-muted">{{ Str::limit($article->title, 55) }}</span>
                                        <span class="badge text-bg-secondary ms-1">Draft</span>
                                    @endif
                                </td>
                                <td><span class="badge text-bg-light border">{{ $article->category?->name }}</span></td>
                                <td class="text-center"><span class="badge text-bg-secondary">{{ $article->ratings_count }}</span></td>
                                <td class="text-center"><span class="badge text-bg-success">{{ $article->helpful_count }}</span></td>
                                <td class="text-center"><span class="badge text-bg-danger">{{ $article->not_helpful_count }}</span></td>
                                <td style="min-width: 160px;">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress flex-grow-1" style="height: 8px;">
                                            <div class="progress-bar {{ $pc >= 70 ? 'bg-success' : ($pc >= 50 ? 'bg-warning' : 'bg-danger') }}" style="width: {{ $pc }}%"></div>
                                        </div>
                                        <span class="small fw-semibold text-muted">{{ $pc }}%</span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data rating.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-2">
                {{ $articles->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection