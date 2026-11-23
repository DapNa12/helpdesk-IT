import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import fs from 'node:fs';
import path from 'node:path';

function collectUsedTokens() {
    const tokens = new Set([
        'show', 'showing', 'hide', 'hiding', 'fade', 'collapse', 'collapsing', 'collapsed',
        'active', 'disabled', 'dropdown-menu', 'dropdown-item', 'dropdown-header', 'dropdown-divider',
        'offcanvas', 'offcanvas-start', 'offcanvas-header', 'offcanvas-body', 'offcanvas-title', 'offcanvas-backdrop',
        'modal', 'modal-backdrop', 'modal-open', 'modal-dialog', 'modal-content', 'modal-dialog-centered', 'modal-lg',
        'pagination', 'page-item', 'page-link', 'is-invalid', 'is-valid', 'is-selected', 'invalid-feedback',
        'sidebar-collapsed', 'toc-item', 'toc-level-1', 'toc-level-2', 'toc-link', 'lucide', 'mark',
        'btn-close', 'btn-close-white', 'vr', 'table', 'table-hover', 'table-responsive',
        'img-fluid', 'figure', 'figcaption', 'blockquote', 'code', 'pre', 'kbd',
        'ul', 'ol', 'li', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'p', 'a', 'hr', 'small', 'strong', 'em',
        'd-flex', 'justify-items-center', 'justify-content-between', 'flex-fill', 'd-sm-none',
        'd-none', 'flex-sm-fill', 'd-sm-flex', 'align-items-sm-center', 'justify-content-sm-between',
    ]);

    const scanDir = (dir) => {
        if (!fs.existsSync(dir)) return;
        for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
            const fullPath = path.join(dir, entry.name);
            if (entry.isDirectory()) {
                scanDir(fullPath);
            } else if (/\.(blade\.php|php|js)$/.test(entry.name)) {
                const content = fs.readFileSync(fullPath, 'utf8');
                const matches = content.match(/[a-zA-Z0-9_-]+/g);
                if (matches) {
                    for (const token of matches) tokens.add(token);
                }
            }
        }
    };

    scanDir(path.resolve('resources/views'));
    scanDir(path.resolve('resources/js'));
    scanDir(path.resolve('app'));
    scanDir(path.resolve('database'));

    return tokens;
}

function purgeUnusedCssPlugin() {
    let usedTokens = null;

    return {
        postcssPlugin: 'purge-unused-css',
        Once(root) {
            usedTokens ??= collectUsedTokens();

            root.walkRules((rule) => {
                if (rule.parent && rule.parent.type === 'atrule' && rule.parent.name.includes('keyframes')) {
                    return;
                }

                const keptSelectors = rule.selectors.filter((selector) => {
                    const clean = selector.replace(/\[[^\]]*\]/g, '');
                    const classMatches = clean.match(/\.[a-zA-Z0-9_-]+/g) || [];
                    const idMatches = clean.match(/#[a-zA-Z0-9_-]+/g) || [];

                    for (const cls of classMatches) {
                        if (!usedTokens.has(cls.slice(1))) return false;
                    }
                    for (const id of idMatches) {
                        if (!usedTokens.has(id.slice(1))) return false;
                    }
                    return true;
                });

                if (keptSelectors.length === 0) {
                    rule.remove();
                } else if (keptSelectors.length !== rule.selectors.length) {
                    rule.selectors = keptSelectors;
                }
            });

            root.walkAtRules((atRule) => {
                if ((atRule.name === 'media' || atRule.name === 'supports') && (!atRule.nodes || atRule.nodes.length === 0)) {
                    atRule.remove();
                }
            });
        },
    };
}

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js', 'resources/js/chart.js'],
            refresh: true,
        }),
    ],
    css: {
        postcss: {
            plugins: [purgeUnusedCssPlugin()],
        },
    },
});
