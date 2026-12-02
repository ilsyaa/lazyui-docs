@php
$variantsCode = <<<'BLADE'
<x-lazy::button variant="secondary" onclick="LazyToast.show({ title: 'Event created', description: 'Monday, Dec 2 at 9:00 AM' })">
    Default
</x-lazy::button>
<x-lazy::button variant="secondary" onclick="LazyToast.success('Saved changes', { description: 'Your workspace settings are updated.' })">
    Success
</x-lazy::button>
<x-lazy::button variant="secondary" onclick="LazyToast.warning('Approaching quota', { description: '85% of monthly bandwidth used.' })">
    Warning
</x-lazy::button>
<x-lazy::button variant="secondary" onclick="LazyToast.error('Deployment failed', { description: 'Exit code 1 during asset build.' })">
    Error
</x-lazy::button>
<x-lazy::button variant="secondary" onclick="LazyToast.info('New update ready', { description: 'Refresh the page to apply v2.5.' })">
    Info
</x-lazy::button>
BLADE;

$handleCode = <<<'BLADE'
<x-lazy::button onclick="demoLoadingSuccess()">
    Loading → Success
</x-lazy::button>

<x-lazy::button variant="secondary" onclick="demoLoadingError()">
    Loading → Error
</x-lazy::button>

<script>
async function demoLoadingSuccess() {
    const toast = LazyToast.loading('Deploying build...', { description: 'Uploading assets to edge.' });
    await new Promise((r) => setTimeout(r, 1400));
    toast.success('Deployed!', { description: 'Release v2.4.1 is live.' });
}

async function demoLoadingError() {
    const toast = LazyToast.loading('Connecting to database...');
    await new Promise((r) => setTimeout(r, 1400));
    toast.error('Connection failed', { description: 'Timed out after 1,400ms.' });
}
</script>
BLADE;

$actionPositionCode = <<<'BLADE'
<x-lazy::button variant="secondary" onclick="LazyToast.show({
    title: 'Project archived',
    description: 'acme-api moved to archive.',
    action: { label: 'Undo', onClick: () => LazyToast.info('Archive undone') }
})">
    With Action (Undo)
</x-lazy::button>

<x-lazy::button variant="secondary" onclick="LazyToast.setPosition('top-center'); LazyToast.info('Moved to top-center')">
    Top Center
</x-lazy::button>

<x-lazy::button variant="secondary" onclick="LazyToast.setPosition('bottom-right'); LazyToast.info('Moved to bottom-right')">
    Bottom Right
</x-lazy::button>

<x-lazy::button variant="secondary" onclick="LazyToast.info('Quick toast (1.5s)', 1500)">
    Short (1.5s)
</x-lazy::button>

<x-lazy::button variant="secondary" onclick="LazyToast.warning('Persistent toast', { description: 'Stays open until dismissed.', duration: 0 })">
    Persistent (0ms)
</x-lazy::button>

<x-lazy::button variant="ghost" onclick="LazyToast.clear()">
    Clear All
</x-lazy::button>
BLADE;
@endphp

<div class="mb-10 space-y-8">
    <x-lazy::toast />

    <x-docs.preview
        title="Variants"
        description="Click a button below to trigger the default, success, warning, error, and info variants."
        :code="$variantsCode"
    >
        <x-lazy::button variant="secondary" onclick="window.LazyToast?.show({ title: 'Event created', description: 'Monday, Dec 2 at 9:00 AM' })">
            Default
        </x-lazy::button>
        <x-lazy::button variant="secondary" onclick="window.LazyToast?.success('Saved changes', { description: 'Your workspace settings are updated.' })">
            Success
        </x-lazy::button>
        <x-lazy::button variant="secondary" onclick="window.LazyToast?.warning('Approaching quota', { description: '85% of monthly bandwidth used.' })">
            Warning
        </x-lazy::button>
        <x-lazy::button variant="secondary" onclick="window.LazyToast?.error('Deployment failed', { description: 'Exit code 1 during asset build.' })">
            Error
        </x-lazy::button>
        <x-lazy::button variant="secondary" onclick="window.LazyToast?.info('New update ready', { description: 'Refresh the page to apply v2.5.' })">
            Info
        </x-lazy::button>
    </x-docs.preview>

    <x-docs.preview
        title="Loading Handle (toast.success / toast.error)"
        description="Store LazyToast.loading(...) in a variable and update its status once the async task completes."
        :code="$handleCode"
    >
        <x-lazy::button onclick="(async () => { const t = window.LazyToast?.loading('Deploying build...', { description: 'Uploading assets to edge.' }); await new Promise((r) => setTimeout(r, 1400)); t?.success('Deployed!', { description: 'Release v2.4.1 is live.' }); })()">
            Loading → Success
        </x-lazy::button>
        <x-lazy::button variant="secondary" onclick="(async () => { const t = window.LazyToast?.loading('Connecting to database...'); await new Promise((r) => setTimeout(r, 1400)); t?.error('Connection failed', { description: 'Timed out after 1,400ms.' }); })()">
            Loading → Error
        </x-lazy::button>
    </x-docs.preview>

    <x-docs.preview
        title="Action Button & Positions"
        description="Add an inline action button (Undo) or dynamically change the container position."
        :code="$actionPositionCode"
    >
        <x-lazy::button variant="secondary" onclick="window.LazyToast?.show({ title: 'Project archived', description: 'acme-api moved to archive.', action: { label: 'Undo', onClick: () => window.LazyToast?.info('Archive undone') } })">
            With Action (Undo)
        </x-lazy::button>
        <x-lazy::button variant="secondary" onclick="window.LazyToast?.setPosition('top-center'); window.LazyToast?.info('Position: top-center')">
            Top Center
        </x-lazy::button>
        <x-lazy::button variant="secondary" onclick="window.LazyToast?.setPosition('bottom-right'); window.LazyToast?.info('Position: bottom-right')">
            Bottom Right
        </x-lazy::button>
        <x-lazy::button variant="secondary" onclick="window.LazyToast?.info('Quick toast (1.5s)', 1500)">
            Short (1.5s)
        </x-lazy::button>
        <x-lazy::button variant="secondary" onclick="window.LazyToast?.warning('Persistent toast', { description: 'Stays open until dismissed.', duration: 0 })">
            Persistent (0ms)
        </x-lazy::button>
        <x-lazy::button variant="ghost" onclick="window.LazyToast?.clear()">
            Clear All
        </x-lazy::button>
    </x-docs.preview>
</div>
