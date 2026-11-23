@extends('layouts.dashboard')

@section('title', 'Pengguna Baru')
@section('breadcrumb', 'Pengguna Baru')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h4 fw-bold mb-0">Tambah Pengguna</h1>
        </div>
        <a href="{{ route('dashboard.users.index') }}" class="btn btn-outline-secondary"><x-icon name="arrow-left" class="me-1" />Kembali</a>
    </div>

    @include('dashboard.users._form')
@endsection