@php
$cities = [
    'Jakarta',
    'Bandung',
    'Surabaya',
    'Yogyakarta',
    'Semarang',
    'Denpasar',
    'Medan',
    'Makassar',
    'Balikpapan',
    'Malang',
];

$laravelImg = 'data:image/svg+xml,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2 2 7l10 5 10-5-10-5Z"/><path d="m2 17 10 5 10-5"/><path d="m2 12 10 5 10-5"/></svg>');
$tailwindImg = 'data:image/svg+xml,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#38bdf8" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M17.7 7.7a2.5 2.5 0 1 1 1.8 4.3H2"/><path d="M9.6 4.6A2 2 0 1 1 11 8H2"/><path d="M12.6 19.4A2 2 0 1 0 14 16H2"/></svg>');
$livewireImg = 'data:image/svg+xml,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#ec4899" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>');
$postgresImg = 'data:image/svg+xml,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#60a5fa" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14a9 3 0 0 0 18 0V5"/><path d="M3 12a9 3 0 0 0 18 0"/></svg>');
$redisImg = 'data:image/svg+xml,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#f97316" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="3"/><path d="M7 12h10"/><path d="M12 7v10"/></svg>');

$stackOptions = [
    ['value' => 'laravel', 'label' => 'Laravel', 'description' => 'Full-stack PHP framework', 'image' => $laravelImg],
    ['value' => 'livewire', 'label' => 'Livewire', 'description' => 'Reactive server-driven UI', 'image' => $livewireImg],
    ['value' => 'tailwind', 'label' => 'Tailwind CSS', 'description' => 'Utility-first styling', 'image' => $tailwindImg],
    ['value' => 'postgres', 'label' => 'PostgreSQL', 'description' => 'Relational database', 'image' => $postgresImg],
    ['value' => 'redis', 'label' => 'Redis', 'description' => 'Queue & cache store', 'image' => $redisImg],
];

$largeOptions = [];
for ($i = 1; $i <= 1000; $i++) {
    $largeOptions[] = [
        'value' => "pkg-{$i}",
        'label' => sprintf('lazyui/module-%04d', $i),
        'description' => 'Package registry · v2.' . ($i % 10),
    ];
}

$usageCode = <<<'BLADE'
<div class="grid gap-4 sm:grid-cols-2">
    <x-lazy::autocomplete
        name="city"
        label="City (Free-text)"
        placeholder="Type a city name..."
        :options="['Jakarta', 'Bandung', 'Surabaya', 'Yogyakarta', 'Denpasar']"
        clearable
        hint="Pick a suggestion or type any custom city."
    />

    <x-lazy::autocomplete
        variant="filled"
        label="Quick command"
        kbd="⌘K"
        placeholder="Search actions..."
        :options="['Deploy to production', 'Clear application cache', 'Rotate API keys', 'Invite team member']"
    />
</div>
BLADE;

$multipleCode = <<<'BLADE'
<div class="grid gap-4 sm:grid-cols-2">
    {{-- Multiple tags with comma (,) + custom free-text tags --}}
    <x-lazy::autocomplete
        name="tags"
        label="Tags (Comma separated)"
        multiple
        separator=","
        clearable
        placeholder="Type tag + comma (,) or pick..."
        :options="$stackOptions"
        :value="['laravel', 'livewire']"
        hint="Press comma (,) or Enter to add a new tag; Backspace to remove."
    />

    {{-- Multiple strict: only allow selecting from the suggestion list --}}
    <x-lazy::autocomplete
        name="strict_tags"
        label="Required skills (Strict)"
        multiple
        strict
        clearable
        placeholder="Pick from list only..."
        :options="$stackOptions"
        :value="['tailwind']"
        hint="Strict mode rejects free-text outside the options list."
    />
</div>
BLADE;

