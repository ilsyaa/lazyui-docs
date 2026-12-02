@php
$regionOptions = [
    'sin1' => 'Singapore (sin1)',
    'hnd1' => 'Tokyo (hnd1)',
    'syd1' => 'Sydney (syd1)',
    'fra1' => 'Frankfurt (fra1)',
    'iad1' => 'Washington, D.C. (iad1)',
];

$laravelImg = 'data:image/svg+xml,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2 2 7l10 5 10-5-10-5Z"/><path d="m2 17 10 5 10-5"/><path d="m2 12 10 5 10-5"/></svg>');
$tailwindImg = 'data:image/svg+xml,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#38bdf8" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M17.7 7.7a2.5 2.5 0 1 1 1.8 4.3H2"/><path d="M9.6 4.6A2 2 0 1 1 11 8H2"/><path d="M12.6 19.4A2 2 0 1 0 14 16H2"/></svg>');
$livewireImg = 'data:image/svg+xml,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#ec4899" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>');
$postgresImg = 'data:image/svg+xml,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#60a5fa" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14a9 3 0 0 0 18 0V5"/><path d="M3 12a9 3 0 0 0 18 0"/></svg>');
$redisImg = 'data:image/svg+xml,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#f97316" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="3"/><path d="M7 12h10"/><path d="M12 7v10"/></svg>');

$stackOptions = [
    [
        'value' => 'laravel',
        'label' => 'Laravel 13',
        'description' => 'Full-stack PHP framework & Eloquent ORM',
        'image' => $laravelImg,
    ],
    [
        'value' => 'livewire',
        'label' => 'Livewire 4',
        'description' => 'Reactive server-driven components',
        'image' => $livewireImg,
    ],
    [
        'value' => 'tailwind',
        'label' => 'Tailwind CSS v4',
        'description' => 'Utility-first styling with CSS variables',
        'image' => $tailwindImg,
    ],
    [
        'value' => 'postgres',
        'label' => 'PostgreSQL',
        'description' => 'Primary relational database',
        'image' => $postgresImg,
    ],
    [
        'value' => 'redis',
        'label' => 'Redis',
        'description' => 'Queue worker & cache backend',
        'image' => $redisImg,
    ],
];

$largeOptions = [];
$zones = ['Asia', 'Europe', 'America', 'Pacific'];
for ($i = 1; $i <= 1000; $i++) {
    $zone = $zones[$i % count($zones)];
    $largeOptions[] = [
        'value' => "node-{$i}",
        'label' => sprintf('Edge Node #%04d', $i),
        'description' => "{$zone} cluster · cluster-" . ($i % 12 + 1),
    ];
}

$usageCode = <<<'BLADE'
<div class="grid gap-4 sm:grid-cols-2">
    <x-lazy::select
        name="region"
        label="Deployment region"
        placeholder="Choose a region..."
        :options="[
            'sin1' => 'Singapore (sin1)',
            'hnd1' => 'Tokyo (hnd1)',
            'fra1' => 'Frankfurt (fra1)',
            'iad1' => 'Washington, D.C. (iad1)',
        ]"
        value="sin1"
        clearable
    />

    <x-lazy::select
        variant="filled"
        label="Environment"
        placeholder="Select environment..."
        :options="['production' => 'Production', 'staging' => 'Staging', 'preview' => 'Preview']"
        value="production"
    />
</div>
BLADE;

$richCode = <<<'BLADE'
<div class="grid gap-4 sm:grid-cols-2">
    {{-- Via array :options (image SVG + description) --}}
    <x-lazy::select
        label="Primary framework"
        searchable
        clearable
        :options="$stackOptions"
        value="laravel"
    />

    {{-- Via slot <x-lazy::select.option> (inline SVG icon + description) --}}
    <x-lazy::select label="Member role" placeholder="Select role...">
        <x-lazy::select.option value="admin" label="Admin" description="Full access to billing and settings" selected>
            <x-slot:icon>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10" />
                </svg>
            </x-slot:icon>
        </x-lazy::select.option>
        <x-lazy::select.option value="developer" label="Developer" description="Deploy preview & read runtime logs">
            <x-slot:icon>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <polyline points="16 18 22 12 16 6" />
                    <polyline points="8 6 2 12 8 18" />
                </svg>
            </x-slot:icon>
        </x-lazy::select.option>
        <x-lazy::select.option value="viewer" label="Viewer" description="Read-only access to dashboards">
            <x-slot:icon>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                    <circle cx="12" cy="12" r="3" />
                </svg>
            </x-slot:icon>
        </x-lazy::select.option>
    </x-lazy::select>
</div>
BLADE;

