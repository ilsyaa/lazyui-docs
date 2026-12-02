@php
$basicCode = <<<'BLADE'
<x-lazy::button data-lazy-dialog-open="demo-dialog-basic">
    Archive Workspace
</x-lazy::button>

<x-lazy::dialog
    id="demo-dialog-basic"
    title="Archive workspace?"
    description="Members will keep read-only access until you restore it."
>
    <p class="text-sm leading-relaxed text-secondary">
        Project data, deployment history, and environment variables remain safely stored and can be restored anytime from settings.
    </p>

    <x-slot:footer>
        <div class="flex justify-end gap-2">
            <x-lazy::button variant="secondary" data-lazy-dialog-close>Cancel</x-lazy::button>
            <x-lazy::button data-lazy-dialog-close>Archive</x-lazy::button>
        </div>
    </x-slot:footer>
</x-lazy::dialog>
BLADE;

$advancedCode = <<<'BLADE'
{{-- Without header & footer: close button floats in the top-right corner --}}
<x-lazy::dialog id="minimal-dialog" size="sm">
    <div class="py-2 text-center">
        <div class="mx-auto mb-3 inline-flex size-10 items-center justify-center rounded-xl bg-elevated text-success">
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M20 6 9 17l-5-5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </div>
        <h3 class="text-base font-medium text-primary">Deployment published</h3>
        <p class="mt-1 text-sm text-secondary">Release v2.4.1 is live across 3 regions.</p>
        <div class="mt-5 flex justify-center">
            <x-lazy::button size="sm" data-lazy-dialog-close>Done</x-lazy::button>
        </div>
    </div>
</x-lazy::dialog>

{{-- Bare mode + subcomponents for split / custom layouts --}}
<x-lazy::dialog id="bare-split-dialog" size="lg" bare>
    <div class="grid sm:grid-cols-5">
        <div class="flex flex-col justify-between border-b border-subtle/60 bg-elevated/45 p-6 sm:col-span-2 sm:border-r sm:border-b-0">
            <div>
                <span class="inline-flex size-9 items-center justify-center rounded-xl bg-card text-primary shadow-xs">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M19 8v6M22 11h-6" />
                    </svg>
                </span>
                <p class="mt-4 text-sm font-medium text-primary">Invite collaborator</p>
                <p class="mt-1 text-xs leading-relaxed text-secondary">
                    New members immediately get access to repositories, deploy previews, and runtime logs.
                </p>
            </div>

            <div class="mt-6 space-y-2">
                <div class="flex items-center justify-between text-xs">
                    <span class="text-secondary">Active seats</span>
                    <span class="font-medium text-primary">3 / 10</span>
                </div>
                <div class="h-1.5 w-full overflow-hidden rounded-full bg-card">
                    <div class="h-full w-[30%] rounded-full bg-accent"></div>
                </div>
            </div>
        </div>

        <div class="flex flex-col sm:col-span-3">
            <x-lazy::dialog.header
                title="Member details"
                description="Enter an email address and choose an access role."
            />
            <x-lazy::dialog.body class="space-y-4 pt-0">
                <div>
                    <label class="block text-xs font-medium text-secondary">Email address</label>
                    <input
                        type="email"
                        placeholder="nadia@company.com"
                        class="mt-1.5 w-full rounded-lg border border-strong/70 bg-canvas/60 px-3 py-2 text-sm text-primary placeholder:text-muted transition-colors focus:border-accent focus:outline-none"
                    >
                </div>
                <div>
                    <label class="block text-xs font-medium text-secondary">Role</label>
                    <select class="mt-1.5 w-full rounded-lg border border-strong/70 bg-canvas/60 px-3 py-2 text-sm text-primary transition-colors focus:border-accent focus:outline-none">
                        <option>Developer</option>
                        <option>Admin</option>
                        <option>Viewer</option>
                    </select>
                </div>
            </x-lazy::dialog.body>
            <x-lazy::dialog.footer>
                <x-lazy::button variant="secondary" size="sm" data-lazy-dialog-close>Cancel</x-lazy::button>
                <x-lazy::button size="sm" data-lazy-dialog-close>Send Invite</x-lazy::button>
            </x-lazy::dialog.footer>
        </div>
    </div>
