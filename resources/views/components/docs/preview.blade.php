@props([
    'id' => null,
    'title' => null,
    'description' => null,
    'code' => '',
    'lang' => 'blade',
    'bare' => false,
])

@php
    $anchor = $id ?: ($title ? 'example-' . \Illuminate\Support\Str::slug($title) : null);
@endphp

<section @if ($anchor) id="{{ $anchor }}" @endif class="scroll-mt-20 space-y-3">
    @if ($title || $description)
        <div>
            @if ($title)
                <h3
                    @if ($anchor)
                        data-docs-toc-heading
                        data-toc-id="{{ $anchor }}"
                        data-toc-label="{{ $title }}"
                        data-toc-level="3"
                    @endif
                    class="text-base font-medium text-primary"
                >{{ $title }}</h3>
            @endif
            @if ($description)
                <p class="mt-0.5 text-sm text-secondary">{{ $description }}</p>
            @endif
        </div>
    @endif

    {{-- Preview Box --}}
    @if ($bare)
        <div class="flex min-h-36 flex-wrap items-center justify-center gap-3 rounded-xl border border-subtle bg-canvas p-6 sm:p-8">
            {{ $slot }}
        </div>
    @else
        <div class="lazy-surface flex min-h-36 flex-wrap items-center justify-center gap-3 rounded-xl bg-card p-6 sm:p-8">
            {{ $slot }}
        </div>
    @endif

    {{-- Code Block Below --}}
    @if (trim($code) !== '')
        <x-docs.code :code="$code" :lang="$lang" />
    @endif
</section>
