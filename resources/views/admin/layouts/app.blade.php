<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="light dark">
    <script>
        try {
            document.querySelector('meta[name="color-scheme"]').content = localStorage.getItem('color-scheme') ?? 'light dark';
        } catch (e) {}
    </script>

    <title>@yield('title', ucfirst('admin') . ' — ' . config('app.name', 'Laravel'))</title>

    @vite(['resources/css/lazy/app.css', 'resources/js/lazy/app.js'])
    @stack('styles')
</head>
<body class="bg-sidebar text-primary antialiased selection:bg-accent selection:text-accent-foreground">
    <div class="flex h-dvh flex-col overflow-hidden bg-sidebar">
        @include('admin.layouts.header')

        <div class="flex min-h-0 flex-1 overflow-hidden">
            {{-- Desktop Sidebar --}}
            <aside class="hidden w-64 shrink-0 flex-col bg-sidebar lg:flex">
                @include('admin.layouts.sidebar')
            </aside>

            {{-- Mobile Navigation Drawer --}}
            <dialog id="lazy-mobile-drawer" class="lazy-drawer lg:hidden" aria-label="Navigation drawer">
                <div class="lazy-drawer-scroller">
                    <nav class="lazy-drawer-sheet flex flex-col border-r border-subtle bg-sidebar">
                        <div class="flex h-12 shrink-0 items-center justify-between border-b border-subtle px-4">
                            <span class="text-sm font-semibold tracking-tight text-primary">{{ ucfirst('admin') }}</span>
                            <button
                                id="lazy-drawer-close"
                                type="button"
                                autofocus
                                aria-label="Close navigation"
                                class="inline-flex size-7 items-center justify-center rounded-md text-secondary transition-colors hover:bg-elevated hover:text-primary"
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
                    </nav>
                </div>
            </dialog>

            {{-- Inset Main Content Panel --}}
            <div class="flex min-w-0 flex-1 px-2 pb-2 lg:pl-0">
                <main class="min-w-0 flex-1 overflow-y-auto rounded-xl border border-subtle bg-canvas">
                    <div class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                        @yield('content')
                        {{ $slot ?? '' }}
                    </div>
                </main>
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
