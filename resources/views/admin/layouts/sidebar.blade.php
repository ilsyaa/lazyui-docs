<div class="flex min-h-0 flex-1 flex-col">
    {{-- Search input --}}
    <div class="p-3">
        <label class="relative flex items-center">
            <svg class="pointer-events-none absolute left-2.5 size-3.5 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="11" cy="11" r="8" />
                <path d="m21 21-4.3-4.3" />
            </svg>
            <input
                type="search"
                placeholder="Search anything..."
                class="w-full rounded-lg border border-subtle bg-elevated/70 py-1.5 pr-3 pl-8 text-xs text-primary placeholder:text-muted focus:border-secondary focus:outline-hidden"
            >
        </label>

        {{-- Quick shortcut tiles --}}
        <div class="mt-3 grid grid-cols-4 gap-1.5">
            <a href="{{ url('/admin') }}" title="Dashboard" class="flex h-9 items-center justify-center rounded-lg border border-subtle bg-elevated text-primary transition-colors hover:border-secondary/50">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <rect width="7" height="7" x="3" y="3" rx="1" />
                    <rect width="7" height="7" x="14" y="3" rx="1" />
                    <rect width="7" height="7" x="14" y="14" rx="1" />
                    <rect width="7" height="7" x="3" y="14" rx="1" />
                </svg>
            </a>
            <a href="#" title="Analytics" class="flex h-9 items-center justify-center rounded-lg border border-subtle bg-elevated/50 text-secondary transition-colors hover:bg-elevated hover:text-primary">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <path d="M3 3v18h18" />
                    <path d="m19 9-5 5-4-4-3 3" />
                </svg>
            </a>
            <a href="#" title="Inbox" class="flex h-9 items-center justify-center rounded-lg border border-subtle bg-elevated/50 text-secondary transition-colors hover:bg-elevated hover:text-primary">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <polyline points="22 12 16 12 14 15 10 15 8 12 2 12" />
                    <path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z" />
                </svg>
            </a>
            <a href="#" title="Settings" class="flex h-9 items-center justify-center rounded-lg border border-subtle bg-elevated/50 text-secondary transition-colors hover:bg-elevated hover:text-primary">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <circle cx="12" cy="12" r="3" />
                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z" />
                </svg>
            </a>
        </div>
    </div>

    {{-- Scrollable Navigation Groups --}}
    <div class="flex-1 space-y-5 overflow-y-auto px-3 pb-4">
        {{-- Group: Workspace --}}
        <div>
            <div class="mb-1.5 flex items-center justify-between px-2">
                <span class="text-xs font-medium uppercase tracking-wider text-muted">Workspace</span>
                <span class="text-xs text-muted">4</span>
            </div>
            <ul class="space-y-0.5">
                <li>
                    <a
                        href="{{ url('/admin') }}"
                        class="flex items-center justify-between rounded-lg border border-subtle bg-elevated px-2.5 py-1.5 text-sm font-medium text-primary"
                    >
                        <span class="flex items-center gap-2.5 truncate">
                            <span class="size-2 shrink-0 rounded-full bg-warning"></span>
                            <span class="truncate">Overview</span>
                        </span>
                        <span class="rounded bg-warning/15 px-1.5 py-0.5 text-xs font-medium text-warning">approve</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="flex items-center justify-between rounded-lg px-2.5 py-1.5 text-sm text-secondary transition-colors hover:bg-elevated/60 hover:text-primary">
                        <span class="flex items-center gap-2.5 truncate">
                            <span class="size-2 shrink-0 rounded-full bg-success"></span>
                            <span class="truncate">Users</span>
                        </span>
                        <span class="text-xs text-muted">128</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="flex items-center justify-between rounded-lg px-2.5 py-1.5 text-sm text-secondary transition-colors hover:bg-elevated/60 hover:text-primary">
                        <span class="flex items-center gap-2.5 truncate">
                            <span class="size-2 shrink-0 rounded-full bg-secondary"></span>
                            <span class="truncate">Orders</span>
                        </span>
                        <span class="text-xs text-muted">14</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="flex items-center justify-between rounded-lg px-2.5 py-1.5 text-sm text-secondary transition-colors hover:bg-elevated/60 hover:text-primary">
                        <span class="flex items-center gap-2.5 truncate">
                            <span class="size-2 shrink-0 rounded-full bg-danger"></span>
                            <span class="truncate">Reports</span>
                        </span>
                    </a>
                </li>
            </ul>
        </div>

        {{-- Group: Recent --}}
        <div>
            <div class="mb-1.5 px-2">
                <span class="text-xs font-medium uppercase tracking-wider text-muted">Recent</span>
            </div>
            <ul class="space-y-0.5">
                <li>
                    <a href="#" class="flex items-center justify-between rounded-lg px-2.5 py-1.5 text-sm text-secondary transition-colors hover:bg-elevated/60 hover:text-primary">
                        <span class="truncate">Monthly Billing</span>
                        <span class="text-xs text-muted">18:02</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="flex items-center justify-between rounded-lg px-2.5 py-1.5 text-sm text-secondary transition-colors hover:bg-elevated/60 hover:text-primary">
                        <span class="truncate">API Access Keys</span>
                        <span class="text-xs text-muted">17:40</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="flex items-center justify-between rounded-lg px-2.5 py-1.5 text-sm text-secondary transition-colors hover:bg-elevated/60 hover:text-primary">
                        <span class="truncate">Audit Logs</span>
                        <span class="text-xs text-muted">Mon</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    {{-- Bottom Sidebar Footer --}}
    <div class="flex items-center justify-between border-t border-subtle px-3 py-2.5">
        <div class="flex items-center gap-2.5 truncate">
            <span class="flex size-7 shrink-0 items-center justify-center rounded-full border border-subtle bg-elevated text-xs font-medium text-primary">
                AD
            </span>
            <div class="min-w-0">
                <p class="truncate text-xs font-medium text-primary">Administrator</p>
                <p class="truncate text-xs text-muted">admin@example.com</p>
            </div>
        </div>
    </div>
</div>
