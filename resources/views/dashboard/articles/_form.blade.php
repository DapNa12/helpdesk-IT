@php
    $article = $article ?? null;
    $method = $article ? 'PUT' : 'POST';
    $action = $article ? route('dashboard.articles.update', $article) : route('dashboard.articles.store');
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" id="article-form" data-article-form class="article-form">
    @csrf
    @method($method)

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 rounded-4 mb-4">
                <div class="card-body p-4">
                    <h2 class="h6 fw-bold mb-3">Konten Artikel</h2>

                    <div class="mb-3">
                        <label for="title" class="form-label small fw-semibold">Judul Artikel <span class="text-danger">*</span></label>
                        <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $article?->title) }}" maxlength="255" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="slug" class="form-label small fw-semibold">Slug <span class="text-muted fw-normal">(opsional, otomatis dari judul)</span></label>
                        <input type="text" id="slug" name="slug" class="form-control @error('slug') is-invalid @enderror"
                               value="{{ old('slug', $article?->slug) }}" maxlength="255" placeholder="contoh: cara-memperbaiki-paper-jam">
                        @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="excerpt" class="form-label small fw-semibold">Ringkasan</label>
                        <textarea id="excerpt" name="excerpt" rows="2" maxlength="500" class="form-control @error('excerpt') is-invalid @enderror"
                                  placeholder="Ringkasan singkat artikel (maks. 500 karakter)">{{ old('excerpt', $article?->excerpt) }}</textarea>
                        @error('excerpt')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-2">
                        <label for="content" class="form-label small fw-semibold">Isi Artikel <span class="text-danger">*</span></label>
                        <textarea id="content" name="content" rows="16" class="form-control @error('content') is-invalid @enderror" required
                                  placeholder="Tulis langkah-langkah troubleshooting di sini. Gunakan tag HTML sederhana seperti h3, p, ul, li, strong, code.">{{ old('content', $article?->content) }}</textarea>
                        @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="small text-muted d-flex flex-wrap align-items-center gap-2">
                        <x-icon name="circle-info" class="text-primary" />
                        <span>Mendukung HTML sederhana: <code>&lt;h3&gt;</code>, <code>&lt;p&gt;</code>, <code>&lt;ul&gt;&lt;li&gt;</code>, <code>&lt;strong&gt;</code>, <code>&lt;code&gt;</code>, <code>&lt;table&gt;</code>.</span>
                    </div>
                    <div class="kb-alert kb-alert-info mt-3 mb-0">
                        <x-icon name="lightbulb" class="kb-alert-icon" />
                        <div class="kb-alert-content small">
                            <strong>Kotak penyorot berguna untuk artikel troubleshooting.</strong> Gunakan markup berikut di dalam isi artikel:
                            <code>&lt;div class="kb-alert kb-alert-warning"&gt;...&lt;/div&gt;</code> — variasi: <code>kb-alert-info</code>, <code>kb-alert-warning</code>, <code>kb-alert-danger</code>, <code>kb-alert-success</code>.
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 rounded-4 mb-4">
                <div class="card-body p-4">
                    <h2 class="h6 fw-bold mb-3 d-flex align-items-center gap-2"><x-icon name="images" class="text-primary" />Gambar Panduan</h2>

                    <div id="image-inputs">
                        <div class="row g-2 align-items-end image-row">
                            <div class="col-md-8">
                                <label class="form-label small fw-semibold text-muted">Pilih Gambar</label>
                                <input type="file" name="images[]" class="form-control @error('images.*') is-invalid @enderror" accept="image/*">
                                @error('images.*')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold text-muted">Keterangan</label>
                                <input type="text" name="captions[]" class="form-control" placeholder="Keterangan gambar">
                            </div>
                            <div class="col-12 text-end">
                                <button type="button" class="btn btn-sm btn-link text-danger text-decoration-none p-0 remove-image-row">Hapus baris</button>
                            </div>
                        </div>
                    </div>

                    <button type="button" id="add-image-row" class="btn btn-sm btn-outline-primary mt-3">
                        <x-icon name="plus" class="me-1" /> Tambah Gambar Lagi
                    </button>

                    @if ($article && $article->images->isNotEmpty())
                        <div class="mt-4">
                            <h3 class="h6 fw-semibold mb-2">Gambar Terpasang</h3>
                            <div class="row g-3">
                                @foreach ($article->images as $image)
                                    <div class="col-md-6">
                                        <div class="border rounded-3 p-2">
                                            <img src="{{ asset('storage/'.$image->path) }}" alt="{{ $image->caption }}" class="img-fluid rounded-2" style="max-height: 150px; object-fit: cover; width: 100%;">
                                            @if ($image->caption)
                                                <div class="small text-muted mt-2">{{ $image->caption }}</div>
                                            @endif
                                            <button type="submit" form="delete-image-{{ $image->id }}" class="btn btn-sm btn-outline-danger mt-2">
                                                <x-icon name="trash" class="me-1" />Hapus
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="article-form-sidebar">
                <div class="card border-0 rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h2 class="h6 fw-bold mb-3 d-flex align-items-center gap-2"><x-icon name="settings" class="text-primary" />Pengaturan</h2>

                        <div class="mb-3">
                            <label for="category_id" class="form-label small fw-semibold">Kategori <span class="text-danger">*</span></label>
                            <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $article?->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="tags" class="form-label small fw-semibold">Tag</label>
                            <input type="text" id="tags" name="tags" class="form-control @error('tags') is-invalid @enderror"
                                   value="{{ old('tags', $article ? $article->tags->pluck('name')->implode(', ') : '') }}"
                                   maxlength="500" placeholder="mis. driver, windows, jaringan" list="tag-options">
                            @error('tags')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-text">Pisahkan dengan koma, maksimal 8 tag.</div>
                            <datalist id="tag-options">
                                @foreach ($tags as $tag)
                                    <option value="{{ $tag->name }}"></option>
                                @endforeach
                            </datalist>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-semibold">Status</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status" id="status-draft" value="draft"
                                           {{ old('status', $article?->status ?? 'draft') === 'draft' ? 'checked' : '' }}>
                                    <label class="form-check-label small" for="status-draft">Draft</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status" id="status-published" value="published"
                                           {{ old('status', $article?->status) === 'published' ? 'checked' : '' }}>
                                    <label class="form-check-label small" for="status-published">Terbit</label>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 d-none d-lg-flex align-items-center justify-content-center">
                            <x-icon name="check" class="me-1" />Simpan Artikel
                        </button>
                        <div class="article-unsaved-indicator mt-2" data-unsaved-indicator hidden>Perubahan belum disimpan.</div>
                    </div>
                </div>

                <div class="kb-alert kb-alert-warning mb-0">
                    <x-icon name="lightbulb" class="kb-alert-icon" />
                    <div class="kb-alert-content small">
                        <strong>Tips:</strong> gunakan judul yang jelas sesuai masalah (misal: &ldquo;Cara Mengatasi Printer Paper Jam&rdquo;) agar mudah ditemukan lewat pencarian.
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<div class="article-save-bar d-lg-none" role="region" aria-label="Aksi simpan artikel">
    <div class="article-save-bar-inner">
        <span class="article-unsaved-indicator" data-unsaved-indicator hidden>Perubahan belum disimpan.</span>
        <button type="submit" form="article-form" class="btn btn-primary">
            <x-icon name="check" class="me-1" />Simpan Artikel
        </button>
    </div>
