@php
$usageCode = <<<'BLADE'
<div class="grid gap-4 sm:grid-cols-2">
    <x-lazy::input
        name="email"
        type="email"
        label="Email address"
        label-trailing="Required"
        placeholder="nadia@company.com"
        hint="Used for deployment alerts and billing receipts."
        required
    />

    <x-lazy::input
        variant="filled"
        label="Workspace name"
        placeholder="Acme Engineering"
        hint="Filled variant without outer border."
    />
</div>
BLADE;

$sizesCode = <<<'BLADE'
<div class="space-y-3">
    <div class="flex items-center gap-2">
        <x-lazy::input size="xs" placeholder="Extra small (xs)" />
        <x-lazy::button size="xs" variant="secondary">Apply</x-lazy::button>
    </div>
    <div class="flex items-center gap-2">
        <x-lazy::input size="sm" placeholder="Small (sm)" />
        <x-lazy::button size="sm" variant="secondary">Apply</x-lazy::button>
    </div>
    <div class="flex items-center gap-2">
        <x-lazy::input size="md" placeholder="Default (md)" />
        <x-lazy::button size="md">Save</x-lazy::button>
    </div>
    <div class="flex items-center gap-2">
        <x-lazy::input size="lg" placeholder="Large (lg)" />
        <x-lazy::button size="lg">Continue</x-lazy::button>
    </div>
</div>
BLADE;

$addonsCode = <<<'BLADE'
<div class="grid gap-4 sm:grid-cols-2">
    <x-lazy::input type="search" kbd="⌘K" placeholder="Search components...">
        <x-slot:icon>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <circle cx="11" cy="11" r="8" />
                <path d="m21 21-4.3-4.3" />
            </svg>
        </x-slot:icon>
    </x-lazy::input>

    <x-lazy::input prefix="https://" suffix=".lazyui.dev" placeholder="my-project" />

    <x-lazy::input type="number" prefix="Rp" suffix="IDR" placeholder="250000" />

    <x-lazy::input loading placeholder="Checking domain availability..." value="lazyui-cloud" />
</div>
BLADE;

$interactiveCode = <<<'BLADE'
<div class="grid gap-4 sm:grid-cols-3">
    <x-lazy::input
        type="password"
        label="Password"
        revealable
        value="super-secret-key"
    />

    <x-lazy::input
        type="search"
        label="Clearable"
        clearable
        value="Production"
        placeholder="Type to filter..."
    />

    <x-lazy::input
        label="API Token"
        copyable
        readonly
        value="lzy_live_98a7f6c5d4"
    />
</div>
BLADE;

$groupCode = <<<'BLADE'
<div class="space-y-3">
    <x-lazy::input.group>
        <x-lazy::input.addon>https://</x-lazy::input.addon>
        <x-lazy::input placeholder="your-subdomain" />
        <x-lazy::input.addon>.lazyui.dev</x-lazy::input.addon>
    </x-lazy::input.group>

    <x-lazy::input.group>
        <x-lazy::input placeholder="Invite by email address..." />
        <x-lazy::button>Send Invite</x-lazy::button>
    </x-lazy::input.group>
</div>
BLADE;

$statesCode = <<<'BLADE'
<div class="grid gap-4 sm:grid-cols-2">
    <x-lazy::input
        label="Subdomain"
        value="admin"
        error="This subdomain is reserved and cannot be used."
    />

    <x-lazy::input
        label="Disabled"
        value="Read-only organization ID"
        disabled
    />

    <x-lazy::input
        type="date"
        label="Release date"
        value="2026-12-01"
    />

    <x-lazy::input
        type="file"
        label="Upload avatar"
    />
</div>
BLADE;
@endphp

