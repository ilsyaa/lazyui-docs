<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="light dark">

    <title>@yield('title', ucfirst('admin') . ' — ' . config('app.name', 'Laravel'))</title>

    <script src="{{ asset('assets/lazy/theme.js') }}"></script>

    @vite(['resources/css/lazy/app.css', 'resources/js/lazy/app.js'])
    @stack('styles')
</head>
<body class="bg-sidebar font-sans text-primary antialiased selection:bg-accent selection:text-accent-foreground">
    <div class="flex h-dvh flex-col overflow-hidden bg-sidebar lg:flex-row">
        {{-- Mobile Header (visible below lg) --}}
        <header class="flex h-14 shrink-0 items-center justify-between bg-sidebar px-4 lg:hidden">
            <div class="flex items-center gap-3">
                <button
                    id="lazy-drawer-open"
                    type="button"
                    aria-label="Open navigation"
                    aria-expanded="false"
                    aria-controls="lazy-mobile-drawer"
                    class="inline-flex size-8 items-center justify-center rounded-lg text-secondary transition-colors hover:bg-elevated hover:text-primary"
                >
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="4" x2="20" y1="6" y2="6" />
                        <line x1="4" x2="20" y1="12" y2="12" />
                        <line x1="4" x2="20" y1="18" y2="18" />
                    </svg>
                </button>
                <span class="text-sm font-semibold text-primary">{{ ucfirst('admin') }}</span>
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

        {{-- Desktop Sidebar --}}
        <aside class="hidden w-64 shrink-0 flex-col bg-sidebar lg:flex">
            @include('admin.layouts.sidebar')
        </aside>

        {{-- Mobile Navigation Drawer --}}
        <dialog
            id="lazy-mobile-drawer"
            aria-label="Navigation drawer"
            class="fixed inset-0 m-0 h-dvh max-h-none w-72 max-w-[82vw] border-0 bg-sidebar p-0 text-primary backdrop:bg-black/60 lg:hidden"
        >
            <div class="flex h-full flex-col">
                <div class="flex h-14 shrink-0 items-center justify-between px-4">
                    <span class="text-sm font-semibold text-primary">{{ ucfirst('admin') }}</span>
                    <button
                        id="lazy-drawer-close"
                        type="button"
                        autofocus
                        aria-label="Close navigation"
                        class="inline-flex size-8 items-center justify-center rounded-lg text-secondary transition-colors hover:bg-elevated hover:text-primary"
                    >
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </button>
                </div>
                <div class="flex min-h-0 flex-1 flex-col">
                    @include('admin.layouts.sidebar')
                </div>
            </div>
        </dialog>

        {{-- Inset Rounded Content Panel (full-bleed on mobile, inset on desktop) --}}
        <div class="flex min-h-0 min-w-0 flex-1 lg:py-2 lg:pr-2">
            <main class="min-w-0 flex-1 overflow-y-auto bg-canvas lg:rounded-2xl">
                <div class="w-full px-4 py-5 sm:px-6 lg:px-10 lg:py-8">
                    @yield('content')
                    {{ $slot ?? '' }}
                </div>
            </main>
        </div>
    </div>

    @include('admin.layouts.settings-sheet')

    @stack('scripts')
</body>
</html>
