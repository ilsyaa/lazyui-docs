@php
$usageCode = <<<'BLADE'
<x-lazy::card class="w-full max-w-md" title="Lorem ipsum dolor sit" description="Displays a clean surface card.">
    <p class="text-sm leading-relaxed text-secondary">
        Lorem ipsum dolor sit amet consectetur adipisicing elit. Illo facilis, quod dolorum quo,
        repellat dolores saepe eius aut ipsam quaerat natus cupiditate.
    </p>
</x-lazy::card>
BLADE;

$footerCode = <<<'BLADE'
<x-lazy::card class="w-full max-w-md" title="Workspace Settings" description="Manage your team preferences and billing.">
    <p class="text-sm text-secondary">
        All changes are synced across your active sessions automatically.
    </p>

    <x-slot:footer>
        <div class="flex items-center justify-end gap-2">
            <x-lazy::button variant="secondary" size="sm">Cancel</x-lazy::button>
            <x-lazy::button size="sm">Save Changes</x-lazy::button>
        </div>
    </x-slot:footer>
</x-lazy::card>
BLADE;

$composableCode = <<<'BLADE'
<x-lazy::card padding="none" class="w-full max-w-md">
    <x-lazy::card.header>
        <x-lazy::card.title>Create Project</x-lazy::card.title>
        <x-lazy::card.description>Deploy your new Laravel application in seconds.</x-lazy::card.description>
    </x-lazy::card.header>

    <x-lazy::card.content>
        <p class="text-sm text-secondary">
            Choose a preset layout and publish only the components you need.
        </p>
    </x-lazy::card.content>

    <x-lazy::card.footer>
        <span class="text-xs text-muted">Ready to deploy</span>
        <x-lazy::button size="sm">Deploy</x-lazy::button>
    </x-lazy::card.footer>
</x-lazy::card>
BLADE;
@endphp

<div class="mb-10 space-y-8">
    <x-docs.preview title="Usage" :code="$usageCode">
        <x-lazy::card class="w-full max-w-md" title="Lorem ipsum dolor sit" description="Displays a clean surface card.">
            <p class="text-sm leading-relaxed text-secondary">
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Illo facilis, quod dolorum quo,
                repellat dolores saepe eius aut ipsam quaerat natus cupiditate.
            </p>
        </x-lazy::card>
    </x-docs.preview>

    <x-docs.preview title="With Footer" :code="$footerCode">
        <x-lazy::card class="w-full max-w-md" title="Workspace Settings" description="Manage your team preferences and billing.">
            <p class="text-sm text-secondary">
                All changes are synced across your active sessions automatically.
            </p>

            <x-slot:footer>
                <div class="flex items-center justify-end gap-2">
                    <x-lazy::button variant="secondary" size="sm">Cancel</x-lazy::button>
                    <x-lazy::button size="sm">Save Changes</x-lazy::button>
                </div>
            </x-slot:footer>
        </x-lazy::card>
    </x-docs.preview>

    <x-docs.preview title="Composable Sub-components" :code="$composableCode">
        <x-lazy::card padding="none" class="w-full max-w-md">
            <x-lazy::card.header>
                <x-lazy::card.title>Create Project</x-lazy::card.title>
                <x-lazy::card.description>Deploy your new Laravel application in seconds.</x-lazy::card.description>
            </x-lazy::card.header>

            <x-lazy::card.content>
                <p class="text-sm text-secondary">
                    Choose a preset layout and publish only the components you need.
                </p>
            </x-lazy::card.content>

            <x-lazy::card.footer>
                <span class="text-xs text-muted">Ready to deploy</span>
                <x-lazy::button size="sm">Deploy</x-lazy::button>
            </x-lazy::card.footer>
        </x-lazy::card>
    </x-docs.preview>
</div>
