@php
$usageCode = <<<'BLADE'
<x-lazy::dropdown>
    <x-slot:trigger>
        <x-lazy::button variant="secondary">
            Actions
            <x-slot:iconTrailing>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="m6 9 6 6 6-6" />
                </svg>
            </x-slot:iconTrailing>
        </x-lazy::button>
    </x-slot:trigger>

    <x-lazy::dropdown.label>Project</x-lazy::dropdown.label>
    <x-lazy::dropdown.item kbd="⌘E">
        <x-slot:icon>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z" />
            </svg>
        </x-slot:icon>
        Edit settings
    </x-lazy::dropdown.item>
    <x-lazy::dropdown.item kbd="⌘D">
        <x-slot:icon>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <rect width="14" height="14" x="8" y="8" rx="2" />
                <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2" />
            </svg>
        </x-slot:icon>
        Duplicate
    </x-lazy::dropdown.item>
    <x-lazy::dropdown.separator />
    <x-lazy::dropdown.item variant="danger" kbd="⌫">
        <x-slot:icon>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
            </svg>
        </x-slot:icon>
        Delete project
    </x-lazy::dropdown.item>
</x-lazy::dropdown>
BLADE;

$placementsCode = <<<'BLADE'
<div class="flex flex-wrap items-center gap-3">
    <x-lazy::dropdown position="bottom-start">
        <x-slot:trigger><x-lazy::button variant="secondary" size="sm">Bottom Start</x-lazy::button></x-slot:trigger>
        <x-lazy::dropdown.item>Overview</x-lazy::dropdown.item>
        <x-lazy::dropdown.item>Deployments</x-lazy::dropdown.item>
    </x-lazy::dropdown>

    <x-lazy::dropdown position="bottom-end">
        <x-slot:trigger><x-lazy::button variant="secondary" size="sm">Bottom End</x-lazy::button></x-slot:trigger>
        <x-lazy::dropdown.item>Overview</x-lazy::dropdown.item>
        <x-lazy::dropdown.item>Deployments</x-lazy::dropdown.item>
    </x-lazy::dropdown>

    <x-lazy::dropdown position="top-start">
        <x-slot:trigger><x-lazy::button variant="secondary" size="sm">Top Start</x-lazy::button></x-slot:trigger>
        <x-lazy::dropdown.item>Overview</x-lazy::dropdown.item>
        <x-lazy::dropdown.item>Deployments</x-lazy::dropdown.item>
    </x-lazy::dropdown>
</div>
BLADE;

$advancedCode = <<<'BLADE'
<x-lazy::dropdown width="w-64">
    <x-slot:trigger>
        <x-lazy::button variant="secondary">Workspace Menu</x-lazy::button>
    </x-slot:trigger>

    <x-lazy::dropdown.label>Display options</x-lazy::dropdown.label>
    <x-lazy::dropdown.item :checked="true" keep-open>Show status bar</x-lazy::dropdown.item>
    <x-lazy::dropdown.item :checked="false" keep-open>Show line numbers</x-lazy::dropdown.item>
    <x-lazy::dropdown.separator />
    <x-lazy::dropdown.item description="Manage API tokens & webhooks">
        Integrations
    </x-lazy::dropdown.item>
    <x-lazy::dropdown.submenu label="Export as">
        <x-lazy::dropdown.item>CSV (.csv)</x-lazy::dropdown.item>
        <x-lazy::dropdown.item>JSON (.json)</x-lazy::dropdown.item>
        <x-lazy::dropdown.item>PDF (.pdf)</x-lazy::dropdown.item>
    </x-lazy::dropdown.submenu>
</x-lazy::dropdown>
BLADE;
@endphp