<div class="mb-10 space-y-8">
    <x-docs.preview
        title="Usage & Variants"
        description="Supports label, labelTrailing, hint, as well as outline and filled variants."
        :code="$usageCode"
    >
        <div class="grid w-full gap-4 sm:grid-cols-2">
            <x-lazy::input
                name="preview_email"
                type="email"
                label="Email address"
                label-trailing="Required"
                placeholder="nadia@company.com"
                hint="Used for deployment alerts and billing receipts."
                required
            />

            <x-lazy::input
                variant="filled"
                label="Workspace name"
                placeholder="Acme Engineering"
                hint="Filled variant without outer border."
            />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Sizes & Button Parity"
        description="Each size (xs, sm, md, lg) matches the exact height and border radius of the Button component."
        :code="$sizesCode"
    >
        <div class="w-full space-y-3">
            <div class="flex items-center gap-2">
                <x-lazy::input size="xs" placeholder="Extra small (xs)" />
                <x-lazy::button size="xs" variant="secondary">Apply</x-lazy::button>
            </div>
            <div class="flex items-center gap-2">
                <x-lazy::input size="sm" placeholder="Small (sm)" />
                <x-lazy::button size="sm" variant="secondary">Apply</x-lazy::button>
            </div>
            <div class="flex items-center gap-2">
                <x-lazy::input size="md" placeholder="Default (md)" />
                <x-lazy::button size="md">Save</x-lazy::button>
            </div>
            <div class="flex items-center gap-2">
                <x-lazy::input size="lg" placeholder="Large (lg)" />
                <x-lazy::button size="lg">Continue</x-lazy::button>
            </div>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Icons, Prefix, Suffix & Keycap"
        description="Embed icons, prefix/suffix text, a loading spinner, or a shortcut keycap inside the input."
        :code="$addonsCode"
    >
        <div class="grid w-full gap-4 sm:grid-cols-2">
            <x-lazy::input type="search" kbd="⌘K" placeholder="Search components...">
                <x-slot:icon>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.3-4.3" />
                    </svg>
                </x-slot:icon>
            </x-lazy::input>

            <x-lazy::input prefix="https://" suffix=".lazyui.dev" placeholder="my-project" />

            <x-lazy::input type="number" prefix="Rp" suffix="IDR" placeholder="250000" />

            <x-lazy::input loading placeholder="Checking domain availability..." value="lazyui-cloud" />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Interactive Controls"
        description="Built-in revealable password toggle, clear (×) button, and copy-to-clipboard."
        :code="$interactiveCode"
    >
        <div class="grid w-full gap-4 sm:grid-cols-3">
            <x-lazy::input
                type="password"
                label="Password"
                revealable
                value="super-secret-key"
            />

            <x-lazy::input
                type="search"
                label="Clearable"
                clearable
                value="Production"
                placeholder="Type to filter..."
            />

            <x-lazy::input
                label="API Token"
                copyable
                readonly
                value="lzy_live_98a7f6c5d4"
            />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Input Group"
        description="Combine inputs, static addons, and action buttons into a single unified frame."
        :code="$groupCode"
    >
        <div class="w-full space-y-3">
            <x-lazy::input.group>
                <x-lazy::input.addon>https://</x-lazy::input.addon>
                <x-lazy::input placeholder="your-subdomain" />
                <x-lazy::input.addon>.lazyui.dev</x-lazy::input.addon>
            </x-lazy::input.group>

            <x-lazy::input.group>
                <x-lazy::input placeholder="Invite by email address..." />
                <x-lazy::button>Send Invite</x-lazy::button>
            </x-lazy::input.group>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Validation & Input Types"
        description="Supports error/invalid, disabled, date picker, and file upload states."
        :code="$statesCode"
    >
        <div class="grid w-full gap-4 sm:grid-cols-2">
            <x-lazy::input
                label="Subdomain"
                value="admin"
                error="This subdomain is reserved and cannot be used."
            />

            <x-lazy::input
                label="Disabled"
                value="Read-only organization ID"
                disabled
            />

            <x-lazy::input
                type="date"
                label="Release date"
                value="2026-12-01"
            />

            <x-lazy::input
                type="file"
                label="Upload avatar"
            />
        </div>
    </x-docs.preview>
</div>
