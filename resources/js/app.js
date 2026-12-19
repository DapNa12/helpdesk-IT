const CATEGORY_ICONS = {
    'printer': '<path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 9V3a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6"/><rect x="6" y="14" width="12" height="8" rx="1"/>',
    'bi-printer': '<path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 9V3a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6"/><rect x="6" y="14" width="12" height="8" rx="1"/>',
    'monitor': '<rect width="20" height="14" x="2" y="3" rx="2"/><line x1="8" x2="16" y1="21" y2="21"/><line x1="12" x2="12" y1="17" y2="21"/>',
    'bi-pc-display': '<rect width="20" height="14" x="2" y="3" rx="2"/><line x1="8" x2="16" y1="21" y2="21"/><line x1="12" x2="12" y1="17" y2="21"/>',
    'wifi': '<path d="M12 20h.01"/><path d="M2 8.82a15 15 0 0 1 20 0"/><path d="M5 12.859a10 10 0 0 1 14 0"/><path d="M8.5 16.429a5 5 0 0 1 7 0"/>',
    'bi-wifi': '<path d="M12 20h.01"/><path d="M2 8.82a15 15 0 0 1 20 0"/><path d="M5 12.859a10 10 0 0 1 14 0"/><path d="M8.5 16.429a5 5 0 0 1 7 0"/>',
    'layout': '<rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/>',
    'bi-window': '<rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/>',
    'smartphone': '<rect width="14" height="20" x="5" y="2" rx="2" ry="2"/><path d="M12 18h.01"/>',
    'bi-phone': '<rect width="14" height="20" x="5" y="2" rx="2" ry="2"/><path d="M12 18h.01"/>',
    'book-open': '<path d="M12 5v16"/><path d="M20.001 19A2 2 0 0022 17V5a2 2 0 00-1.999-2L16 3.002A5 5 0 0012 5a5 5 0 00-4-2H4a2 2 0 00-2 2v12a2 2 0 001.999 2H8a5 5 0 014 2 5 5 0 014-2z"/>',
};

function renderInlineSvg(iconName) {
    const inner = CATEGORY_ICONS[iconName] || CATEGORY_ICONS['book-open'];
    return `<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide" aria-hidden="true">${inner}</svg>`;
}

function initLazyBootstrap() {
    if (document.querySelector('.dropdown-toggle')) {
        import('bootstrap/js/src/dropdown');
    }
    if (document.querySelector('.offcanvas')) {
        import('bootstrap/js/src/offcanvas');
    }
    if (document.querySelector('.alert')) {
        import('bootstrap/js/src/alert');
    }

    const collapseTriggers = document.querySelectorAll('[data-bs-toggle="collapse"]');
    if (collapseTriggers.length > 0) {
        let collapsePromise = null;
        const loadCollapse = () => {
            if (!collapsePromise) {
                collapsePromise = import('bootstrap/js/src/collapse').then((mod) => {
                    collapseTriggers.forEach((el) => {
                        el.dataset.bsCollapseReady = '1';
                    });
                    return mod;
                });
            }
            return collapsePromise;
        };

        if ('requestIdleCallback' in window) {
            window.requestIdleCallback(() => loadCollapse(), { timeout: 2000 });
        } else {
            setTimeout(() => loadCollapse(), 1500);
        }

        collapseTriggers.forEach((btn) => {
            btn.addEventListener('click', async () => {
                if (btn.dataset.bsCollapseReady) return;
                const { default: Collapse } = await loadCollapse();
                const targetSelector = btn.getAttribute('data-bs-target') || btn.getAttribute('href');
                const target = targetSelector ? document.querySelector(targetSelector) : null;
                if (target) {
                    Collapse.getOrCreateInstance(target, { toggle: true });
                }
            }, { once: true });
        });
    }
}

document.addEventListener('DOMContentLoaded', () => {
    initLazyBootstrap();
    initSidebar();
    initSearchModal();
    initArticleToc();
    initCategoryIconPicker();
    initInstantPrefetch();
    initLiveSearch();
    initAiChat();

    document.querySelectorAll('[data-print-article]').forEach((btn) => {
        btn.addEventListener('click', () => window.print());
    });
});

