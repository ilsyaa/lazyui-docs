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
    const blocks = document.querySelectorAll('[data-docs-code-wrap] pre > code, .lazy-prose pre > code');
    if (blocks.length === 0) return;

    const highlighter = await getHighlighter();

    blocks.forEach((codeEl) => {
        if (codeEl.dataset.shikiDone === 'true') return;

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

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', highlightDocsCode);
} else {
    highlightDocsCode();
}

document.addEventListener('livewire:navigated', highlightDocsCode);
