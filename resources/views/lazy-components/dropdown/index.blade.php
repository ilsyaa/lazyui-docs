@props([
    'id' => null,
    'position' => 'bottom-start',
    'width' => 'w-48',
    'maxHeight' => 'max-h-[calc(100vh-2rem)]',
    'offset' => 6,
    'items' => [],
])

@php
    $dropdownId = $id ?? $attributes->get('id') ?? uniqid('lazy-dropdown-');
    $matchTrigger = $width === 'trigger';
    $resolvedItems = is_string($items) ? json_decode($items, true) : $items;
    $resolvedItems = is_array($resolvedItems) ? $resolvedItems : [];
@endphp

<div
    id="{{ $dropdownId }}"
    data-lazy-dropdown
    data-position="{{ $position }}"
    data-offset="{{ $offset }}"
    @if ($matchTrigger) data-match-trigger @endif
    {{ $attributes->only('class')->class(['relative inline-block']) }}
>
    @isset($trigger)
        <div
            data-lazy-dropdown-trigger
            aria-haspopup="menu"
            aria-expanded="false"
            aria-controls="{{ $dropdownId }}-menu"
            class="inline-flex"
        >
            {{ $trigger }}
        </div>
    @endisset

    <div
        id="{{ $dropdownId }}-menu"
        role="menu"
        data-lazy-dropdown-panel
        @class([
            'lazy-dropdown-panel lazy-surface fixed z-60 hidden overflow-hidden rounded-xl bg-card p-1 text-primary',
            $width => ! $matchTrigger,
        ])
    >
        <div data-lazy-scroll class="{{ $maxHeight !== 'none' ? $maxHeight . ' overflow-y-auto' : '' }}">
            @if ($resolvedItems !== [])
                <x-lazy::dropdown.items :items="$resolvedItems" />
            @endif
            {{ $slot }}
        </div>
    </div>
</div>
