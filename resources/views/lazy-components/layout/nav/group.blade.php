@props([
    'label' => null,
    'collapsible' => false,
    'open' => false,
    'name' => null,
])

@if ($collapsible)
    <details
        @if ($open) open @endif
        @if ($name) name="{{ $name }}" @endif
        {{ $attributes->merge(['class' => 'lazy-nav-collapse group/nav-group']) }}
    >
        <summary class="flex cursor-pointer list-none items-center justify-between gap-2 rounded-lg px-2.5 py-1.5 text-[13px] text-secondary transition-colors select-none hover:bg-elevated/60 hover:text-primary">
            <span class="flex min-w-0 items-center gap-2">
                @isset($icon)
                    <span class="inline-flex size-4 shrink-0 items-center justify-center text-secondary group-hover/nav-group:text-primary [&>svg]:size-full">{{ $icon }}</span>
                @endisset

                <span class="truncate font-medium">{{ $label }}</span>
            </span>

            <svg
                class="size-3.5 shrink-0 text-muted transition-transform duration-200 -rotate-90 group-open/nav-group:rotate-0 motion-reduce:transition-none"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.5"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >
                <path d="M19 9L12 15L5 9" />
            </svg>
        </summary>

        <div class="mt-0.5 ml-3.5 space-y-0.5 border-l border-subtle pl-2.5">
            {{ $slot }}
        </div>
    </details>
@else
    <div {{ $attributes->merge(['class' => 'space-y-1']) }}>
        @if ($label)
            <p class="px-2.5 text-[11px] font-medium text-muted">{{ $label }}</p>
        @endif

        <div class="space-y-0.5">
            {{ $slot }}
        </div>
    </div>
@endif