function initSidebar() {
    const sidebar = document.getElementById('sidebarMain');
    const toggle = document.getElementById('sidebarToggle');

    if (!sidebar || !toggle) return;

    const applyState = (collapsed) => {
        sidebar.classList.toggle('sidebar-collapsed', collapsed);
        toggle.setAttribute('aria-label', collapsed ? 'Buka sidebar' : 'Ciutkan sidebar');
        toggle.setAttribute('aria-expanded', String(!collapsed));
    };

    applyState(localStorage.getItem('kb-sidebar') === 'collapsed');

    toggle.addEventListener('click', () => {
        const collapsed = !sidebar.classList.contains('sidebar-collapsed');
        localStorage.setItem('kb-sidebar', collapsed ? 'collapsed' : 'expanded');
        applyState(collapsed);
    });
}

function initSearchModal() {
    const modalEl = document.getElementById('searchModal');
    if (!modalEl) return;

    const input = modalEl.querySelector('[data-search-input]');
    let modalPromise = null;

    const getModal = () => {
        if (!modalPromise) {
            modalPromise = import('bootstrap/js/src/modal').then(({ default: Modal }) =>
                Modal.getOrCreateInstance(modalEl, { backdrop: true })
            );
        }
        return modalPromise;
    };

    const showSearchModal = () => {
        getModal().then((modal) => modal.show());
    };

    modalEl.addEventListener('shown.bs.modal', () => {
        input?.focus();
    });

    if ('requestIdleCallback' in window) {
        window.requestIdleCallback(() => getModal(), { timeout: 2000 });
    } else {
        setTimeout(() => getModal(), 1500);
    }

    const openSearch = (event) => {
        if (event && (event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
            event.preventDefault();
            showSearchModal();
            return;
        }
        if (event && event.key === '/' && event.target) {
            const tag = event.target.tagName;
            if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT' || event.target.isContentEditable) return;
            event.preventDefault();
            showSearchModal();
        }
    };

    document.addEventListener('keydown', openSearch);

    document.querySelectorAll('[data-search-trigger]').forEach((trigger) => {
        trigger.addEventListener('click', showSearchModal);
    });
}

function initArticleToc() {
    const body = document.querySelector('.article-body');
    const tocWrap = document.querySelector('.toc-wrap');
    const tocLists = Array.from(document.querySelectorAll('.toc-list'));
    const tocMobile = document.querySelector('.toc-mobile');

    if (!body || tocLists.length === 0) return;

    const headings = Array.from(body.querySelectorAll('h2, h3'));
    if (headings.length < 2) {
        if (tocWrap) tocWrap.hidden = true;
        if (tocMobile) tocMobile.hidden = true;
        return;
    }

    if (tocWrap) tocWrap.hidden = false;
    if (tocMobile) tocMobile.hidden = false;

    headings.forEach((heading, index) => {
        const id = `kb-section-${index + 1}`;
        heading.id = id;
        const level = heading.tagName.toLowerCase() === 'h3' ? 2 : 1;

        tocLists.forEach((tocList) => {
            const item = document.createElement('li');
            item.className = `toc-item toc-level-${level}`;
            const link = document.createElement('a');
            link.href = `#${id}`;
            link.className = 'toc-link';
            link.textContent = heading.textContent;
            link.addEventListener('click', () => {
                document.querySelectorAll('.toc-link').forEach((l) => l.classList.remove('active'));
                link.classList.add('active');
            });
            item.appendChild(link);
            tocList.appendChild(item);
        });
    });

    const links = Array.from(document.querySelectorAll('.toc-link'));
    const setActive = (id) => {
        links.forEach((link) => link.classList.toggle('active', link.getAttribute('href') === `#${id}`));
    };

    if ('IntersectionObserver' in window) {
        const visible = new Map();
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => visible.set(entry.target.id, entry.isIntersecting));
                const current = headings.find((h) => visible.get(h.id));
                if (current) setActive(current.id);
            },
            { rootMargin: '-20% 0px -60% 0px', threshold: 0 }
        );
        headings.forEach((heading) => observer.observe(heading));
    }
}

