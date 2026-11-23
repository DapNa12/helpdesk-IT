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
