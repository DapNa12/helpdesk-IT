@php
    $category = $category ?? null;
    $method = $category ? 'PUT' : 'POST';
    $action = $category ? route('dashboard.categories.update', $category) : route('dashboard.categories.store');
    $iconOptions = [
        'bi-printer' => 'Printer',
        'bi-pc-display' => 'Komputer',
        'bi-wifi' => 'Jaringan',
        'bi-window' => 'Sistem operasi',
        'bi-battery-charging' => 'Daya / baterai',
        'bi-keyboard' => 'Keyboard',
        'bi-hdd' => 'Penyimpanan',
        'bi-cpu' => 'Perangkat keras',
        'bi-mouse' => 'Mouse',
        'bi-plug' => 'Perangkat listrik',
        'bi-phone' => 'Telepon',
        'bi-shield-check' => 'Keamanan',
        'bi-camera' => 'Kamera / CCTV',
        'bi-wrench-adjustable' => 'Perangkat lainnya',
    ];
    $icons = array_keys($iconOptions);
    $iconMap = collect($icons)
        ->mapWithKeys(fn ($icon) => [$icon => \App\Support\IconMap::fromBi($icon)])
        ->all();
    $selectedIcon = old('icon', $category?->icon ?? 'bi-wrench-adjustable');
@endphp

<form method="POST" action="{{ $action }}">
    @csrf
    @method($method)

    <div class="card border-0 rounded-4">
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="name" class="form-label small fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $category?->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label for="slug" class="form-label small fw-semibold">Slug <span class="text-muted fw-normal">(opsional)</span></label>
                    <input type="text" id="slug" name="slug" class="form-control @error('slug') is-invalid @enderror"
                           value="{{ old('slug', $category?->slug) }}" placeholder="otomatis dari nama">
                    @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <label for="description" class="form-label small fw-semibold">Deskripsi</label>
                    <textarea id="description" name="description" rows="2" class="form-control @error('description') is-invalid @enderror"
                              placeholder="Deskripsi singkat kategori">{{ old('description', $category?->description) }}</textarea>
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <label class="form-label small fw-semibold">Ikon</label>
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span id="icon-preview" class="category-icon bg-primary-subtle text-primary"><x-icon :name="$selectedIcon" /></span>
                        <span class="small text-muted">Ikon terpilih akan ditampilkan di halaman depan.</span>
                    </div>
                    <div class="d-flex flex-wrap gap-2" id="icon-picker">
                        @foreach ($iconOptions as $icon => $label)
                            <input type="radio" class="btn-check" name="icon" id="icon-{{ $loop->index }}" value="{{ $icon }}"
                                   {{ $selectedIcon === $icon ? 'checked' : '' }}>
                            <label class="btn btn-outline-primary" for="icon-{{ $loop->index }}" title="{{ $label }}">
                                <x-icon :name="$icon" />
                                <span class="visually-hidden">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('icon')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary px-4"><x-icon name="check" class="me-1" />Simpan</button>
                <a href="{{ route('dashboard.categories.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </div>
    </div>
</form>

<script>
    window.kbIconMap = {!! Js::from($iconMap) !!};
</script>