@extends('layouts.dashboard')

@section('title', 'Pengguna')
@section('breadcrumb', 'Pengguna')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h4 fw-bold mb-0">Manajemen Pengguna</h1>
            <p class="text-muted small mb-0">Kelola akun admin dan staf IT rumah sakit.</p>
        </div>
        <a href="{{ route('dashboard.users.create') }}" class="btn btn-primary"><x-icon name="plus" class="me-1" />Pengguna Baru</a>
    </div>

    <div class="card border-0 rounded-4">
        <div class="card-body">
            <form action="{{ route('dashboard.users.index') }}" method="GET" class="row g-2 mb-3">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text"><x-icon name="search" /></span>
                        <input type="text" name="q" class="form-control" placeholder="Cari nama, username, atau email..." aria-label="Cari pengguna" value="{{ request('q') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="role" class="form-select" aria-label="Filter role pengguna">
                        <option value="">Semua Role</option>
                        <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="staff" {{ request('role') === 'staff' ? 'selected' : '' }}>Staff IT</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-outline-primary px-3"><x-icon name="funnel" /> Filter</button>
                        <a href="{{ route('dashboard.users.index') }}" class="btn btn-outline-secondary px-3" aria-label="Reset filter" title="Reset filter"><x-icon name="rotate-ccw" /></a>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th class="text-center">Artikel</th>
                            <th>Bergabung</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="fs-5 text-primary"><x-icon name="circle-user" /></span>
                                        <span class="fw-semibold">{{ $user->name }}@if (auth()->id() === $user->id) <span class="badge text-bg-info">Anda</span>@endif</span>
                                    </div>
                                </td>
                                <td class="small text-muted">{{ $user->username }}</td>
                                <td class="small text-muted">{{ $user->email }}</td>
                                <td>
                                    @php
                                        $roleBadge = $user->role === 'admin' ? 'text-bg-danger' : 'text-bg-primary';
                                    @endphp
                                    <span class="badge {{ $roleBadge }}">{{ ucfirst($user->role) }}</span>
                                </td>
                                <td class="text-center"><span class="badge text-bg-light border">{{ $user->articles_count }}</span></td>
                                <td class="small text-muted">{{ $user->created_at->format('d M Y') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('dashboard.users.edit', $user) }}" class="btn btn-sm btn-outline-primary" title="Edit" aria-label="Edit pengguna {{ $user->name }}"><x-icon name="pencil" /></a>
                                    @if (auth()->id() !== $user->id)
                                        <form action="{{ route('dashboard.users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pengguna ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus" aria-label="Hapus pengguna {{ $user->name }}"><x-icon name="trash" /></button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada pengguna.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-2">
                {{ $users->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection