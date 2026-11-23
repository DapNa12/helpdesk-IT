@extends('layouts.dashboard')

@section('title', 'Edit Artikel')
@section('breadcrumb', 'Edit Artikel')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h4 fw-bold mb-0">Edit Artikel</h1>
            <p class="text-muted small mb-0">{{ $article->title }}</p>
        </div>
        <a href="{{ route('dashboard.articles.index') }}" class="btn btn-outline-secondary"><x-icon name="arrow-left" class="me-1" />Kembali</a>
    </div>

    @include('dashboard.articles._form', ['article' => $article])
@endsection