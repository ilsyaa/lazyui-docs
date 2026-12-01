@props([
    'href' => null,
    'active' => false,
    'navigate' => false,
])

<li class="group/bc flex min-w-0 items-center gap-1.5">
    <svg
        class="size-3.5 shrink-0 text-muted group-first/bc:hidden"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="1.5"
        stroke-linecap="round"
        stroke-linejoin="round"
        aria-hidden="true"
    >
        <path d="m9 6 6 6-6 6" />
    </svg>

    @if ($href && ! $active)
        <a
            href="{{ $href }}"
            @if ($navigate) wire:navigate @endif
            {{ $attributes->class('truncate text-secondary transition-colors hover:text-primary') }}
        >
            {{ $slot }}
        </a>
    @else
        <span
            @if ($active) aria-current="page" @endif
            {{ $attributes->class([
                'truncate',
                'font-medium text-primary' => $active,
                'text-secondary' => ! $active,
            ]) }}
        >
            {{ $slot }}
        </span>
    @endif
</li>
