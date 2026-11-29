@props([
    'title' => null,
    'description' => null,
    'code' => '',
    'lang' => 'blade',
])

<section class="space-y-3">
    @if ($title || $description)
        <div>
            @if ($title)
                <h2 class="text-base font-semibold tracking-tight text-primary">{{ $title }}</h2>
            @endif
            @if ($description)
                <p class="mt-0.5 text-sm text-secondary">{{ $description }}</p>
            @endif
        </div>
    @endif

    {{-- Preview Box --}}
    <div class="flex min-h-36 flex-wrap items-center justify-center gap-3 rounded-xl border border-dashed border-strong/70 bg-canvas/50 p-6 sm:p-8">
        {{ $slot }}
    </div>

    {{-- Code Block Below --}}
    @if (trim($code) !== '')
        <x-docs.code :code="$code" :lang="$lang" />
    @endif
</section>
