<div class="flex min-h-0 flex-1 flex-col">
    {{-- Brand / Workspace Switcher --}}
    <div class="p-3">
        <a href="{{ url('/admin') }}" class="flex items-center justify-between rounded-lg px-2 py-1.5 transition-colors hover:bg-elevated">
            <div class="flex items-center gap-2.5 truncate">
                <span class="flex size-7 shrink-0 items-center justify-center rounded-lg bg-accent text-xs font-bold text-accent-foreground">
                    {{ strtoupper(substr('admin', 0, 1)) }}
                </span>
                <span class="truncate text-sm font-semibold text-primary">{{ ucfirst('admin') }} Inc.</span>
            </div>
            <svg class="size-4 shrink-0 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m7 15 5 5 5-5" />
                <path d="m7 9 5-5 5 5" />
            </svg>
        </a>
    </div>

    {{-- Main Navigation (Solar Linear icons) --}}
    <div class="flex-1 overflow-y-auto px-3 py-2">
        <x-lazy::layout.nav>
            {{-- Group: Main --}}
            <x-lazy::layout.nav.group label="Main">
                <x-lazy::layout.nav.item href="{{ url('/admin') }}" :active="request()->is('admin')">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5" aria-hidden="true">
                            <path d="M7.88403 3.86687L5.88403 5.10813C3.98695 6.28551 3.0384 6.87421 2.5192 7.82274C2 8.77128 2 9.91549 2 12.2039V13.725C2 17.6258 2 19.5763 3.17157 20.7881C4.34315 22 6.22876 22 10 22H14C17.7712 22 19.6569 22 20.8284 20.7881C22 19.5763 22 17.6258 22 13.725V12.2039C22 9.91549 22 8.77128 21.4808 7.82274C20.9616 6.87421 20.0131 6.28551 18.116 5.10812L16.116 3.86687C14.1106 2.62229 13.1079 2 12 2C10.8921 2 9.88939 2.62229 7.88403 3.86687Z" />
                            <path d="M12 15L12 18" />
                        </svg>
                    </x-slot:icon>
                    Home
                </x-lazy::layout.nav.item>

                <x-lazy::layout.nav.item href="#" badge="12">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linejoin="round" d="M9 9.5H9.0001" />
                            <path stroke-linejoin="round" d="M15 9.5H15.0001" />
                            <path d="M11.1481 21.5H12.851C16.7834 21.5 18.7496 21.5 19.9152 20.3616C20.1262 20.1555 20.3138 19.9267 20.4745 19.6793C21.3622 18.3131 20.9766 16.3851 20.2054 12.5291C19.6682 9.84329 19.3996 8.50036 18.5122 7.63543C18.3482 7.47557 18.1707 7.3301 17.9818 7.20061C16.9596 6.5 15.5901 6.5 12.851 6.5H11.1481C8.40907 6.5 7.03956 6.5 6.01737 7.20061C5.82845 7.3301 5.651 7.47557 5.48697 7.63543C4.5995 8.50036 4.33092 9.84329 3.79375 12.5291C3.02255 16.3851 2.63695 18.3131 3.52461 19.6793C3.68534 19.9267 3.87293 20.1555 4.08398 20.3616C5.24955 21.5 7.21574 21.5 11.1481 21.5Z" />
                            <path d="M9 6.51973V5.5C9 3.84315 10.3431 2.5 12 2.5C13.6569 2.5 15 3.84315 15 5.5V6.51973" />
                        </svg>
                    </x-slot:icon>
                    Orders
                </x-lazy::layout.nav.item>

                <x-lazy::layout.nav.item href="#">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5" aria-hidden="true">
                            <path d="M17.5777 4.43152L15.5777 3.38197C13.8221 2.46066 12.9443 2 12 2C11.0557 2 10.1779 2.46066 8.42229 3.38197L6.42229 4.43152C4.27063 5.56066 3.19479 6.12523 2.5974 7.13974C2 8.15425 2 9.41667 2 11.9415V12.0585C2 14.5833 2 15.8458 2.5974 16.8603C3.19479 17.8748 4.27063 18.4393 6.42229 19.5685L8.42229 20.618C10.1779 21.5393 11.0557 22 12 22C12.9443 22 13.8221 21.5393 15.5777 20.618L17.5777 19.5685C19.7294 18.4393 20.8052 17.8748 21.4026 16.8603C22 15.8458 22 14.5833 22 12.0585V11.9415C22 9.41667 22 8.15425 21.4026 7.13974C20.8052 6.12523 19.7294 5.56066 17.5777 4.43152Z" />
                            <path d="M12 12L3 7.5M12 12V21.5M12 12L16.5 9.75L17 9.5M21 7.5L17 9.5M17 9.5V13M17 9.5L7.5 4.5" />
                        </svg>
                    </x-slot:icon>
                    Products
                </x-lazy::layout.nav.item>

                <x-lazy::layout.nav.item href="#">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5" aria-hidden="true">
                            <circle cx="9" cy="6" r="4" />
                            <path d="M15 9C16.6569 9 18 7.65685 18 6C18 4.34315 16.6569 3 15 3" />
                            <ellipse cx="9" cy="17" rx="7" ry="4" />
                            <path d="M18 14C19.7542 14.3847 21 15.3589 21 16.5C21 17.5293 19.9863 18.4229 18.5 18.8704" />
                        </svg>
                    </x-slot:icon>
                    Customers
                </x-lazy::layout.nav.item>
            </x-lazy::layout.nav.group>

            {{-- Group: Collapsible Submenu --}}
            <x-lazy::layout.nav.group label="Channels">
                <x-lazy::layout.nav.group label="Sales channels" collapsible open>
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5" aria-hidden="true">
                            <path d="M3.5 11.0334V14C3.5 17.7712 3.5 19.6569 4.67157 20.8284C5.84315 22 7.72876 22 11.5 22H12.5C16.2712 22 18.1569 22 19.3284 20.8284C20.5 19.6569 20.5 17.7712 20.5 14V11.0335" />
                            <path d="M9.4998 2H14.4998L15.1515 8.51737C15.338 10.382 13.8737 12 11.9998 12C10.1259 12 8.6616 10.382 8.84806 8.51737L9.4998 2Z" />
                            <path d="M9.49953 2H7.41722C6.5092 2 6.05518 2 5.66579 2.10675C4.8453 2.33168 4.1589 2.89439 3.77742 3.65484C3.59638 4.01573 3.50734 4.46093 3.32927 5.35133L2.73134 8.34093C2.35275 10.2339 3.80061 12 5.73106 12C7.30269 12 8.61862 10.8091 8.775 9.24527L9.49953 2Z" />
                            <path d="M14.5 2H16.5823C17.4903 2 17.9443 2 18.3337 2.10675C19.1542 2.33168 19.8406 2.89439 20.2221 3.65484C20.4031 4.01573 20.4922 4.46093 20.6703 5.35133L21.2682 8.34093C21.6468 10.2339 20.1989 12 18.2685 12C16.6968 12 15.3809 10.8091 15.2245 9.24527L14.5 2Z" />
                            <path d="M9.5 21.9913V18.5C9.5 17.5654 9.5 17.0981 9.70096 16.75C9.83261 16.522 10.022 16.3326 10.25 16.201C10.5981 16 11.0654 16 12 16C12.9346 16 13.4019 16 13.75 16.201C13.978 16.3326 14.1674 16.522 14.299 16.75C14.5 17.0981 14.5 17.5654 14.5 18.5V21.9913" />
                        </svg>
                    </x-slot:icon>
                    <x-lazy::layout.nav.item href="#">Online store</x-lazy::layout.nav.item>
                    <x-lazy::layout.nav.item href="#">Point of sale</x-lazy::layout.nav.item>

                    <x-lazy::layout.nav.group label="Marketplaces" collapsible>
                        <x-lazy::layout.nav.item href="#">Shopee</x-lazy::layout.nav.item>
                        <x-lazy::layout.nav.item href="#">Tokopedia</x-lazy::layout.nav.item>
                    </x-lazy::layout.nav.group>
                </x-lazy::layout.nav.group>

                <x-lazy::layout.nav.group label="Reports" collapsible>
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linejoin="round" d="M3 22H21" />
                            <path d="M5 19C4.05719 19 3.58579 19 3.29289 18.7071C3 18.4142 3 17.9428 3 17V11C3 10.0572 3 9.58579 3.29289 9.29289C3.58579 9 4.05719 9 5 9C5.94281 9 6.41421 9 6.70711 9.29289C7 9.58579 7 10.0572 7 11V17C7 17.9428 7 18.4142 6.70711 18.7071C6.41421 19 5.94281 19 5 19Z" />
                            <path d="M12 19C11.0572 19 10.5858 19 10.2929 18.7071C10 18.4142 10 17.9428 10 17V7C10 6.05719 10 5.58579 10.2929 5.29289C10.5858 5 11.0572 5 12 5C12.9428 5 13.4142 5 13.7071 5.29289C14 5.58579 14 6.05719 14 7V17C14 17.9428 14 18.4142 13.7071 18.7071C13.4142 19 12.9428 19 12 19Z" />
                            <path d="M19 19C18.0572 19 17.5858 19 17.2929 18.7071C17 18.4142 17 17.9428 17 17V4C17 3.05719 17 2.58579 17.2929 2.29289C17.5858 2 18.0572 2 19 2C19.9428 2 20.4142 2 20.7071 2.29289C21 2.58579 21 3.05719 21 4V17C21 17.9428 21 18.4142 20.7071 18.7071C20.4142 19 19.9428 19 19 19Z" />
                        </svg>
                    </x-slot:icon>
                    <x-lazy::layout.nav.item href="#">Revenue</x-lazy::layout.nav.item>
                    <x-lazy::layout.nav.item href="#">Traffic</x-lazy::layout.nav.item>
                </x-lazy::layout.nav.group>
            </x-lazy::layout.nav.group>
        </x-lazy::layout.nav>
    </div>

    {{-- Bottom Utility & Interactive Profile Menu --}}
    <div class="space-y-1 p-3">
        <button
            type="button"
            data-lazy-sheet-open="lazy-settings-sheet"
            class="flex w-full items-center gap-2.5 rounded-lg px-2.5 py-2 text-sm text-secondary transition-colors hover:bg-elevated/60 hover:text-primary"
        >
            <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5" aria-hidden="true">
                <circle cx="12" cy="12" r="3" />
                <path d="M12.0005 2C12.9324 2 13.3983 2 13.7658 2.15224C14.2559 2.35523 14.6452 2.74458 14.8482 3.23463C14.9409 3.45833 14.9772 3.71848 14.9914 4.09794C15.0122 4.65566 15.2982 5.17191 15.7816 5.45096C16.2649 5.73002 16.855 5.71959 17.3484 5.4588C17.6841 5.28136 17.9276 5.18269 18.1676 5.15109C18.6935 5.08185 19.2254 5.22436 19.6462 5.54727C19.9618 5.78945 20.1948 6.19297 20.6607 7C21.1267 7.80703 21.3596 8.21055 21.4116 8.60497C21.4808 9.13087 21.3383 9.66273 21.0154 10.0835C20.868 10.2757 20.6608 10.4371 20.3392 10.6392C19.8667 10.9361 19.5626 11.4418 19.5626 11.9999C19.5626 12.558 19.8666 13.0639 20.3392 13.3608C20.6607 13.5628 20.8679 13.7243 21.0153 13.9164C21.3382 14.3372 21.4807 14.8691 21.4115 15.395C21.3595 15.7894 21.1266 16.1929 20.6606 16.9999C20.1947 17.807 19.9617 18.2105 19.6461 18.4527C19.2253 18.7756 18.6934 18.9181 18.1675 18.8488C17.9275 18.8172 17.6841 18.7186 17.3484 18.5412C16.8549 18.2804 16.2648 18.2699 15.7815 18.549C15.2982 18.8281 15.0122 19.3443 14.9914 19.902C14.9772 20.2815 14.9409 20.5417 14.8482 20.7654C14.6452 21.2554 14.2559 21.6448 13.7658 21.8478C13.3983 22 12.9324 22 12.0005 22C11.0686 22 10.6027 22 10.2351 21.8478C9.74505 21.6448 9.35571 21.2554 9.15272 20.7654C9.06006 20.5417 9.0238 20.2815 9.0096 19.9021C8.98874 19.3443 8.70273 18.8281 8.21939 18.549C7.73605 18.27 7.14596 18.2804 6.65253 18.5412C6.31681 18.7186 6.07338 18.8173 5.83333 18.8489C5.30743 18.9181 4.77557 18.7756 4.35475 18.4527C4.03913 18.2106 3.80616 17.807 3.34022 17C2.87428 16.193 2.64131 15.7894 2.58938 15.395C2.52015 14.8691 2.66266 14.3373 2.98557 13.9165C3.13297 13.7244 3.34013 13.5629 3.66167 13.3608C4.13424 13.0639 4.43832 12.5581 4.43835 12C4.43838 11.4419 4.13429 10.936 3.66167 10.639C3.34019 10.437 3.13305 10.2756 2.98566 10.0835C2.66276 9.66266 2.52025 9.1308 2.58948 8.60491C2.64141 8.21048 2.87438 7.80697 3.34032 6.99993C3.80626 6.1929 4.03923 5.78938 4.35485 5.5472C4.77567 5.22429 5.30753 5.08178 5.83342 5.15102C6.07349 5.18262 6.31693 5.2813 6.65268 5.45876C7.14608 5.71954 7.73612 5.72996 8.21943 5.45093C8.70274 5.17189 8.98875 4.65568 9.0096 4.09799C9.02379 3.7185 9.06005 3.45834 9.15272 3.23463C9.35571 2.74458 9.74505 2.35523 10.2351 2.15224C10.6027 2 11.0686 2 12.0005 2Z" />
            </svg>
            <span>Settings</span>
        </button>

        <div class="relative" data-lazy-profile>
            {{-- Drop-up Profile Menu --}}
            <div
                id="lazy-profile-menu"
                role="menu"
                hidden
                class="lazy-surface absolute right-0 bottom-full left-0 z-20 mb-2 rounded-xl bg-card p-1.5"
            >
                <div class="px-2.5 py-2">
                    <p class="truncate text-sm font-medium text-primary">Administrator</p>
                    <p class="truncate text-xs text-muted">admin@example.com</p>
                </div>

                <div class="my-1 h-px bg-subtle"></div>

                <a
                    href="#"
                    role="menuitem"
                    class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 text-sm text-secondary transition-colors hover:bg-elevated/70 hover:text-primary"
                >
                    <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5" aria-hidden="true">
                        <circle cx="12" cy="9" r="3" />
                        <circle cx="12" cy="12" r="10" />
                        <path d="M17.9696 20C17.8105 17.1085 16.9252 15 12.0004 15C7.0757 15 6.1904 17.1085 6.03125 20" />
                    </svg>
                    <span>Account</span>
                </a>

                <button
                    type="button"
                    role="menuitem"
                    data-lazy-sheet-open="lazy-settings-sheet"
                    class="flex w-full items-center justify-between gap-2.5 rounded-lg px-2.5 py-2 text-sm text-secondary transition-colors hover:bg-elevated/70 hover:text-primary"
                >
                    <span class="flex items-center gap-2.5">
                        <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5" aria-hidden="true">
                            <circle cx="12" cy="12" r="5" />
                            <path d="M12 2V4M12 20V22M4 12L2 12M22 12L20 12M19.7773 4.22217L17.5553 6.25375M4.22266 4.22217L6.44467 6.25375M6.44531 17.5557L4.22309 19.7779M19.7773 19.7778L17.5553 17.5555" />
                        </svg>
                        <span>Appearance</span>
                    </span>
                    <kbd class="rounded bg-elevated px-1.5 py-0.5 font-mono text-xs text-muted">⌃D</kbd>
                </button>

                <div class="my-1 h-px bg-subtle"></div>

                <a
                    href="#"
                    role="menuitem"
                    class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 text-sm text-danger transition-colors hover:bg-danger/10"
                >
                    <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5" aria-hidden="true">
                        <path d="M9.00195 7C9.01406 4.82497 9.11051 3.64706 9.87889 2.87868C10.7576 2 12.1718 2 15.0002 2L16.0002 2C18.8286 2 20.2429 2 21.1215 2.87868C22.0002 3.75736 22.0002 5.17157 22.0002 8L22.0002 16C22.0002 18.8284 22.0002 20.2426 21.1215 21.1213C20.2429 22 18.8286 22 16.0002 22H15.0002C12.1718 22 10.7576 22 9.87889 21.1213C9.11051 20.3529 9.01406 19.175 9.00195 17" />
                        <path stroke-linejoin="round" d="M15 12L2 12M5.5 15L2 12L5.5 9" />
                    </svg>
                    <span>Log out</span>
                </a>
            </div>

            {{-- Profile Trigger --}}
            <button
                type="button"
                data-lazy-profile-toggle
                aria-haspopup="menu"
                aria-expanded="false"
                aria-controls="lazy-profile-menu"
                class="flex w-full items-center justify-between gap-2.5 rounded-xl px-2 py-2 text-left transition-colors hover:bg-elevated/70"
            >
                <div class="flex min-w-0 items-center gap-2.5">
                    <span class="relative flex size-8 shrink-0 items-center justify-center rounded-full bg-elevated text-xs font-semibold text-primary">
                        AD
                        <span class="absolute right-0 bottom-0 size-2 rounded-full bg-success ring-2 ring-sidebar"></span>
                    </span>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-medium leading-tight text-primary">Administrator</p>
                        <p class="truncate text-xs leading-tight text-muted">admin@example.com</p>
                    </div>
                </div>

                <svg class="size-4 shrink-0 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m7 15 5 5 5-5" />
                    <path d="m7 9 5-5 5 5" />
                </svg>
            </button>
        </div>
    </div>
</div>
