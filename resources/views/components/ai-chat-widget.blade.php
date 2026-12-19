<div class="ai-chat-widget d-print-none" id="aiChatWidget" data-endpoint="{{ route('ai.chat', [], false) }}">
    <button type="button"
            class="ai-chat-fab"
            id="aiChatToggle"
            aria-expanded="false"
            aria-controls="aiChatPanel"
            aria-label="Buka Asisten AI IT">
        <span class="ai-chat-fab-icon"><x-icon name="sparkles" /></span>
        <span class="ai-chat-fab-label">Tanya Asisten IT</span>
    </button>

    <section class="ai-chat-panel"
             id="aiChatPanel"
             role="dialog"
             aria-modal="false"
             aria-labelledby="aiChatTitle"
             hidden>
        <header class="ai-chat-header">
            <div class="d-flex align-items-center gap-2 min-w-0">
                <span class="ai-chat-avatar" aria-hidden="true">
                    <x-icon name="bot" />
                </span>
                <div class="min-w-0">
                    <h2 class="ai-chat-title" id="aiChatTitle">Asisten AI IT</h2>
                    <div class="ai-chat-subtitle">Berbasis Knowledge Base {{ config('helpdesk.organization_short') }}</div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-1">
                <button type="button"
                        class="ai-chat-header-btn"
                        id="aiChatReset"
                        title="Mulai percakapan baru"
                        aria-label="Mulai percakapan baru">
                    <x-icon name="rotate-ccw" />
                </button>
                <button type="button"
                        class="ai-chat-header-btn"
                        id="aiChatClose"
                        title="Tutup asisten AI"
                        aria-label="Tutup asisten AI">
                    <x-icon name="x" />
                </button>
            </div>
        </header>

        <div class="ai-chat-cam-overlay" id="aiChatCameraModal" hidden>
            <div class="ai-chat-cam-stage">
                <video id="aiChatCameraVideo" class="ai-chat-cam-video" autoplay playsinline muted></video>
                <div class="ai-chat-cam-hint">Arahkan kamera ke layar error atau perangkat yang bermasalah</div>
            </div>
            <div class="ai-chat-cam-bar">
                <button type="button" class="ai-chat-cam-btn" id="aiChatCameraCancel">
                    Batal
                </button>
                <button type="button" class="ai-chat-cam-snap" id="aiChatCameraSnap" aria-label="Jepret foto kendala">
                    <x-icon name="camera" />
                    <span>Jepret Foto</span>
                </button>
                <button type="button" class="ai-chat-cam-btn" id="aiChatCameraFlip" title="Ganti kamera depan/belakang" aria-label="Ganti kamera">
                    <x-icon name="rotate-ccw" />
                </button>
            </div>
        </div>

        <div class="ai-chat-messages" id="aiChatMessages" aria-live="polite">
            <div class="ai-chat-welcome" id="aiChatWelcome">
                <div class="ai-chat-msg ai-chat-msg-model">
                    <div class="ai-chat-bubble">
                        <p class="mb-2">Halo! Saya <strong>Asisten AI Perbaikan IT {{ config('helpdesk.organization_short') }}</strong>. Ketik gejala kendala, <strong>ambil foto kamera langsung</strong>, atau unggah gambar layar error untuk saya bantu perbaiki.</p>
                        <div class="ai-chat-prompts">
                            <button type="button" class="ai-chat-chip" data-ai-prompt="Printer kasir thermal kertas macet">Printer kasir macet</button>
                            <button type="button" class="ai-chat-chip" data-ai-prompt="WiFi komputer tidak bisa terhubung">WiFi tidak konek</button>
                            <button type="button" class="ai-chat-chip" data-ai-prompt="Cetak etiket barcode farmasi miring atau terpotong">Barcode etiket miring</button>
                            <button type="button" class="ai-chat-chip" data-ai-prompt="Komputer sangat lambat atau hang">PC lemot / hang</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <form class="ai-chat-footer" id="aiChatForm" novalidate>
            <div class="ai-chat-preview" id="aiChatImagePreview" hidden>
                <img src="" alt="Preview foto kendala" class="ai-chat-preview-thumb" id="aiChatPreviewImg">
                <div class="ai-chat-preview-meta">
                    <div class="ai-chat-preview-title" id="aiChatPreviewName">Foto kendala siap dikirim</div>
                    <div class="ai-chat-preview-sub">Tambahkan keterangan atau langsung kirim</div>
                </div>
                <button type="button"
                        class="ai-chat-preview-remove"
                        id="aiChatRemoveImage"
                        title="Hapus foto"
                        aria-label="Hapus lampiran foto">
                    <x-icon name="x" />
                </button>
            </div>

            <div class="ai-chat-input-wrap">
                <input type="file"
                       id="aiChatCameraFileInput"
                       accept="image/*"
                       capture="environment"
                       class="visually-hidden"
                       tabindex="-1">
                <input type="file"
                       id="aiChatFileInput"
                       accept="image/jpeg,image/png,image/webp"
                       class="visually-hidden"
                       tabindex="-1">
                <button type="button"
                        class="ai-chat-attach"
                        id="aiChatCameraBtn"
                        title="Ambil foto langsung dari kamera"
                        aria-label="Ambil foto langsung dari kamera">
                    <x-icon name="camera" />
                </button>
                <button type="button"
                        class="ai-chat-attach"
                        id="aiChatAttachBtn"
                        title="Pilih foto dari galeri/file (atau Ctrl+V)"
                        aria-label="Pilih foto dari galeri atau file">
                    <x-icon name="images" />
                </button>
                <label for="aiChatInput" class="visually-hidden">Ketik kendala IT Anda</label>
                <textarea id="aiChatInput"
                          class="ai-chat-input"
                          rows="1"
                          maxlength="500"
                          placeholder="Ketik kendala atau foto error..."></textarea>
                <button type="submit"
                        class="ai-chat-send"
                        id="aiChatSend"
                        aria-label="Kirim pertanyaan">
                    <x-icon name="send" />
                </button>
            </div>
            <div class="ai-chat-disclaimer">
                Bisa jepret kamera &amp; unggah foto &middot; Gemini AI {{ config('helpdesk.organization_short') }}
            </div>
        </form>
    </section>
</div>