<div class="mb-10 space-y-8">
    <x-docs.preview
        title="Usage"
        description="Action menu with labels, icons, shortcut keycaps, separators, and a danger variant."
        :code="$usageCode"
    >
        <x-lazy::dropdown>
            <x-slot:trigger>
                <x-lazy::button variant="secondary">
                    Actions
                    <x-slot:iconTrailing>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </x-slot:iconTrailing>
                </x-lazy::button>
            </x-slot:trigger>

            <x-lazy::dropdown.label>Project</x-lazy::dropdown.label>
            <x-lazy::dropdown.item kbd="⌘E">
                <x-slot:icon>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z" />
                    </svg>
                </x-slot:icon>
                Edit settings
            </x-lazy::dropdown.item>
            <x-lazy::dropdown.item kbd="⌘D">
                <x-slot:icon>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <rect width="14" height="14" x="8" y="8" rx="2" />
                        <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2" />
                    </svg>
                </x-slot:icon>
                Duplicate
            </x-lazy::dropdown.item>
            <x-lazy::dropdown.separator />
            <x-lazy::dropdown.item variant="danger" kbd="⌫">
                <x-slot:icon>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                    </svg>
                </x-slot:icon>
                Delete project
            </x-lazy::dropdown.item>
        </x-lazy::dropdown>
    </x-docs.preview>

    <x-docs.preview
        title="Placements"
        description="Position the dropdown relative to its trigger with automatic viewport edge flipping."
        :code="$placementsCode"
    >
        <div class="flex flex-wrap items-center gap-3">
            <x-lazy::dropdown position="bottom-start">
                <x-slot:trigger><x-lazy::button variant="secondary" size="sm">Bottom Start</x-lazy::button></x-slot:trigger>
                <x-lazy::dropdown.item>Overview</x-lazy::dropdown.item>
                <x-lazy::dropdown.item>Deployments</x-lazy::dropdown.item>
                <x-lazy::dropdown.item>Environment</x-lazy::dropdown.item>
            </x-lazy::dropdown>

            <x-lazy::dropdown position="bottom-end">
                <x-slot:trigger><x-lazy::button variant="secondary" size="sm">Bottom End</x-lazy::button></x-slot:trigger>
                <x-lazy::dropdown.item>Overview</x-lazy::dropdown.item>
                <x-lazy::dropdown.item>Deployments</x-lazy::dropdown.item>
                <x-lazy::dropdown.item>Environment</x-lazy::dropdown.item>
            </x-lazy::dropdown>

            <x-lazy::dropdown position="top-start">
                <x-slot:trigger><x-lazy::button variant="secondary" size="sm">Top Start</x-lazy::button></x-slot:trigger>
                <x-lazy::dropdown.item>Overview</x-lazy::dropdown.item>
                <x-lazy::dropdown.item>Deployments</x-lazy::dropdown.item>
                <x-lazy::dropdown.item>Environment</x-lazy::dropdown.item>
            </x-lazy::dropdown>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Descriptions, Checkboxes & Submenu"
        description="Supports items with descriptions, checked indicators + keep-open, and nested submenus."
        :code="$advancedCode"
    >
        <x-lazy::dropdown width="w-64">
            <x-slot:trigger>
                <x-lazy::button variant="secondary">Workspace Menu</x-lazy::button>
            </x-slot:trigger>

            <x-lazy::dropdown.label>Display options</x-lazy::dropdown.label>
            <x-lazy::dropdown.item :checked="true" keep-open>Show status bar</x-lazy::dropdown.item>
            <x-lazy::dropdown.item :checked="false" keep-open>Show line numbers</x-lazy::dropdown.item>
            <x-lazy::dropdown.separator />
            <x-lazy::dropdown.item description="Manage API tokens & webhooks">
                Integrations
            </x-lazy::dropdown.item>
            <x-lazy::dropdown.submenu label="Export as">
                <x-lazy::dropdown.item>CSV (.csv)</x-lazy::dropdown.item>
                <x-lazy::dropdown.item>JSON (.json)</x-lazy::dropdown.item>
                <x-lazy::dropdown.item>PDF (.pdf)</x-lazy::dropdown.item>
            </x-lazy::dropdown.submenu>
        </x-lazy::dropdown>
    </x-docs.preview>

    <x-docs.preview
        title="JSON / Array Items"
        description="Render dropdown items, labels, dividers, and nested submenus declaratively from a PHP array or JSON string via the items prop."
        code='<x-lazy::dropdown
    :items="[
        [&apos;heading&apos; => &apos;Project&apos;],
        [&apos;label&apos; => &apos;Edit&apos;, &apos;kbd&apos; => &apos;⌘E&apos;],
        [&apos;label&apos; => &apos;Export&apos;, &apos;children&apos; => [
            [&apos;label&apos; => &apos;CSV (.csv)&apos;],
            [&apos;label&apos; => &apos;JSON (.json)&apos;],
        ]],
        &apos;---&apos;,
        [&apos;label&apos; => &apos;Delete&apos;, &apos;variant&apos; => &apos;danger&apos;, &apos;kbd&apos; => &apos;⌫&apos;],
    ]"
>
    <x-slot:trigger>
        <x-lazy::button variant="secondary">JSON Menu</x-lazy::button>
    </x-slot:trigger>
</x-lazy::dropdown>'
    >
        <x-lazy::dropdown
            width="w-52"
            :items="[
                ['heading' => 'Project'],
                ['label' => 'Edit', 'kbd' => '⌘E'],
                ['label' => 'Duplicate', 'kbd' => '⌘D'],
                ['label' => 'Export', 'children' => [
                    ['label' => 'CSV (.csv)'],
                    ['label' => 'JSON (.json)'],
                ]],
                '---',
                ['label' => 'Delete', 'variant' => 'danger', 'kbd' => '⌫'],
            ]"
        >
            <x-slot:trigger>
                <x-lazy::button variant="secondary">JSON Menu</x-lazy::button>
            </x-slot:trigger>
        </x-lazy::dropdown>
    </x-docs.preview>
</div>
