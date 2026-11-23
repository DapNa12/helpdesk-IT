@php
    $user = $user ?? null;
    $method = $user ? 'PUT' : 'POST';
    $action = $user ? route('dashboard.users.update', $user) : route('dashboard.users.store');
    $isSelf = $user && auth()->id() === $user->id;
@endphp

<form method="POST" action="{{ $action }}">
    @csrf
    @method($method)

    <div class="card border-0 rounded-4">
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="name" class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $user?->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label for="username" class="form-label small fw-semibold">Username (NIP) <span class="text-danger">*</span></label>
                    <input type="text" id="username" name="username" class="form-control @error('username') is-invalid @enderror"
                           value="{{ old('username', $user?->username) }}" placeholder="contoh: IT001" required>
                    @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label small fw-semibold">Email <span class="text-danger">*</span></label>
                    <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $user?->email) }}" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label for="password" class="form-label small fw-semibold">
                        Password @if (! $user) <span class="text-danger">*</span> @endif
                    </label>
                    <input type="password" required="{{ ! $user }}" class="form-control @error('password') is-invalid @enderror" id="password"
                           name="password" placeholder="{{ $user ? 'Kosongkan jika tidak diubah' : 'Min. 8 karakter' }}" {{ ! $user ? 'required' : '' }}>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Role <span class="text-danger">*</span></label>
                    <div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="role" id="role-admin" value="admin"
                                   {{ ($isSelf ? $user->role : old('role', $user?->role)) === 'admin' ? 'checked' : '' }} {{ $isSelf ? 'disabled' : '' }}>
                            <label class="form-check-label small" for="role-admin">Admin</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="role" id="role-staff" value="staff"
                                   {{ ($isSelf ? $user->role : old('role', $user?->role)) === 'staff' ? 'checked' : '' }} {{ $isSelf ? 'disabled' : '' }}>
                            <label class="form-check-label small" for="role-staff">Staff IT</label>
                        </div>
                        @if ($isSelf)
                            <input type="hidden" name="role" value="{{ $user->role }}">
                            <div class="form-text">Role akun sendiri tidak dapat diubah.</div>
                        @endif
                    </div>
                    @error('role')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="kb-alert kb-alert-info mt-3 mb-3">
                <x-icon name="circle-info" class="kb-alert-icon" />
                <div class="kb-alert-content small">
                    Login memakai <strong>Username (NIP)</strong> atau email. <strong>Admin</strong> dapat mengelola semua data, <strong>Staff IT</strong> menulis dan mengelola artikel. Website tetap dapat diakses semua orang tanpa login.
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4"><x-icon name="check" class="me-1" />Simpan</button>
                <a href="{{ route('dashboard.users.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </div>
    </div>
</form>