</x-lazy::dialog>
BLADE;

$sizesCode = <<<'BLADE'
<x-lazy::button variant="secondary" data-lazy-dialog-open="dialog-sm">Small</x-lazy::button>
<x-lazy::button variant="secondary" data-lazy-dialog-open="dialog-lg">Large</x-lazy::button>
<x-lazy::button variant="secondary" data-lazy-dialog-open="dialog-top">Top + Blur</x-lazy::button>

<x-lazy::dialog id="dialog-top" title="Deploy preview" position="top" size="md" backdrop="blur">
    ...
</x-lazy::dialog>
BLADE;

$scrollCode = <<<'BLADE'
<x-lazy::button variant="secondary" data-lazy-dialog-open="dialog-scroll">
    Open Scrollable Dialog
</x-lazy::button>

<x-lazy::dialog
    id="dialog-scroll"
    title="Release Notes"
    description="Header and footer stay fixed while long content scrolls with a floating scrollbar."
    size="md"
>
    <div class="space-y-4 text-sm leading-relaxed text-secondary">
        {{-- Long content automatically uses data-lazy-scroll --}}
    </div>

    <x-slot:footer>
        <div class="flex justify-end gap-2">
            <x-lazy::button variant="secondary" data-lazy-dialog-close>Close</x-lazy::button>
            <x-lazy::button data-lazy-dialog-close>Acknowledge</x-lazy::button>
        </div>
    </x-slot:footer>
</x-lazy::dialog>
BLADE;

$stackedCode = <<<'BLADE'
<x-lazy::button data-lazy-dialog-open="dialog-stack-1">
    Open Stacked Dialog
</x-lazy::button>

<x-lazy::dialog id="dialog-stack-1" title="API Key Settings" description="Manage access tokens for application integrations." size="md">
    <p class="text-sm text-secondary">Click the button below to open a Level 2 confirmation dialog on top of this one.</p>

    <x-slot:footer>
        <div class="flex justify-end gap-2">
            <x-lazy::button variant="secondary" data-lazy-dialog-close>Close</x-lazy::button>
            <x-lazy::button variant="danger" data-lazy-dialog-open="dialog-stack-2">Revoke Key</x-lazy::button>
        </div>
    </x-slot:footer>
</x-lazy::dialog>

<x-lazy::dialog id="dialog-stack-2" title="Confirm revoke" description="Press Esc to close only this dialog." size="xs">
    <p class="text-sm text-secondary">Integrations using this token will be disconnected immediately.</p>

    <x-slot:footer>
        <div class="flex justify-end gap-2">
            <x-lazy::button variant="secondary" size="sm" onclick="window.LazyDialog?.closeAll()">Close All</x-lazy::button>
            <x-lazy::button variant="danger" size="sm" data-lazy-dialog-close>Confirm</x-lazy::button>
        </div>
    </x-slot:footer>
</x-lazy::dialog>
BLADE;
@endphp

