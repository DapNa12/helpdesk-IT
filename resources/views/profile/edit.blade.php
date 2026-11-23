@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
    <div class="container py-5" style="max-width: 640px;">
        <div class="mb-4">
            <x-breadcrumb :items="[['label' => 'Profil Saya']]" />
        </div>

        <h1 class="article-title" style="font-size: clamp(1.5rem, 3vw, 1.9rem);">Profil Saya</h1>
        <p class="article-lede mb-4">Kelola informasi akun dan kata sandi Anda.</p>

        <div class="card">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label small fw-semibold">Nama Lengkap</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                               name="name" value="{{ old('name', auth()->user()->name) }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                               name="email" value="{{ old('email', auth()->user()->email) }}" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <hr class="my-4" style="opacity: 1; border-color: var(--rs-border);">

                    <div class="mb-3">
                        <label for="current_password" class="form-label small fw-semibold">Password Saat Ini</label>
                        <input type="password" class="form-control @error('current_password') is-invalid @enderror" id="current_password"
                               name="current_password" autocomplete="current-password" placeholder="Isi jika ingin mengganti password">
                        @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="new_password" class="form-label small fw-semibold">Password Baru</label>
                            <input type="password" class="form-control @error('new_password') is-invalid @enderror" id="new_password"
                                   name="new_password" autocomplete="new-password" placeholder="Min. 8 karakter">
                            @error('new_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="new_password_confirmation" class="form-label small fw-semibold">Ulangi Password Baru</label>
                            <input type="password" class="form-control" id="new_password_confirmation"
                                   name="new_password_confirmation" autocomplete="new-password">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary px-4"><x-icon name="check" class="me-1" />Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
@endsection