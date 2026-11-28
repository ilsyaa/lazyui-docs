@props([
    'href' => '#',
    'active' => false,
    'badge' => null,
])

<a
    href="{{ $href }}"
    @if ($active) aria-current="page" @endif
    {{ $attributes->class([
        'flex items-center justify-between gap-2 rounded-lg px-2.5 py-1.5 text-[13px] transition-colors',
        'bg-elevated font-medium text-primary' => $active,
        'text-secondary hover:bg-elevated/60 hover:text-primary' => ! $active,
    ]) }}
>
    <span class="flex min-w-0 items-center gap-2">
        @isset($icon)
            <span @class(['inline-flex size-4 shrink-0 items-center justify-center [&>svg]:size-full', 'text-primary' => $active, 'text-secondary' => ! $active])>
                {{ $icon }}
            </span>
        @endisset

        <span class="truncate">{{ $slot }}</span>
    </span>

    @if ($badge !== null)
        <span class="shrink-0 rounded-md bg-elevated px-1.5 py-0.5 text-xs font-medium text-secondary">
            {{ $badge }}
        </span>
    @endif
</a>
