@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    <h1 class="auth-title">Selamat Datang Kembali</h1>
    <p class="auth-subtitle">Masuk untuk mengelola knowledge base IT.</p>

    <form method="POST" action="{{ route('login.attempt') }}">
        @csrf

        <div class="mb-3">
            <label for="identity" class="form-label small fw-semibold">Username (NIP) atau Email</label>
            <div class="input-group">
                <span class="input-group-text"><x-icon name="user" /></span>
                <input type="text" class="form-control @error('identity') is-invalid @enderror" id="identity"
                       name="identity" value="{{ old('identity') }}" required autofocus autocomplete="username">
            </div>
            @error('identity')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label small fw-semibold">Password</label>
            <div class="input-group">
                <span class="input-group-text"><x-icon name="lock" /></span>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                       name="password" required autocomplete="current-password">
            </div>
            @error('password')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label small" for="remember">Ingat Saya</label>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">Masuk</button>
    </form>

    <div class="kb-alert kb-alert-info mt-4 mb-0">
        <x-icon name="circle-info" class="kb-alert-icon" />
        <div class="kb-alert-content small">
            Halaman login khusus untuk <strong>Staff IT &amp; Admin</strong>. Karyawan lain dapat langsung menggunakan website tanpa akun.
        </div>
    </div>
@endsection