<div class="mb-10 space-y-8">
    <x-docs.preview
        title="Usage"
        description="Basic modal dialog with a title, description, and tonal footer."
        :code="$basicCode"
    >
        <x-lazy::button data-lazy-dialog-open="docs-dialog-basic">
            Archive Workspace
        </x-lazy::button>
    </x-docs.preview>

    <x-docs.preview
        title="Optional Header & Footer (Advanced)"
        description="Header and footer are optional. Omit them for compact status messages, or enable the bare prop with dialog subcomponents for custom split layouts."
        :code="$advancedCode"
    >
        <x-lazy::button variant="secondary" data-lazy-dialog-open="docs-dialog-minimal">
            Minimal (No Header/Footer)
        </x-lazy::button>
        <x-lazy::button variant="secondary" data-lazy-dialog-open="docs-dialog-bare">
            Split Layout (Bare)
        </x-lazy::button>
    </x-docs.preview>

    <x-docs.preview
        title="Sizes & Position"
        description="Configure modal width (xs to full), vertical position (center / top), and backdrop (dim / blur / none)."
        :code="$sizesCode"
    >
        <x-lazy::button variant="secondary" data-lazy-dialog-open="docs-dialog-sm">Small (sm)</x-lazy::button>
        <x-lazy::button variant="secondary" data-lazy-dialog-open="docs-dialog-lg">Large (lg)</x-lazy::button>
        <x-lazy::button variant="secondary" data-lazy-dialog-open="docs-dialog-top">Top + Blur</x-lazy::button>
    </x-docs.preview>

    <x-docs.preview
        title="Scrollable Content"
        description="The dialog body automatically uses a floating scrollbar (data-lazy-scroll) when content exceeds the viewport height."
        :code="$scrollCode"
    >
        <x-lazy::button variant="secondary" data-lazy-dialog-open="docs-dialog-scroll">
            Open Scrollable Dialog
        </x-lazy::button>
    </x-docs.preview>

    <x-docs.preview
        title="Stacked Dialog"
        description="Open nested dialogs; background dialogs dim automatically and pressing Esc closes only the topmost dialog."
        :code="$stackedCode"
    >
        <x-lazy::button variant="secondary" data-lazy-dialog-open="docs-dialog-stack-1">
            Open Stacked Dialog
        </x-lazy::button>
    </x-docs.preview>

    {{-- Basic Dialog --}}
    <x-lazy::dialog
        id="docs-dialog-basic"
        title="Archive workspace?"
        description="Members will keep read-only access until you restore it."
    >
        <p class="text-sm leading-relaxed text-secondary">
            Project data, deployment history, and environment variables remain safely stored and can be restored anytime from settings.
        </p>

        <x-slot:footer>
            <div class="flex justify-end gap-2">
                <x-lazy::button variant="secondary" data-lazy-dialog-close>Cancel</x-lazy::button>
                <x-lazy::button data-lazy-dialog-close>Archive</x-lazy::button>
            </div>
        </x-slot:footer>
    </x-lazy::dialog>

    {{-- Minimal Dialog (No Header / Footer) --}}
    <x-lazy::dialog id="docs-dialog-minimal" size="sm">
        <div class="py-2 text-center">
            <div class="mx-auto mb-3 inline-flex size-10 items-center justify-center rounded-xl bg-elevated text-success">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 6 9 17l-5-5" />
                </svg>
            </div>
            <h3 class="text-base font-medium text-primary">Deployment published</h3>
            <p class="mt-1 text-sm text-secondary">Release v2.4.1 is live across 3 regions.</p>
            <div class="mt-5 flex justify-center">
                <x-lazy::button size="sm" data-lazy-dialog-close>Done</x-lazy::button>
            </div>
        </div>
    </x-lazy::dialog>

    {{-- Bare Split Dialog (Advanced) --}}
    <x-lazy::dialog id="docs-dialog-bare" size="lg" bare>
        <div class="grid sm:grid-cols-5">
            <div class="flex flex-col justify-between border-b border-subtle/60 bg-elevated/45 p-6 sm:col-span-2 sm:border-r sm:border-b-0">
                <div>
                    <span class="inline-flex size-9 items-center justify-center rounded-xl bg-card text-primary shadow-xs">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M19 8v6M22 11h-6" />
                        </svg>
                    </span>
                    <p class="mt-4 text-sm font-medium text-primary">Invite collaborator</p>
                    <p class="mt-1 text-xs leading-relaxed text-secondary">
                        New members immediately get access to repositories, deploy previews, and runtime logs.
                    </p>
                </div>

                <div class="mt-6 space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-secondary">Active seats</span>
                        <span class="font-medium text-primary">3 / 10</span>
                    </div>
                    <div class="h-1.5 w-full overflow-hidden rounded-full bg-card">
                        <div class="h-full w-[30%] rounded-full bg-accent"></div>
                    </div>
                </div>
            </div>

            <div class="flex flex-col sm:col-span-3">
                <x-lazy::dialog.header
                    title="Member details"
                    description="Enter an email address and choose an access role."
                />
                <x-lazy::dialog.body class="space-y-4 pt-0">
                    <div>
                        <label for="docs-invite-email" class="block text-xs font-medium text-secondary">Email address</label>
                        <input
                            id="docs-invite-email"
                            type="email"
                            placeholder="nadia@company.com"
                            class="mt-1.5 w-full rounded-lg border border-strong/70 bg-canvas/60 px-3 py-2 text-sm text-primary placeholder:text-muted transition-colors focus:border-accent focus:outline-none"
                        >
                    </div>
                    <div>
                        <label for="docs-invite-role" class="block text-xs font-medium text-secondary">Role</label>
                        <select
                            id="docs-invite-role"
                            class="mt-1.5 w-full rounded-lg border border-strong/70 bg-canvas/60 px-3 py-2 text-sm text-primary transition-colors focus:border-accent focus:outline-none"
                        >
                            <option>Developer</option>
                            <option>Admin</option>
                            <option>Viewer</option>
                        </select>
                    </div>
                </x-lazy::dialog.body>
                <x-lazy::dialog.footer>
                    <x-lazy::button variant="secondary" size="sm" data-lazy-dialog-close>Cancel</x-lazy::button>
                    <x-lazy::button size="sm" data-lazy-dialog-close>Send Invite</x-lazy::button>
                </x-lazy::dialog.footer>
            </div>
        </div>
    </x-lazy::dialog>

    {{-- Sizes & Position Dialogs --}}
    <x-lazy::dialog id="docs-dialog-sm" title="Small Dialog" description="The max-w-md size is ideal for concise confirmations." size="sm">
        <p class="text-sm leading-relaxed text-secondary">
            Use <code class="text-xs text-primary">xs</code> or <code class="text-xs text-primary">sm</code> for brief messages to keep the user's focus.
        </p>
        <x-slot:footer>
            <div class="flex justify-end">
                <x-lazy::button size="sm" data-lazy-dialog-close>Got it</x-lazy::button>
            </div>
        </x-slot:footer>
    </x-lazy::dialog>

    <x-lazy::dialog id="docs-dialog-lg" title="Workspace Permissions" description="The max-w-2xl size works well for multi-column forms or detailed lists." size="lg">
        <div class="grid gap-3 sm:grid-cols-2">
            <div class="rounded-xl bg-elevated/60 p-4">
                <p class="text-sm font-medium text-primary">Deployment Access</p>
                <p class="mt-1 text-xs leading-relaxed text-secondary">Allow members to run preview builds and roll back releases.</p>
            </div>
            <div class="rounded-xl bg-elevated/60 p-4">
                <p class="text-sm font-medium text-primary">Environment Secrets</p>
                <p class="mt-1 text-xs leading-relaxed text-secondary">Only owners can view or rotate production API tokens.</p>
            </div>
        </div>
        <x-slot:footer>
            <div class="flex justify-end gap-2">
                <x-lazy::button variant="secondary" data-lazy-dialog-close>Cancel</x-lazy::button>
                <x-lazy::button data-lazy-dialog-close>Save Changes</x-lazy::button>
            </div>
        </x-slot:footer>
    </x-lazy::dialog>

    <x-lazy::dialog id="docs-dialog-top" title="Top Positioned Dialog" description="Appears at the top of the viewport with a blurred backdrop." position="top" size="md" backdrop="blur">
        <p class="text-sm leading-relaxed text-secondary">
            The <code class="text-xs text-primary">top</code> position works well for quick search dialogs, command palettes, or forms with dynamic height.
        </p>
        <x-slot:footer>
            <div class="flex justify-end">
                <x-lazy::button variant="secondary" size="sm" data-lazy-dialog-close>Close</x-lazy::button>
            </div>
        </x-slot:footer>
    </x-lazy::dialog>

    {{-- Scrollable Content Dialog --}}
    <x-lazy::dialog
        id="docs-dialog-scroll"
        title="Release Notes"
        description="Hover or scroll the content area to see the floating scrollbar."
        size="md"
    >
        <div class="space-y-5 pb-2 text-sm leading-relaxed text-secondary">
            <div>
                <h3 class="font-medium text-primary">v2.4 — Floating Overlay Scrollbar</h3>
                <p class="mt-1">
                    All scrollable areas in sidebars, sheets, and dialogs now use the <code class="text-xs text-primary">data-lazy-scroll</code> module, floating over content without shifting the layout and auto-hiding when idle.
                </p>
            </div>
            <div>
                <h3 class="font-medium text-primary">v2.3 — Centered Dialog Component</h3>
                <p class="mt-1">
                    Added a modal component built on native <code class="text-xs text-primary">&lt;dialog&gt;</code> with built-in focus trapping, Motion spring animations, and stack management for nested modals.
                </p>
            </div>
            <div>
                <h3 class="font-medium text-primary">v2.2 — Collapsible Minimal Sidebar</h3>
                <p class="mt-1">
                    The desktop sidebar supports smooth transitions between normal mode and a minimal icon rail via the header button or the <code class="text-xs text-primary">Ctrl + B</code> keyboard shortcut.
                </p>
            </div>
            <div>
                <h3 class="font-medium text-primary">v2.1 — Surface Style Contrast System</h3>
                <p class="mt-1">
                    <code class="text-xs text-primary">Shadow</code>, <code class="text-xs text-primary">Border</code>, and <code class="text-xs text-primary">Flat</code> modes now separate structural surface elevation from inner controls to stay consistent across Light and Dark modes.
                </p>
            </div>
            <div>
                <h3 class="font-medium text-primary">v2.0 — Livewire Navigate Persistence</h3>
                <p class="mt-1">
                    Page-to-page navigation feels instant while preserving sidebar state, scroll position, and active menu highlights without flickering.
                </p>
            </div>
            <div>
                <h3 class="font-medium text-primary">v1.9 — Semantic Design Tokens</h3>
                <p class="mt-1">
                    All components use semantic color tokens powered by CSS custom properties and <code class="text-xs text-primary">light-dark()</code> so theme switching happens instantly without a flash.
                </p>
            </div>
            <div>
                <h3 class="font-medium text-primary">v1.8 — Typography &amp; Font Switcher</h3>
                <p class="mt-1">
                    Inter, System Sans, Monospace, and Serif font options are available directly from the Appearance Settings panel with no extra build configuration required.
                </p>
            </div>
        </div>

        <x-slot:footer>
            <div class="flex justify-end gap-2">
                <x-lazy::button variant="secondary" data-lazy-dialog-close>Close</x-lazy::button>
                <x-lazy::button data-lazy-dialog-close>Acknowledge</x-lazy::button>
            </div>
        </x-slot:footer>
    </x-lazy::dialog>

    {{-- Stacked Dialog Level 1 & 2 --}}
    <x-lazy::dialog
        id="docs-dialog-stack-1"
        title="API Key Settings"
        description="Manage access tokens for external integrations."
        size="md"
    >
        <x-slot:icon>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4" />
            </svg>
        </x-slot:icon>

        <p class="text-sm leading-relaxed text-secondary">
            Production token was last used 4 minutes ago. Click <strong>Revoke Key</strong> to open a Level 2 confirmation dialog on top of this one.
        </p>

        <x-slot:footer>
            <div class="flex justify-end gap-2">
                <x-lazy::button variant="secondary" data-lazy-dialog-close>Close</x-lazy::button>
                <x-lazy::button variant="danger" data-lazy-dialog-open="docs-dialog-stack-2">Revoke Key</x-lazy::button>
            </div>
        </x-slot:footer>
    </x-lazy::dialog>

    <x-lazy::dialog
        id="docs-dialog-stack-2"
        title="Revoke production key?"
        description="Press Esc to close only this dialog without closing the one underneath."
        size="xs"
    >
        <p class="text-sm leading-relaxed text-secondary">
            All services using this token will lose access until a new token is configured.
        </p>

        <x-slot:footer>
            <div class="flex justify-end gap-2">
                <x-lazy::button variant="secondary" size="sm" onclick="window.LazyDialog?.closeAll()">Close All</x-lazy::button>
                <x-lazy::button variant="danger" size="sm" data-lazy-dialog-close>Confirm</x-lazy::button>
            </div>
        </x-slot:footer>
    </x-lazy::dialog>
</div>