</div>

@if ($article)
    @foreach ($article->images as $image)
        <form id="delete-image-{{ $image->id }}"
              action="{{ route('dashboard.articles.images.destroy', [$article, $image]) }}"
              method="POST"
              class="d-none"
              onsubmit="return confirm('Hapus gambar ini?');">
            @csrf
            @method('DELETE')
        </form>
    @endforeach
@endif

<script>
    document.getElementById('add-image-row')?.addEventListener('click', function () {
        const container = document.getElementById('image-inputs');
        const first = container.querySelector('.image-row');

        if (!first) return;

        if (container.querySelectorAll('.image-row').length >= 8) {
            alert('Maksimal 8 gambar per artikel.');
            return;
        }

        const clone = first.cloneNode(true);
        clone.querySelectorAll('input').forEach(input => { input.value = ''; });
        clone.querySelector('.invalid-feedback')?.remove();
        container.appendChild(clone);
    });

    document.getElementById('image-inputs')?.addEventListener('click', function (event) {
        const button = event.target.closest('.remove-image-row');

        if (!button) return;

        const row = button.closest('.image-row');
        const rows = this.querySelectorAll('.image-row');

        if (rows.length === 1) {
            row.querySelectorAll('input').forEach(input => { input.value = ''; });
            return;
        }

        row.remove();
    });

    const articleForm = document.getElementById('article-form');

    if (articleForm) {
        let isDirty = false;

        const indicators = document.querySelectorAll('[data-unsaved-indicator]');

        const setDirty = (value) => {
            isDirty = value;
            indicators.forEach(indicator => { indicator.hidden = !value; });
        };

        articleForm.addEventListener('input', () => setDirty(true));
        articleForm.addEventListener('change', () => setDirty(true));
        articleForm.addEventListener('submit', () => setDirty(false));

        window.addEventListener('beforeunload', (event) => {
            if (!isDirty) return;

            event.preventDefault();
            event.returnValue = '';
        });
    }
</script>