function initCategoryIconPicker() {
    const picker = document.getElementById('icon-picker');
    const preview = document.getElementById('icon-preview');

    if (!picker || !preview) return;

    picker.addEventListener('change', (event) => {
        const target = event.target;
        if (!target.matches('input[type=radio]') || !target.checked) return;

        const label = picker.querySelector(`label[for="${target.id}"]`);
        const svg = label?.querySelector('svg');
        if (svg) {
            preview.replaceChildren(svg.cloneNode(true));
        }
    });
}

function initInstantPrefetch() {
    const prefetched = new Set();
    const prefetch = (url) => {
        if (!url || prefetched.has(url)) return;
        try {
            const parsed = new URL(url, window.location.origin);
            if (parsed.origin !== window.location.origin) return;
            if (parsed.pathname === window.location.pathname) return;
            if (parsed.pathname.includes('logout') || parsed.pathname.includes('login') || parsed.pathname.includes('rating')) return;

            prefetched.add(url);
            const link = document.createElement('link');
            link.rel = 'prefetch';
            link.href = url;
            link.as = 'document';
            document.head.appendChild(link);
        } catch {
            // Ignore invalid URLs
        }
    };

    document.addEventListener('mouseover', (event) => {
        const link = event.target.closest('a[href]');
        if (link && link.href) {
            prefetch(link.href);
        }
    }, { passive: true });

    document.addEventListener('touchstart', (event) => {
        const link = event.target.closest('a[href]');
        if (link && link.href) {
            prefetch(link.href);
        }
    }, { passive: true });
}

function initLiveSearch() {
    const inputs = document.querySelectorAll('input[data-live-search]');
    if (inputs.length === 0) return;

    inputs.forEach((input) => {
        const wrapper = input.closest('.search-hero-field') || input.closest('.kb-search-input-wrap') || input.closest('.position-relative') || input.parentElement;
        if (!wrapper) return;

        let dropdown = wrapper.querySelector('.search-live-dropdown');
        if (!dropdown) {
            dropdown = document.createElement('div');
            dropdown.className = 'search-live-dropdown d-none';
            wrapper.appendChild(dropdown);
        }

        let debounceTimer = null;
        let activeIndex = -1;
        let lastQuery = '';

        const closeDropdown = () => {
            dropdown.classList.add('d-none');
            dropdown.innerHTML = '';
            activeIndex = -1;
        };

        const highlightMatch = (text, query) => {
            if (!query) return text;
            const escaped = query.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
            return text.replace(new RegExp(`(${escaped})`, 'gi'), '<strong class="text-primary">$1</strong>');
        };

        const renderResults = (items, query) => {
            if (items.length === 0) {
                dropdown.innerHTML = `
                    <div class="search-live-empty">
                        Tidak ada panduan dengan kata kunci &ldquo;<strong>${query.replace(/</g, '&lt;')}</strong>&rdquo;.
                        <div class="small text-muted mt-1">Tekan Enter untuk melihat semua hasil pencarian.</div>
                    </div>
                `;
                dropdown.classList.remove('d-none');
                return;
            }

            const html = items.map((item, index) => `
                <a href="${item.url}" class="search-live-item" data-index="${index}">
                    <span class="search-live-icon">
                        ${renderInlineSvg(item.category_icon)}
                    </span>
                    <div class="search-live-info">
                        <div class="search-live-title">${highlightMatch(item.title, query)}</div>
                        <div class="search-live-meta">${item.category ? `<span class="badge bg-light text-dark border me-1">${item.category}</span>` : ''}${item.excerpt}</div>
                    </div>
                    <span class="search-live-arrow">&rarr;</span>
                </a>
            `).join('');

            dropdown.innerHTML = `
                ${html}
                <div class="search-live-footer">
                    <span>${items.length} panduan ditemukan</span>
                    <span>Tekan &uarr;&darr; untuk memilih, Enter untuk membuka</span>
                </div>
            `;
            dropdown.classList.remove('d-none');

            items.forEach((item) => {
                const link = document.createElement('link');
                link.rel = 'prefetch';
                link.href = item.url;
                link.as = 'document';
                document.head.appendChild(link);
            });
        };

        const performSearch = async (query) => {
            const clean = query.trim();
            if (clean.length < 2) {
                closeDropdown();
                return;
            }

            if (clean === lastQuery) return;
            lastQuery = clean;

            try {
                const res = await fetch(`/api/search?q=${encodeURIComponent(clean)}`, {
                    headers: { 'Accept': 'application/json' },
                });
                if (!res.ok) return;
                const data = await res.json();
                renderResults(data, clean);
            } catch {
                // Silently fail if offline or network error
            }
        };

        input.addEventListener('input', (e) => {
            clearTimeout(debounceTimer);
            const val = e.target.value;
            debounceTimer = setTimeout(() => performSearch(val), 120);
        });

        input.addEventListener('keydown', (e) => {
            const items = dropdown.querySelectorAll('.search-live-item');
            if (dropdown.classList.contains('d-none') || items.length === 0) return;

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                activeIndex = (activeIndex + 1) % items.length;
                updateActive(items);
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                activeIndex = (activeIndex - 1 + items.length) % items.length;
                updateActive(items);
            } else if (e.key === 'Enter' && activeIndex >= 0) {
                e.preventDefault();
                items[activeIndex].click();
            } else if (e.key === 'Escape') {
                closeDropdown();
            }
        });

        const updateActive = (items) => {
            items.forEach((item, idx) => {
                item.classList.toggle('is-selected', idx === activeIndex);
            });
            if (items[activeIndex]) {
                items[activeIndex].scrollIntoView({ block: 'nearest' });
            }
        };

        document.addEventListener('click', (e) => {
            if (!wrapper.contains(e.target)) {
                closeDropdown();
            }
        });
    });
}