$multiCode = <<<'BLADE'
<div class="grid gap-4 sm:grid-cols-2">
    <x-lazy::select
        name="stack"
        label="Tech stack (SSR pre-selected)"
        searchable
        multiple
        clearable
        :max-tags="3"
        :options="$stackOptions"
        :value="['laravel', 'livewire']"
    />

    <x-lazy::select
        name="edge_node"
        label="1,000 Options (Lazy Windowed)"
        searchable
        clearable
        :max-render="60"
        :options="$largeOptions"
        placeholder="Search 1,000 edge nodes..."
        hint="Only 60 DOM nodes rendered at once; filtering 1,000 items stays instant."
    />
</div>
BLADE;

$nativeSizesCode = <<<'BLADE'
<div class="space-y-4">
    <div class="grid gap-4 sm:grid-cols-2">
        <x-lazy::select
            native
            label="Native select"
            :options="['id' => 'Indonesia', 'sg' => 'Singapore', 'jp' => 'Japan']"
            value="id"
        />

        <x-lazy::select
            label="Validation error"
            :options="['free' => 'Free', 'pro' => 'Pro']"
            error="Please select a billing plan to continue."
        />
    </div>

    <div class="flex items-center gap-2">
        <x-lazy::select size="sm" :options="['all' => 'All status', 'open' => 'Open', 'closed' => 'Closed']" value="all" />
        <x-lazy::button size="sm">Filter</x-lazy::button>
    </div>
</div>
BLADE;
@endphp

<div class="mb-10 space-y-8">
    <x-docs.preview
        title="Usage & Variants"
        description="Basic custom select with outline and filled variants that follow the surface style."
        :code="$usageCode"
    >
        <div class="grid w-full gap-4 sm:grid-cols-2">
            <x-lazy::select
                name="preview_region"
                label="Deployment region"
                placeholder="Choose a region..."
                :options="$regionOptions"
                value="sin1"
                clearable
            />

            <x-lazy::select
                variant="filled"
                label="Environment"
                placeholder="Select environment..."
                :options="['production' => 'Production', 'staging' => 'Staging', 'preview' => 'Preview']"
                value="production"
            />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Rich Options (SVG Icon, Image & Description)"
        description="Supports images/SVGs via the image prop or inline SVGs via the icon slot alongside descriptions."
        :code="$richCode"
    >
        <div class="grid w-full gap-4 sm:grid-cols-2">
            <x-lazy::select
                label="Primary framework"
                searchable
                clearable
                :options="$stackOptions"
                value="laravel"
            />

            <x-lazy::select label="Member role" placeholder="Select role...">
                <x-lazy::select.option value="admin" label="Admin" description="Full access to billing and settings" selected>
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10" />
                        </svg>
                    </x-slot:icon>
                </x-lazy::select.option>
                <x-lazy::select.option value="developer" label="Developer" description="Deploy preview & read runtime logs">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <polyline points="16 18 22 12 16 6" />
                            <polyline points="8 6 2 12 8 18" />
                        </svg>
                    </x-slot:icon>
                </x-lazy::select.option>
                <x-lazy::select.option value="viewer" label="Viewer" description="Read-only access to dashboards">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                    </x-slot:icon>
                </x-lazy::select.option>
            </x-lazy::select>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Multi-Select & Large Dataset (1,000 Options)"
        description="Multi-select with chip tags (SSR existing values) and smooth performance for 1,000+ options."
        :code="$multiCode"
    >
        <div class="grid w-full gap-4 sm:grid-cols-2">
            <x-lazy::select
                name="preview_stack"
                label="Tech stack (SSR pre-selected)"
                searchable
                multiple
                clearable
                :max-tags="3"
                :options="$stackOptions"
                :value="['laravel', 'livewire']"
            />

            <x-lazy::select
                name="preview_edge_node"
                label="1,000 Options (Lazy Windowed)"
                searchable
                clearable
                :max-render="60"
                :options="$largeOptions"
                placeholder="Search 1,000 edge nodes..."
                hint="Only 60 DOM nodes rendered at once; filtering 1,000 items stays instant."
            />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Native Mode, Sizes & Validation"
        description="Supports native mode, height parity with Button, as well as error and disabled states."
        :code="$nativeSizesCode"
    >
        <div class="w-full space-y-4">
            <div class="grid gap-4 sm:grid-cols-2">
                <x-lazy::select
                    native
                    label="Native select"
                    :options="['id' => 'Indonesia', 'sg' => 'Singapore', 'jp' => 'Japan']"
                    value="id"
                />

                <x-lazy::select
                    label="Validation error"
                    :options="['free' => 'Free', 'pro' => 'Pro']"
                    error="Please select a billing plan to continue."
                />
            </div>

            <div class="flex items-center gap-2">
                <x-lazy::select size="sm" :options="['all' => 'All status', 'open' => 'Open', 'closed' => 'Closed']" value="all" />
                <x-lazy::button size="sm">Filter</x-lazy::button>
            </div>
        </div>
    </x-docs.preview>
</div>
