@props([
    'id' => null,
    'title',
    'description' => null,
    'level' => 2,
])

@php
    $anchor = $id ?: \Illuminate\Support\Str::slug($title);
@endphp

<section id="{{ $anchor }}" {{ $attributes->class(['scroll-mt-20 space-y-4']) }}>
    <div class="space-y-1">
        <h2
            data-docs-toc-heading
            data-toc-id="{{ $anchor }}"
            data-toc-label="{{ $title }}"
            data-toc-level="{{ $level }}"
            class="text-lg font-medium tracking-tight text-primary"
        >
            {{ $title }}
        </h2>
        @if ($description)
            <p class="text-sm text-secondary">{{ $description }}</p>
        @endif
    </div>

    {{ $slot }}
</section>