function initAiChat() {
    const widget = document.getElementById('aiChatWidget');
    if (!widget) return;

    const endpoint = widget.dataset.endpoint;
    const toggleBtn = document.getElementById('aiChatToggle');
    const panel = document.getElementById('aiChatPanel');
    const closeBtn = document.getElementById('aiChatClose');
    const resetBtn = document.getElementById('aiChatReset');
    const messagesEl = document.getElementById('aiChatMessages');
    const welcomeEl = document.getElementById('aiChatWelcome');
    const form = document.getElementById('aiChatForm');
    const input = document.getElementById('aiChatInput');
    const sendBtn = document.getElementById('aiChatSend');
    const attachBtn = document.getElementById('aiChatAttachBtn');
    const fileInput = document.getElementById('aiChatFileInput');
    const cameraBtn = document.getElementById('aiChatCameraBtn');
    const cameraFileInput = document.getElementById('aiChatCameraFileInput');
    const cameraModal = document.getElementById('aiChatCameraModal');
    const cameraVideo = document.getElementById('aiChatCameraVideo');
    const cameraSnapBtn = document.getElementById('aiChatCameraSnap');
    const cameraCancelBtn = document.getElementById('aiChatCameraCancel');
    const cameraFlipBtn = document.getElementById('aiChatCameraFlip');
    const previewWrap = document.getElementById('aiChatImagePreview');
    const previewImg = document.getElementById('aiChatPreviewImg');
    const previewName = document.getElementById('aiChatPreviewName');
    const removeImgBtn = document.getElementById('aiChatRemoveImage');

    if (!endpoint || !toggleBtn || !panel || !messagesEl || !form || !input || !sendBtn) return;

    const STORAGE_KEY = 'kb-ai-chat-v1';
    const STORAGE_OPEN_KEY = 'kb-ai-chat-open';
    const ALLOWED_MIMES = ['image/jpeg', 'image/png', 'image/webp'];
    let messages = [];
    let isSending = false;
    let pendingImage = null;
    let cameraStream = null;
    let currentFacing = 'environment';

    const escapeHtml = (str) => String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');

    const formatInline = (escapedLine) => escapedLine
        .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
        .replace(/`([^`]+)`/g, '<code>$1</code>');

    const formatAiText = (rawText) => {
        const lines = String(rawText || '').replace(/\r\n/g, '\n').split('\n');
        const blocks = [];
        let listType = null;
        let listItems = [];

        const flushList = () => {
            if (!listType || listItems.length === 0) return;
            blocks.push(`<${listType}>${listItems.map((li) => `<li>${li}</li>`).join('')}</${listType}>`);
            listType = null;
            listItems = [];
        };

        lines.forEach((rawLine) => {
            const line = rawLine.trim();
            if (!line) {
                flushList();
                return;
            }

            const orderedMatch = line.match(/^\d+[.)]\s+(.+)$/);
            if (orderedMatch) {
                if (listType !== 'ol') {
                    flushList();
                    listType = 'ol';
                }
                listItems.push(formatInline(escapeHtml(orderedMatch[1])));
                return;
            }

            const bulletMatch = line.match(/^[-*•]\s+(.+)$/);
            if (bulletMatch) {
                if (listType !== 'ul') {
                    flushList();
                    listType = 'ul';
                }
                listItems.push(formatInline(escapeHtml(bulletMatch[1])));
                return;
            }

            flushList();
            blocks.push(`<p class="mb-2">${formatInline(escapeHtml(line))}</p>`);
        });

        flushList();
        return blocks.join('') || `<p class="mb-0">${escapeHtml(rawText)}</p>`;
    };

    const isSafeUrl = (url) => {
        try {
            const parsed = new URL(url, window.location.origin);
            return parsed.origin === window.location.origin && (parsed.protocol === 'http:' || parsed.protocol === 'https:');
        } catch {
            return false;
        }
    };

    const scrollToBottom = () => {
        messagesEl.scrollTop = messagesEl.scrollHeight;
    };

    const saveState = () => {
        try {
            sessionStorage.setItem(STORAGE_KEY, JSON.stringify(messages.slice(-20)));
        } catch {
            // Ignore storage quota issues
        }
    };

    const renderMessageNode = (entry) => {
        const wrapper = document.createElement('div');
        wrapper.className = `ai-chat-msg ${entry.role === 'user' ? 'ai-chat-msg-user' : 'ai-chat-msg-model'}`;

        const bubble = document.createElement('div');
        bubble.className = 'ai-chat-bubble';

        if (entry.role === 'user') {
            if (typeof entry.thumb === 'string' && entry.thumb.startsWith('data:image/')) {
                const img = document.createElement('img');
                img.className = 'ai-chat-user-photo';
                img.src = entry.thumb;
                img.alt = 'Foto kendala yang dikirim';
                bubble.appendChild(img);
            }
            if (entry.text) {
                const caption = document.createElement('div');
                caption.className = 'ai-chat-user-caption';
                caption.textContent = entry.text;
                bubble.appendChild(caption);
            }
        } else {
            bubble.innerHTML = formatAiText(entry.text);

            if (Array.isArray(entry.articles) && entry.articles.length > 0) {
                const safeArticles = entry.articles.filter((art) => art && art.title && isSafeUrl(art.url));
                if (safeArticles.length > 0) {
                    const refs = document.createElement('div');
                    refs.className = 'ai-chat-refs';

                    const label = document.createElement('div');
                    label.className = 'ai-chat-refs-label';
                    label.textContent = 'Panduan Terkait';
                    refs.appendChild(label);

                    safeArticles.forEach((art) => {
                        const card = document.createElement('a');
                        card.className = 'ai-chat-ref-card';
                        card.href = art.url;

                        const info = document.createElement('div');
                        const title = document.createElement('div');
                        title.className = 'ai-chat-ref-title';
                        title.textContent = art.title;
                        info.appendChild(title);

                        if (art.category) {
                            const cat = document.createElement('div');
                            cat.className = 'ai-chat-ref-cat';
                            cat.textContent = art.category;
                            info.appendChild(cat);
                        }

                        const arrow = document.createElement('span');
                        arrow.setAttribute('aria-hidden', 'true');
                        arrow.innerHTML = '&rarr;';

                        card.appendChild(info);
                        card.appendChild(arrow);
                        refs.appendChild(card);
                    });

                    bubble.appendChild(refs);
                }
            }
        }

        wrapper.appendChild(bubble);
        return wrapper;
    };

    const renderAll = () => {
        messagesEl.querySelectorAll('[data-chat-entry]').forEach((el) => el.remove());
        messages.forEach((entry) => {
            const node = renderMessageNode(entry);
            node.dataset.chatEntry = '1';
            messagesEl.appendChild(node);
        });
        scrollToBottom();
    };

    const restoreState = () => {
        try {
            const saved = sessionStorage.getItem(STORAGE_KEY);
            if (saved) {
                const parsed = JSON.parse(saved);
                if (Array.isArray(parsed)) {
                    messages = parsed.filter((item) => item && (item.role === 'user' || item.role === 'model') && typeof item.text === 'string');
                    renderAll();
                }
            }
            if (sessionStorage.getItem(STORAGE_OPEN_KEY) === '1') {
                setOpen(true, false);
            }
        } catch {
            messages = [];
        }
    };

    const stopCamera = () => {
        if (cameraStream) {
            cameraStream.getTracks().forEach((track) => track.stop());
            cameraStream = null;
        }
        if (cameraVideo) {
            cameraVideo.srcObject = null;
        }
        if (cameraModal) {
            cameraModal.hidden = true;
        }
        panel.classList.remove('is-camera-active');
    };

    const startCamera = async (facing = currentFacing) => {
        if (isSending) return;
        currentFacing = facing;

        const isMobile = window.matchMedia?.('(pointer: coarse)').matches
            || /Android|iPhone|iPad|iPod/i.test(navigator.userAgent);

        if (!navigator.mediaDevices?.getUserMedia || !cameraModal || !cameraVideo) {
            if (isMobile && cameraFileInput) {
                cameraFileInput.click();
                return;
            }
            messages.push({
                role: 'model',
                text: 'Browser ini tidak mendukung akses kamera langsung. Pastikan mengakses via HTTPS atau gunakan tombol pilih foto galeri.',
                articles: [],
            });
            renderAll();
            return;
        }

        stopCamera();

        try {
            cameraStream = await navigator.mediaDevices.getUserMedia({
                video: {
                    facingMode: { ideal: currentFacing },
                    width: { ideal: 1280 },
                    height: { ideal: 960 },
                },
                audio: false,
            });
            cameraVideo.srcObject = cameraStream;
            cameraModal.hidden = false;
            panel.classList.add('is-camera-active');
            await cameraVideo.play().catch(() => {});
        } catch {
            stopCamera();
            if (isMobile && cameraFileInput) {
                cameraFileInput.click();
                return;
            }
            messages.push({
                role: 'model',
                text: 'Akses kamera tidak diizinkan atau perangkat kamera tidak ditemukan. Izinkan akses kamera di browser Anda, atau gunakan tombol pilih foto.',
                articles: [],
            });
            renderAll();
        }
    };

    const snapCameraPhoto = () => {
        if (!cameraVideo || !cameraVideo.videoWidth || !cameraVideo.videoHeight) return;

        const renderVideoScaled = (maxDim, quality) => {
            let width = cameraVideo.videoWidth;
            let height = cameraVideo.videoHeight;
            if (width > maxDim || height > maxDim) {
                const ratio = Math.min(maxDim / width, maxDim / height);
                width = Math.max(1, Math.round(width * ratio));
                height = Math.max(1, Math.round(height * ratio));
            }
            const canvas = document.createElement('canvas');
            canvas.width = width;
            canvas.height = height;
            const ctx = canvas.getContext('2d');
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, width, height);
            ctx.drawImage(cameraVideo, 0, 0, width, height);
            return canvas.toDataURL('image/jpeg', quality);
        };

        const fullDataUrl = renderVideoScaled(1280, 0.82);
        const thumbDataUrl = renderVideoScaled(260, 0.68);
        pendingImage = {
            mime_type: 'image/jpeg',
            data: fullDataUrl.split(',')[1] || '',
            thumb: thumbDataUrl,
            name: 'Hasil jepretan kamera',
        };

        stopCamera();
        if (previewImg) previewImg.src = pendingImage.thumb;
        if (previewName) previewName.textContent = pendingImage.name;
        if (previewWrap) previewWrap.hidden = false;
        input.focus();
    };

    const setOpen = (open, focusInput = true) => {
        if (!open) {
            stopCamera();
        }
        panel.hidden = !open;
        toggleBtn.hidden = open;
        widget.classList.toggle('is-open', open);
        toggleBtn.setAttribute('aria-expanded', String(open));
        try {
            sessionStorage.setItem(STORAGE_OPEN_KEY, open ? '1' : '0');
        } catch {
            // Ignore storage errors
        }
        if (open) {
            scrollToBottom();
            if (focusInput) input.focus();
        }
    };

    const autoResizeInput = () => {
        input.style.height = 'auto';
        input.style.height = `${Math.min(input.scrollHeight, 96)}px`;
    };

    const appendTypingIndicator = () => {
        const node = document.createElement('div');
        node.className = 'ai-chat-msg ai-chat-msg-model';
        node.id = 'aiChatTyping';
        node.innerHTML = `
            <div class="ai-chat-bubble">
                <div class="ai-chat-typing" aria-label="Asisten sedang mengetik">
                    <span></span><span></span><span></span>
                </div>
            </div>
        `;
        messagesEl.appendChild(node);
        scrollToBottom();
        return node;
    };

    const clearPendingImage = () => {
        pendingImage = null;
        if (fileInput) fileInput.value = '';
        if (cameraFileInput) cameraFileInput.value = '';
        if (previewWrap) previewWrap.hidden = true;
        if (previewImg) previewImg.removeAttribute('src');
    };

    const compressImageFile = (file) => new Promise((resolve, reject) => {
        if (!file || !ALLOWED_MIMES.includes(file.type)) {
            reject(new Error('Format foto harus JPG, PNG, atau WEBP.'));
            return;
        }
        if (file.size > 10 * 1024 * 1024) {
            reject(new Error('Ukuran foto terlalu besar (maksimal 10 MB).'));
            return;
        }

        const reader = new FileReader();
        reader.onerror = () => reject(new Error('Gagal membaca file foto.'));
        reader.onload = () => {
            const img = new Image();
            img.onerror = () => reject(new Error('File gambar tidak valid atau rusak.'));
            img.onload = () => {
                const renderScaled = (maxDim, quality) => {
                    let { width, height } = img;
                    if (width > maxDim || height > maxDim) {
                        const ratio = Math.min(maxDim / width, maxDim / height);
                        width = Math.max(1, Math.round(width * ratio));
                        height = Math.max(1, Math.round(height * ratio));
                    }
                    const canvas = document.createElement('canvas');
                    canvas.width = width;
                    canvas.height = height;
                    const ctx = canvas.getContext('2d');
                    ctx.fillStyle = '#ffffff';
                    ctx.fillRect(0, 0, width, height);
                    ctx.drawImage(img, 0, 0, width, height);
                    return canvas.toDataURL('image/jpeg', quality);
                };

                try {
                    const fullDataUrl = renderScaled(1280, 0.82);
                    const thumbDataUrl = renderScaled(260, 0.68);
                    const base64Data = fullDataUrl.split(',')[1] || '';
                    resolve({
                        mime_type: 'image/jpeg',
                        data: base64Data,
                        thumb: thumbDataUrl,
                        name: file.name || 'Foto kendala',
                    });
                } catch {
                    reject(new Error('Gagal memproses foto kendala.'));
                }
            };
            img.src = String(reader.result || '');
        };
        reader.readAsDataURL(file);
    });

    const handleSelectedFile = async (file) => {
        if (!file || isSending) return;
        try {
            const processed = await compressImageFile(file);
            pendingImage = processed;
            if (previewImg) previewImg.src = processed.thumb;
            if (previewName) previewName.textContent = processed.name;
            if (previewWrap) previewWrap.hidden = false;
            input.focus();
        } catch (err) {
            messages.push({
                role: 'model',
                text: err?.message || 'Format foto tidak didukung. Gunakan foto JPG, PNG, atau WEBP.',
                articles: [],
            });
            renderAll();
        }
    };

    const sendMessage = async (text) => {
        const clean = text.trim();
        const attached = pendingImage;
        if ((!attached && clean.length < 2) || isSending) return;

        isSending = true;
        sendBtn.disabled = true;
        if (attachBtn) attachBtn.disabled = true;
        if (cameraBtn) cameraBtn.disabled = true;
        input.value = '';
        autoResizeInput();
        clearPendingImage();

        const historyPayload = messages.slice(-6).map((m) => ({
            role: m.role,
            text: (m.text || '[Mengirim foto kendala IT]').slice(0, 1000),
        }));

        messages.push({
            role: 'user',
            text: clean,
            thumb: attached ? attached.thumb : undefined,
            articles: [],
        });
        saveState();
        renderAll();

        const typingNode = appendTypingIndicator();

        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const payload = {
                message: clean,
                history: historyPayload,
            };
            if (attached) {
                payload.image = {
                    mime_type: attached.mime_type,
                    data: attached.data,
                };
            }

            const res = await fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify(payload),
            });

            typingNode.remove();

            if (res.status === 429) {
                messages.push({
                    role: 'model',
                    text: 'Terlalu banyak permintaan dalam waktu singkat. Mohon tunggu sebentar lalu coba lagi ya.',
                    articles: [],
                });
            } else if (!res.ok) {
                const errData = await res.json().catch(() => ({}));
                messages.push({
                    role: 'model',
                    text: errData.message || 'Maaf, terjadi kendala saat memproses pertanyaan Anda. Silakan coba lagi.',
                    articles: [],
                });
            } else {
                const data = await res.json();
                messages.push({
                    role: 'model',
                    text: data.reply || 'Maaf, saya belum dapat memberikan jawaban saat ini.',
                    articles: Array.isArray(data.articles) ? data.articles : [],
                });
            }
        } catch {
            typingNode.remove();
            messages.push({
                role: 'model',
                text: 'Koneksi terputus. Pastikan perangkat Anda terhubung ke jaringan lalu coba kirim ulang.',
                articles: [],
            });
        } finally {
            saveState();
            renderAll();
            isSending = false;
            sendBtn.disabled = false;
            if (attachBtn) attachBtn.disabled = false;
            if (cameraBtn) cameraBtn.disabled = false;
            input.focus();
        }
    };

    toggleBtn.addEventListener('click', () => {
        setOpen(panel.hidden);
    });

    closeBtn?.addEventListener('click', () => {
        setOpen(false);
        toggleBtn.focus();
    });

    resetBtn?.addEventListener('click', () => {
        stopCamera();
        messages = [];
        clearPendingImage();
        try {
            sessionStorage.removeItem(STORAGE_KEY);
        } catch {
            // Ignore storage errors
        }
        renderAll();
        if (welcomeEl) welcomeEl.hidden = false;
        input.focus();
    });

    cameraBtn?.addEventListener('click', () => {
        startCamera(currentFacing);
    });

    cameraSnapBtn?.addEventListener('click', () => {
        snapCameraPhoto();
    });

    cameraCancelBtn?.addEventListener('click', () => {
        stopCamera();
        input.focus();
    });

    cameraFlipBtn?.addEventListener('click', () => {
        const nextFacing = currentFacing === 'environment' ? 'user' : 'environment';
        startCamera(nextFacing);
    });

    cameraFileInput?.addEventListener('change', () => {
        const file = cameraFileInput.files?.[0];
        if (file) {
            handleSelectedFile(file);
        }
    });

    attachBtn?.addEventListener('click', () => {
        fileInput?.click();
    });

    fileInput?.addEventListener('change', () => {
        const file = fileInput.files?.[0];
        if (file) {
            handleSelectedFile(file);
        }
    });

    removeImgBtn?.addEventListener('click', () => {
        clearPendingImage();
        input.focus();
    });

    panel.addEventListener('paste', (e) => {
        const items = e.clipboardData?.items;
        if (!items) return;
        for (const item of items) {
            if (item.kind === 'file' && item.type.startsWith('image/')) {
                const file = item.getAsFile();
                if (file) {
                    e.preventDefault();
                    handleSelectedFile(file);
                    break;
                }
            }
        }
    });

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        sendMessage(input.value);
    });

    input.addEventListener('input', autoResizeInput);

    input.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendMessage(input.value);
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !panel.hidden) {
            if (cameraModal && !cameraModal.hidden) {
                stopCamera();
                cameraBtn?.focus();
                return;
            }
            setOpen(false);
            toggleBtn.focus();
        }
    });

    messagesEl.querySelectorAll('[data-ai-prompt]').forEach((chip) => {
        chip.addEventListener('click', () => {
            const promptText = chip.getAttribute('data-ai-prompt') || '';
            sendMessage(promptText);
        });
    });

    document.querySelectorAll('[data-open-ai-chat]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            setOpen(true, true);
        });
    });

    restoreState();
}
