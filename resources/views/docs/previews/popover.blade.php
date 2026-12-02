@php
$usageCode = <<<'BLADE'
<x-lazy::popover title="Filter deployments" description="Narrow down results by status." width="w-80" close-button>
    <x-slot:trigger>
        <x-lazy::button variant="secondary">
            <x-slot:icon>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3" />
                </svg>
            </x-slot:icon>
            Filters
        </x-lazy::button>
    </x-slot:trigger>

    <div class="space-y-3">
        <x-lazy::select
            label="Environment"
            size="sm"
            :options="['production' => 'Production', 'staging' => 'Staging', 'preview' => 'Preview']"
            value="production"
        />
        <x-lazy::switch size="sm" label="Only failed builds" />
    </div>

    <x-slot:footer>
        <div class="flex justify-end gap-2">
            <x-lazy::button variant="secondary" size="sm" data-lazy-popover-close>Reset</x-lazy::button>
            <x-lazy::button size="sm" data-lazy-popover-close>Apply</x-lazy::button>
        </div>
    </x-slot:footer>
</x-lazy::popover>
BLADE;

$placementsCode = <<<'BLADE'
<div class="flex flex-wrap items-center gap-3">
    <x-lazy::popover position="top" arrow title="Top Placement">
        <x-slot:trigger><x-lazy::button variant="secondary" size="sm">Top + Arrow</x-lazy::button></x-slot:trigger>
        <p class="text-xs leading-relaxed text-secondary">Popover appears above the trigger with a pointer arrow.</p>
    </x-lazy::popover>

    <x-lazy::popover position="bottom" arrow title="Bottom Placement">
        <x-slot:trigger><x-lazy::button variant="secondary" size="sm">Bottom + Arrow</x-lazy::button></x-slot:trigger>
        <p class="text-xs leading-relaxed text-secondary">Popover appears centered below the trigger.</p>
    </x-lazy::popover>

    <x-lazy::popover position="left" arrow title="Left Placement">
        <x-slot:trigger><x-lazy::button variant="secondary" size="sm">Left + Arrow</x-lazy::button></x-slot:trigger>
        <p class="text-xs leading-relaxed text-secondary">Appears to the left of the trigger.</p>
    </x-lazy::popover>

    <x-lazy::popover position="right" arrow title="Right Placement">
        <x-slot:trigger><x-lazy::button variant="secondary" size="sm">Right + Arrow</x-lazy::button></x-slot:trigger>
        <p class="text-xs leading-relaxed text-secondary">Appears to the right of the trigger.</p>
    </x-lazy::popover>
</div>
BLADE;

$hoverBareCode = <<<'BLADE'
<x-lazy::popover hover position="bottom-start" width="w-72" bare>
    <x-slot:trigger>
        <x-lazy::button variant="ghost" size="sm">@nadia (Hover me)</x-lazy::button>
    </x-slot:trigger>

    <div class="p-4">
        <div class="flex items-center gap-3">
            <span class="inline-flex size-9 shrink-0 items-center justify-center rounded-full bg-elevated text-xs font-medium text-primary">
                NP
            </span>
            <div class="min-w-0">
                <p class="truncate text-sm font-medium text-primary">Nadia Putri</p>
                <p class="truncate text-xs text-muted">Staff Infrastructure Engineer</p>
            </div>
        </div>
        <p class="mt-3 text-xs leading-relaxed text-secondary">
            Maintaining edge deployments, queue workers, and runtime observability across 3 regions.
        </p>
    </div>
</x-lazy::popover>
BLADE;
@endphp

<div class="mb-10 space-y-8">
    <x-docs.preview
        title="Usage (Interactive Filter Popover)"
        description="Popover containing interactive form components (Select, Switch) with optional header and footer."
        :code="$usageCode"
    >
        <x-lazy::popover title="Filter deployments" description="Narrow down results by status." width="w-80" close-button>
            <x-slot:trigger>
                <x-lazy::button variant="secondary">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3" />
                        </svg>
                    </x-slot:icon>
                    Filters
                </x-lazy::button>
            </x-slot:trigger>

            <div class="space-y-3">
                <x-lazy::select
                    label="Environment"
                    size="sm"
                    :options="['production' => 'Production', 'staging' => 'Staging', 'preview' => 'Preview']"
                    value="production"
                />
                <x-lazy::switch size="sm" label="Only failed builds" />
            </div>

            <x-slot:footer>
                <div class="flex justify-end gap-2">
                    <x-lazy::button variant="secondary" size="sm" data-lazy-popover-close>Reset</x-lazy::button>
                    <x-lazy::button size="sm" data-lazy-popover-close>Apply</x-lazy::button>
                </div>
            </x-slot:footer>
        </x-lazy::popover>
    </x-docs.preview>

    <x-docs.preview
        title="Placements & Arrow"
        description="Supports 8 placement directions with auto-flip and an optional pointer arrow."
        :code="$placementsCode"
    >
        <div class="flex flex-wrap items-center gap-3">
            <x-lazy::popover position="top" arrow title="Top Placement">
                <x-slot:trigger><x-lazy::button variant="secondary" size="sm">Top + Arrow</x-lazy::button></x-slot:trigger>
                <p class="text-xs leading-relaxed text-secondary">Popover appears above the trigger with a pointer arrow.</p>
            </x-lazy::popover>

            <x-lazy::popover position="bottom" arrow title="Bottom Placement">
                <x-slot:trigger><x-lazy::button variant="secondary" size="sm">Bottom + Arrow</x-lazy::button></x-slot:trigger>
                <p class="text-xs leading-relaxed text-secondary">Popover appears centered below the trigger.</p>
            </x-lazy::popover>

            <x-lazy::popover position="left" arrow title="Left Placement">
                <x-slot:trigger><x-lazy::button variant="secondary" size="sm">Left + Arrow</x-lazy::button></x-slot:trigger>
                <p class="text-xs leading-relaxed text-secondary">Appears to the left of the trigger.</p>
            </x-lazy::popover>

            <x-lazy::popover position="right" arrow title="Right Placement">
                <x-slot:trigger><x-lazy::button variant="secondary" size="sm">Right + Arrow</x-lazy::button></x-slot:trigger>
                <p class="text-xs leading-relaxed text-secondary">Appears to the right of the trigger.</p>
            </x-lazy::popover>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Hover Trigger & Bare Mode"
        description="Hover to open a profile card in bare mode without the default header or footer."
        :code="$hoverBareCode"
    >
        <x-lazy::popover hover position="bottom-start" width="w-72" bare>
            <x-slot:trigger>
                <x-lazy::button variant="ghost" size="sm">@nadia (Hover me)</x-lazy::button>
            </x-slot:trigger>

            <div class="p-4">
                <div class="flex items-center gap-3">
                    <span class="inline-flex size-9 shrink-0 items-center justify-center rounded-full bg-elevated text-xs font-medium text-primary">
                        NP
                    </span>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-medium text-primary">Nadia Putri</p>
                        <p class="truncate text-xs text-muted">Staff Infrastructure Engineer</p>
                    </div>
                </div>
                <p class="mt-3 text-xs leading-relaxed text-secondary">
                    Maintaining edge deployments, queue workers, and runtime observability across 3 regions.
                </p>
            </div>
        </x-lazy::popover>
    </x-docs.preview>
</div>
