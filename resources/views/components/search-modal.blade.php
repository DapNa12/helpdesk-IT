<div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="searchModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content kb-search-modal position-relative">
            <span class="visually-hidden" id="searchModalLabel">Pencarian knowledge base</span>
            <button type="button" class="btn-close kb-search-close" data-bs-dismiss="modal" aria-label="Tutup pencarian"></button>
            <form action="{{ route('articles.index') }}" method="GET" role="search">
                <div class="kb-search-input-wrap position-relative">
                    <x-icon name="search" class="kb-search-input-icon" />
                    <label for="kb-search-input" class="visually-hidden">Cari solusi di knowledge base</label>
                    <input type="text" id="kb-search-input" name="q" class="kb-search-input" data-search-input data-live-search maxlength="120"
                           placeholder="Ketik kendala, contoh: 'kertas macet', 'printer mati', 'wifi putus'" autocomplete="off">
                    <button type="submit" class="btn btn-primary btn-sm px-3">Cari</button>
                </div>
            </form>
            <div class="kb-search-hints">
                <span class="hint-item"><kbd>/</kbd> atau <kbd>Ctrl K</kbd> membuka pencarian</span>
                <span class="hint-item ms-auto"><kbd>Esc</kbd> untuk menutup</span>
            </div>
        </div>
    </div>
</div>