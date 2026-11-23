@extends('layouts.dashboard')

@section('title', 'Kategori Baru')
@section('breadcrumb', 'Kategori Baru')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h4 fw-bold mb-0">Tambah Kategori</h1>
        </div>
        <a href="{{ route('dashboard.categories.index') }}" class="btn btn-outline-secondary"><x-icon name="arrow-left" class="me-1" />Kembali</a>
    </div>

    @include('dashboard.categories._form')
@endsection