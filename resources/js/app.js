let highlighterPromise = null;

function getHighlighter() {
    if (!highlighterPromise) {
        highlighterPromise = Promise.all([
            import('shiki/core'),
            import('shiki/engine/javascript'),
            import('shiki/langs/bash.mjs'),
            import('shiki/langs/blade.mjs'),
            import('shiki/langs/css.mjs'),
            import('shiki/langs/html.mjs'),
            import('shiki/langs/javascript.mjs'),
            import('shiki/langs/php.mjs'),
            import('shiki/langs/yaml.mjs'),
            import('shiki/themes/github-dark-default.mjs'),
            import('shiki/themes/github-light-default.mjs'),
        ]).then(
            ([
                { createHighlighterCore },
                { createJavaScriptRegexEngine },
                langBash,
                langBlade,
                langCss,
                langHtml,
                langJs,
                langPhp,
                langYaml,
                themeDark,
                themeLight,
            ]) =>
                createHighlighterCore({
                    themes: [themeLight.default, themeDark.default],
                    langs: [langBlade.default, langPhp.default, langHtml.default, langCss.default, langJs.default, langBash.default, langYaml.default],
                    engine: createJavaScriptRegexEngine(),
                }),
        );
    }
    return highlighterPromise;
}

const SUPPORTED_LANGS = new Set(['blade', 'php', 'html', 'css', 'javascript', 'js', 'bash', 'sh', 'yaml', 'yml']);

function resolveLang(codeEl) {
    const explicit = codeEl.dataset.docsLang;
    if (explicit && SUPPORTED_LANGS.has(explicit)) return explicit;

    const match = codeEl.className.match(/language-([a-z0-9_-]+)/i);
    if (match && SUPPORTED_LANGS.has(match[1].toLowerCase())) {
        return match[1].toLowerCase();
    }

    return 'blade';
}

async function highlightDocsCode() {
    const blocks = document.querySelectorAll('[data-docs-code-wrap] pre > code, .lazy-prose pre > code, [data-tiptap-demo-preview] pre > code');
    if (blocks.length === 0) return;

    const highlighter = await getHighlighter();

    blocks.forEach((codeEl) => {
        if (codeEl.dataset.shikiDone === 'true') return;
        if (codeEl.closest('[data-tiptap-demo-preview]') && !/language-[a-z0-9_-]+/i.test(codeEl.className)) return;

        const lang = resolveLang(codeEl);
        const raw = codeEl.textContent || '';

        const html = highlighter.codeToHtml(raw, {
            lang,
            themes: {
                light: 'github-light-default',
                dark: 'github-dark-default',
            },
            defaultColor: 'light-dark()',
        });

        const template = document.createElement('template');
        template.innerHTML = html.trim();
        const highlightedPre = template.content.querySelector('pre');
        const highlightedCode = template.content.querySelector('code');

        if (highlightedCode) {
            codeEl.innerHTML = highlightedCode.innerHTML;
            if (highlightedPre?.style.color) {
                codeEl.style.color = highlightedPre.style.color;
            }
            codeEl.classList.add('shiki');
            codeEl.dataset.shikiDone = 'true';
        }
    });
}

window.highlightDocsCode = highlightDocsCode;

let tocObserver = null;

function initDocsToc() {
    if (tocObserver) {
        tocObserver.disconnect();
        tocObserver = null;
    }

    const article = document.querySelector('[data-docs-article]');
    const tocList = document.querySelector('[data-docs-toc-list]');
    const tocAside = document.querySelector('[data-docs-toc]');
    if (!article || !tocList || !tocAside) return;

    const headings = Array.from(article.querySelectorAll('[data-docs-toc-heading]'));
    if (headings.length === 0) {
        tocAside.classList.add('xl:hidden');
        return;
    }

    tocAside.classList.remove('xl:hidden');
    tocList.innerHTML = '';

    const usedIds = new Map();
    const linksById = new Map();

    headings.forEach((heading) => {
        let id = heading.dataset.tocId || heading.closest('section')?.id || '';
        if (!id) return;

        const count = usedIds.get(id) || 0;
        usedIds.set(id, count + 1);
        if (count > 0) {
            id = `${id}-${count + 1}`;
            const section = heading.closest('section');
            if (section) section.id = id;
            heading.dataset.tocId = id;
        }

        const label = heading.dataset.tocLabel || heading.textContent?.trim() || id;
        const level = Number(heading.dataset.tocLevel || 2);

        const link = document.createElement('a');
        link.href = `#${id}`;
        link.textContent = label;
        link.dataset.tocTarget = id;
        link.className = [
            'block truncate border-l-2 border-transparent py-1 pr-2 transition-colors',
            level >= 3 ? 'pl-5 text-[11px] text-muted hover:text-primary' : 'pl-3 font-medium text-secondary hover:text-primary',
        ].join(' ');

        link.addEventListener('click', (e) => {
            const target = document.getElementById(id);
            if (!target) return;
            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            history.replaceState(null, '', `#${id}`);
            setActiveToc(id);
        });

        tocList.appendChild(link);
        linksById.set(id, link);
    });

    const setActiveToc = (activeId) => {
        linksById.forEach((link, id) => {
            const active = id === activeId;
            link.classList.toggle('border-accent', active);
            link.classList.toggle('text-primary', active);
            link.classList.toggle('border-transparent', !active);
        });
    };

    const firstId = linksById.keys().next().value;
    if (firstId) setActiveToc(firstId);

    const scrollRoot = document.querySelector('.lazy-main');
    const targets = Array.from(linksById.keys())
        .map((id) => document.getElementById(id))
        .filter(Boolean);

    if (targets.length > 0 && 'IntersectionObserver' in window) {
        tocObserver = new IntersectionObserver(
            (entries) => {
                const visible = entries
                    .filter((entry) => entry.isIntersecting)
                    .sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top);
                if (visible.length > 0) {
                    setActiveToc(visible[0].target.id);
                }
            },
            {
                root: scrollRoot || null,
                rootMargin: '-8% 0px -72% 0px',
                threshold: 0,
            },
        );

        targets.forEach((el) => tocObserver.observe(el));
    }
}

function bootDocsPage() {
    highlightDocsCode();
    initDocsToc();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bootDocsPage);
} else {
    bootDocsPage();
}

document.addEventListener('livewire:navigating', () => {
    if (tocObserver) {
        tocObserver.disconnect();
        tocObserver = null;
    }
});

document.addEventListener('livewire:navigated', bootDocsPage);
