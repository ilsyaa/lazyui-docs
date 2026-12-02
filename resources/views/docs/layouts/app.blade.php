<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="light dark">

    <title>@yield('title', ucfirst('docs') . ' — ' . config('app.name', 'Laravel'))</title>

    <script src="{{ asset('assets/lazy/theme.js') }}" data-navigate-once></script>
    <script data-navigate-once>if(localStorage.getItem('lazy_sidebar_mode')==='minimal')document.documentElement.setAttribute('sidebar-mode','minimal');</script>

    @vite(['resources/css/lazy/app.css', 'resources/js/lazy/app.js', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-sidebar font-sans text-primary antialiased selection:bg-accent selection:text-accent-foreground">
    <div class="flex h-dvh flex-col overflow-hidden bg-sidebar lg:flex-row">
        {{-- Mobile Header (visible below lg) --}}
        <header class="flex h-14 shrink-0 items-center justify-between bg-sidebar px-4 lg:hidden">
            <div class="flex items-center gap-3">
                <button
                    id="lazy-sidebar-open"
                    type="button"
                    aria-label="Open navigation"
                    aria-expanded="false"
                    aria-controls="lazy-sidebar"
                    class="inline-flex size-8 items-center justify-center rounded-lg text-secondary transition-colors hover:bg-elevated hover:text-primary"
                >
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="4" x2="20" y1="6" y2="6" />
                        <line x1="4" x2="20" y1="12" y2="12" />
                        <line x1="4" x2="20" y1="18" y2="18" />
                    </svg>
                </button>
                <span class="text-sm font-semibold text-primary">{{ ucfirst('docs') }}</span>
            </div>

            <button
                type="button"
                onclick="window.LazySettings?.setTheme('toggle')"
                aria-label="Toggle theme"
                class="inline-flex size-8 items-center justify-center rounded-lg text-secondary transition-colors hover:bg-elevated hover:text-primary"
            >
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="4" />
                    <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41" />
                </svg>
            </button>
        </header>

        {{-- Mobile Backdrop --}}
        <div
            id="lazy-sidebar-backdrop"
            hidden
            aria-hidden="true"
            class="fixed inset-0 z-40 bg-black/50 transition-opacity duration-200 lg:hidden"
        ></div>

        {{-- Unified Responsive Sidebar (Drawer on mobile, static sidebar on desktop) --}}
        @persist('lazy-sidebar')
            <aside
                id="lazy-sidebar"
                class="fixed inset-y-0 left-0 z-50 flex w-68 max-w-[82vw] shrink-0 -translate-x-full flex-col bg-sidebar transition-transform duration-200 ease-out data-open:translate-x-0 lg:relative lg:z-30 lg:max-w-none lg:translate-x-0 lg:transition-none"
            >
                @include('docs.layouts.sidebar')
            </aside>
        @endpersist

        {{-- Main Content Panel --}}
        <main class="lazy-main min-h-0 min-w-0 flex-1 overflow-y-auto bg-canvas">
            @hasSection('header')
                @yield('header')
            @endif

            <div class="w-full px-4 py-5 sm:px-6 lg:px-10 lg:py-8">
                @yield('content')
                {{ $slot ?? '' }}
            </div>
        </main>
    </div>

    @include('docs.layouts.settings-sheet')
    @include('docs.layouts.search-dialog')

    @livewireScripts
    <script data-navigate-once>
        if (!window.__lazyDocsBound) {
            window.__lazyDocsBound = true;

            document.addEventListener('click', async (event) => {
                const target = event.target instanceof Element ? event.target : null;
                if (!target) return;

                const copyBtn = target.closest('[data-docs-copy]');
                if (copyBtn) {
                    const wrap = copyBtn.closest('[data-docs-code-wrap]');
                    const code = wrap?.querySelector('code')?.textContent || '';
                    if (!code) return;

                    try {
                        await navigator.clipboard.writeText(code);
                        const copyIcon = copyBtn.querySelector('[data-copy-icon]');
                        const checkIcon = copyBtn.querySelector('[data-check-icon]');
                        copyIcon?.classList.add('hidden');
                        checkIcon?.classList.remove('hidden');
                        setTimeout(() => {
                            copyIcon?.classList.remove('hidden');
                            checkIcon?.classList.add('hidden');
                        }, 1500);
                    } catch {
                        // Clipboard unavailable
                    }
                    return;
                }

                const searchItem = target.closest('#lazy-docs-search [data-search-item]');
                if (searchItem) {
                    const action = searchItem.getAttribute('data-search-action');
                    window.LazyDialog?.close('lazy-docs-search', true);
                    if (action === 'settings') {
                        window.LazySheet?.open('lazy-settings-sheet');
                    }
                }
            });

            const getVisibleSearchItems = () =>
                Array.from(document.querySelectorAll('#lazy-docs-search [data-search-item]')).filter(
                    (el) => !el.hidden
                );

            const setActiveSearchItem = (items, index) => {
                items.forEach((el, i) => {
                    const active = i === index;
                    el.setAttribute('data-active', active ? 'true' : 'false');
                    if (active) {
                        el.scrollIntoView({ block: 'nearest' });
                    }
                });
            };

            const filterSearchItems = (query) => {
                const root = document.getElementById('lazy-docs-search');
                if (!root) return;

                const q = query.trim().toLowerCase();
                const groups = root.querySelectorAll('[data-search-group]');
                let visibleCount = 0;

                groups.forEach((group) => {
                    let groupVisible = 0;
                    group.querySelectorAll('[data-search-item]').forEach((item) => {
                        const text = item.getAttribute('data-search-text') || '';
                        const match = q === '' || text.includes(q);
                        item.hidden = !match;
                        item.setAttribute('data-active', 'false');
                        if (match) {
                            groupVisible++;
                            visibleCount++;
                        }
                    });
                    group.hidden = groupVisible === 0;
                });

                const empty = document.getElementById('lazy-docs-search-empty');
                if (empty) empty.hidden = visibleCount > 0;

                const visible = getVisibleSearchItems();
                if (visible.length > 0) {
                    setActiveSearchItem(visible, 0);
                }
            };

            const focusSearchInput = () => {
                requestAnimationFrame(() => {
                    const input = document.getElementById('lazy-docs-search-input');
                    if (input instanceof HTMLInputElement) {
                        input.value = '';
                        filterSearchItems('');
                        input.focus();
                    }
                });
            };

            document.addEventListener('click', (event) => {
                const target = event.target instanceof Element ? event.target : null;
                if (target?.closest('[data-lazy-dialog-open="lazy-docs-search"]')) {
                    focusSearchInput();
                }
            });

            document.addEventListener('input', (event) => {
                const target = event.target;
                if (target instanceof HTMLInputElement && target.id === 'lazy-docs-search-input') {
                    filterSearchItems(target.value);
                }
            });

            document.addEventListener('keydown', (event) => {
                if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
                    event.preventDefault();
                    if (window.LazyDialog?.isOpen('lazy-docs-search')) {
                        window.LazyDialog.close('lazy-docs-search');
                    } else {
                        window.LazyDialog?.open('lazy-docs-search');
                        focusSearchInput();
                    }
                    return;
                }

                const dialog = document.getElementById('lazy-docs-search');
                if (!(dialog instanceof HTMLDialogElement) || !dialog.open) return;

                if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                    event.preventDefault();
                    const visible = getVisibleSearchItems();
                    if (visible.length === 0) return;

                    const currentIndex = visible.findIndex((el) => el.getAttribute('data-active') === 'true');
                    const delta = event.key === 'ArrowDown' ? 1 : -1;
                    const nextIndex = (currentIndex + delta + visible.length) % visible.length;
                    setActiveSearchItem(visible, nextIndex);
                } else if (event.key === 'Enter') {
                    const active = document.querySelector('#lazy-docs-search [data-search-item][data-active="true"]');
                    if (active instanceof HTMLElement && !active.hidden) {
                        event.preventDefault();
                        active.click();
                    }
                }
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
