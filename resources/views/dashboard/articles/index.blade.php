@extends('layouts.dashboard')

@section('title', 'Artikel')
@section('breadcrumb', 'Artikel')

@section('content')
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-0">Kelola Artikel</h1>
            <p class="text-muted small mb-0">Buat dan kelola artikel panduan troubleshooting.</p>
        </div>
        <a href="{{ route('dashboard.articles.create') }}" class="btn btn-primary"><x-icon name="plus" class="me-1" />Artikel Baru</a>
    </div>

    <div class="card border-0 rounded-4">
        <div class="card-body">
            <form action="{{ route('dashboard.articles.index') }}" method="GET" class="row g-2 mb-3">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text"><x-icon name="search" /></span>
                        <input type="text" name="q" class="form-control" placeholder="Cari judul artikel..." aria-label="Cari judul artikel" value="{{ request('q') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="category" class="form-select" aria-label="Filter kategori">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select" aria-label="Filter status">
                        <option value="">Semua Status</option>
                        <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Terbit</option>
                        <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-outline-primary px-3"><x-icon name="funnel" /> Filter</button>
                        <a href="{{ route('dashboard.articles.index') }}" class="btn btn-outline-secondary px-3" aria-label="Reset filter" title="Reset filter"><x-icon name="rotate-ccw" /></a>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Penulis</th>
                            <th class="text-center"><x-icon name="eye" /></th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Dibuat</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($articles as $article)
                            <tr>
                                <td class="fw-semibold" style="max-width: 280px;">{{ Str::limit($article->title, 60) }}</td>
                                <td><span class="badge text-bg-light border">{{ $article->category?->name }}</span></td>
                                <td class="small text-muted">{{ $article->author?->name }}</td>
                                <td class="text-center text-muted small">{{ number_format($article->views_count, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <form action="{{ route('dashboard.articles.toggle-status', $article) }}" method="POST"
                                          @if ($article->status === 'published') onsubmit="return confirm('Ubah artikel ini menjadi draft? Artikel akan disembunyikan dari situs publik.');" @endif>
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="badge border-0 {{ $article->status === 'published' ? 'text-bg-success' : 'text-bg-secondary' }} bg-opacity-100"
                                                title="Klik untuk ubah status"
                                                aria-label="Ubah status artikel {{ $article->title }} menjadi {{ $article->status === 'published' ? 'draft' : 'terbit' }}">
                                            {{ $article->status === 'published' ? 'Terbit' : 'Draft' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="small text-muted">{{ $article->created_at->format('d M Y') }}</td>
                                <td class="text-end">
                                    @if ($article->isPublished())
                                        <a href="{{ route('articles.show', $article->slug) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary" title="Lihat" aria-label="Lihat artikel {{ $article->title }}"><x-icon name="eye" /></a>
                                    @else
                                        <button type="button" class="btn btn-sm btn-outline-secondary" title="Draft belum dapat dilihat publik" aria-label="Artikel draft belum dapat dilihat publik" disabled><x-icon name="eye" /></button>
                                    @endif
                                    <a href="{{ route('dashboard.articles.edit', $article) }}" class="btn btn-sm btn-outline-primary" title="Edit" aria-label="Edit artikel {{ $article->title }}"><x-icon name="pencil" /></a>
                                    <form action="{{ route('dashboard.articles.destroy', $article) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus artikel ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus" aria-label="Hapus artikel {{ $article->title }}"><x-icon name="trash" /></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada artikel. <a href="{{ route('dashboard.articles.create') }}" class="text-decoration-none">Buat artikel pertama</a>.
                                </td>
                            </tr>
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