$richCode = <<<'BLADE'
<div class="grid gap-4 sm:grid-cols-2">
    <x-lazy::autocomplete
        label="Framework (SVG Image + Highlight)"
        placeholder="Type 'la' or 'ta'..."
        :options="$stackOptions"
        clearable
    />

    <x-lazy::autocomplete
        label="Min 2 characters"
        :min-chars="2"
        :open-on-focus="false"
        placeholder="Type at least 2 chars (e.g. 'ja')..."
        :options="['Jakarta', 'Bandung', 'Surabaya', 'Yogyakarta', 'Denpasar']"
    />
</div>
BLADE;

$largeCode = <<<'BLADE'
<div class="grid gap-4 sm:grid-cols-2">
    <x-lazy::autocomplete
        label="1,000 Packages (Lazy Windowed)"
        :max-render="60"
        :options="$largeOptions"
        placeholder="Search 1,000 packages..."
        clearable
    />

    <x-lazy::autocomplete
        label="Validation error"
        value="unknown-city"
        :options="['Jakarta', 'Bandung', 'Surabaya']"
        error="Please choose a supported delivery city."
    />
</div>
BLADE;
@endphp

<div class="mb-10 space-y-8">
    <x-docs.preview
        title="Usage & Variants"
        description="Live text input with autocomplete suggestions, match highlighting, and outline or filled variants."
        :code="$usageCode"
    >
        <div class="grid w-full gap-4 sm:grid-cols-2">
            <x-lazy::autocomplete
                name="preview_city"
                label="City (Free-text)"
                placeholder="Type a city name..."
                :options="$cities"
                clearable
                hint="Pick a suggestion or type any custom city."
            />

            <x-lazy::autocomplete
                variant="filled"
                label="Quick command"
                kbd="⌘K"
                placeholder="Search actions..."
                :options="['Deploy to production', 'Clear application cache', 'Rotate API keys', 'Invite team member']"
            />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Multiple Tags (Comma Separator & Strict)"
        description="Type and press comma (,) or Enter to create a chip, or paste comma-separated text."
        :code="$multipleCode"
    >
        <div class="grid w-full gap-4 sm:grid-cols-2">
            <x-lazy::autocomplete
                name="preview_tags"
                label="Tags (Comma separated)"
                multiple
                separator=","
                clearable
                placeholder="Type tag + comma (,) or pick..."
                :options="$stackOptions"
                :value="['laravel', 'livewire']"
                hint="Press comma (,) or Enter to add a new tag; Backspace to remove."
            />

            <x-lazy::autocomplete
                name="preview_strict_tags"
                label="Required skills (Strict)"
                multiple
                strict
                clearable
                placeholder="Pick from list only..."
                :options="$stackOptions"
                :value="['tailwind']"
                hint="Strict mode rejects free-text outside the options list."
            />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Rich Suggestions & Min Chars"
        description="Supports images/SVG, descriptions, match highlighting, and a minimum character threshold before showing suggestions."
        :code="$richCode"
    >
        <div class="grid w-full gap-4 sm:grid-cols-2">
            <x-lazy::autocomplete
                label="Framework (SVG Image + Highlight)"
                placeholder="Type 'la' or 'ta'..."
                :options="$stackOptions"
                clearable
            />

            <x-lazy::autocomplete
                label="Min 2 characters"
                :min-chars="2"
                :open-on-focus="false"
                placeholder="Type at least 2 chars (e.g. 'ja')..."
                :options="$cities"
            />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Large Dataset (1,000 Items) & Validation"
        description="Instant filtering across thousands of items with max-render and consistent error state styling."
        :code="$largeCode"
    >
        <div class="grid w-full gap-4 sm:grid-cols-2">
            <x-lazy::autocomplete
                label="1,000 Packages (Lazy Windowed)"
                :max-render="60"
                :options="$largeOptions"
                placeholder="Search 1,000 packages..."
                clearable
            />

            <x-lazy::autocomplete
                label="Validation error"
                value="unknown-city"
                :options="$cities"
                error="Please choose a supported delivery city."
            />
        </div>
    </x-docs.preview>
</div>
