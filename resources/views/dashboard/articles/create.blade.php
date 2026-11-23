@extends('layouts.dashboard')

@section('title', 'Artikel Baru')
@section('breadcrumb', 'Artikel Baru')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h4 fw-bold mb-0">Buat Artikel Baru</h1>
            <p class="text-muted small mb-0">Tulis panduan troubleshooting baru untuk knowledge base.</p>
        </div>
        <a href="{{ route('dashboard.articles.index') }}" class="btn btn-outline-secondary"><x-icon name="arrow-left" class="me-1" />Kembali</a>
    </div>

    @include('dashboard.articles._form')
@endsection