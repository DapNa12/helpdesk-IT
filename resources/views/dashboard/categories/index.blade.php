@extends('layouts.dashboard')

@section('title', 'Kategori')
@section('breadcrumb', 'Kategori')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h4 fw-bold mb-0">Manajemen Kategori</h1>
            <p class="text-muted small mb-0">Kelola kategori artikel knowledge base.</p>
        </div>
        <a href="{{ route('dashboard.categories.create') }}" class="btn btn-primary"><x-icon name="plus" class="me-1" />Kategori Baru</a>
    </div>

    <div class="card border-0 rounded-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th style="width: 60px;">Ikon</th>
                            <th>Nama</th>
                            <th>Slug</th>
                            <th>Deskripsi</th>
                            <th class="text-center">Artikel</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td><span class="category-icon bg-primary-subtle text-primary"><x-icon :name="$category->icon" /></span></td>
                                <td class="fw-semibold">{{ $category->name }}</td>
                                <td class="text-muted small">{{ $category->slug }}</td>
                                <td class="small text-muted" style="max-width: 320px;">{{ Str::limit($category->description, 60) }}</td>
                                <td class="text-center"><span class="badge text-bg-light border">{{ $category->articles_count }}</span></td>
                                <td class="text-end">
                                    <a href="{{ route('dashboard.categories.edit', $category) }}" class="btn btn-sm btn-outline-primary" title="Edit" aria-label="Edit kategori {{ $category->name }}"><x-icon name="pencil" /></a>
                                    <form action="{{ route('dashboard.categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus" aria-label="Hapus kategori {{ $category->name }}"><x-icon name="trash" /></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada kategori.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-2">
                {{ $categories->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection