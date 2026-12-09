@props([
    'id' => null,
    'src' => null,
    'serverSide' => false,
    'columns' => [],
    'order' => null,
    'pageLength' => 10,
    'lengthMenu' => [10, 25, 50, 100],
    'searching' => true,
    'ordering' => true,
    'paging' => true,
    'info' => true,
    'stateSave' => false,
    'searchPlaceholder' => 'Search...',
    'density' => 'default',
    'border' => 'horizontal',
    'bordered' => false,
    'striped' => false,
    'hoverable' => true,
    'selectable' => false,
    'rowKey' => 'id',
    'deleteUrl' => null,
    'bulkActions' => [],
    'filterMode' => 'popover',
    'filterTitle' => 'Filters',
    'filterWidth' => 'w-80 max-w-[calc(100vw-2rem)]',
    'columnToggle' => false,
    'columnSearch' => false,
    'columnSearchPosition' => 'top',
    'columnControl' => false,
    'expandable' => false,
    'expandMode' => 'multi',
    'config' => [],
])

@php
    $tableId = $id ?: 'lazy-dt-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(8));
    $resolvedBorder = $bordered ? 'full' : $border;

    $dtConfig = array_filter([
        'ajax' => $src,
        'serverSide' => $src ? (bool) $serverSide : null,
        'columns' => $columns !== [] ? array_values($columns) : null,
        'order' => $order,
        'pageLength' => (int) $pageLength,
        'lengthMenu' => array_values($lengthMenu),
        'searching' => (bool) $searching,
        'ordering' => (bool) $ordering,
        'paging' => (bool) $paging,
        'info' => (bool) $info,
        'stateSave' => (bool) $stateSave,
        'searchPlaceholder' => $searchPlaceholder,
        'selectable' => (bool) $selectable,
        'columnSearch' => (bool) ($columnSearch || $columnControl),
        'columnSearchPosition' => $columnSearchPosition,
        'expandable' => (bool) $expandable,
        'expandMode' => $expandMode,
        'rowKey' => $rowKey,
        'deleteUrl' => $deleteUrl,
        'bulkActions' => $bulkActions !== [] ? array_values($bulkActions) : null,
    ], static fn (mixed $v): bool => $v !== null);

    $dtConfig = array_merge($dtConfig, $config);
@endphp

<div
    data-density="{{ $density }}"
    data-border="{{ $resolvedBorder }}"
    @if ($striped) data-striped @endif
    @if ($hoverable) data-hoverable @endif
    {{ $attributes->class(['lazy-datatable lazy-surface relative w-full rounded-2xl bg-card']) }}
>
    @if ($filterMode === 'collapse' && isset($filters))
        <div data-dt-toolbar class="flex flex-wrap items-center gap-2">
            <x-lazy::button size="sm" variant="secondary" data-dt-filter-toggle aria-expanded="false">
                <x-slot:icon>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 6h18M7 12h10M10 18h4" />
                    </svg>
                </x-slot:icon>
                Filter
                <span data-dt-filter-count hidden class="rounded-full bg-accent px-1.5 py-0.5 text-[10px] leading-none font-semibold text-accent-foreground">0</span>
            </x-lazy::button>
            @if ($columnToggle)
                <x-lazy::popover position="bottom-end" width="w-52" title="Columns" :close-button="true">
                    <x-slot:trigger>
                        <x-lazy::button size="sm" variant="secondary">
                            <x-slot:icon>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="4" width="18" height="16" rx="2" />
                                    <path d="M9 4v16M15 4v16" />
                                </svg>
                            </x-slot:icon>
                            Columns
                        </x-lazy::button>
                    </x-slot:trigger>

                    <div data-dt-columns-list class="space-y-1 pb-2"></div>
                </x-lazy::popover>
            @endif
            @isset($toolbar)
                {{ $toolbar }}
            @endisset
        </div>

        <div data-dt-filter-collapse hidden class="overflow-hidden border-t border-subtle/50 bg-elevated/25">
            <form data-dt-filters class="px-5 py-4" onsubmit="return false">
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    {{ $filters }}
                </div>
                <div class="mt-3 flex items-center justify-end gap-2">
                    <x-lazy::button size="xs" variant="ghost" data-dt-filter-reset>
                        Reset
                    </x-lazy::button>
                </div>
            </form>
        </div>
    @elseif (isset($filters) || isset($toolbar) || $columnToggle)
        <div data-dt-toolbar class="flex flex-wrap items-center gap-2">
            @isset($filters)
                <x-lazy::popover position="bottom-end" :width="$filterWidth" :title="$filterTitle" :close-button="true">
                    <x-slot:trigger>
                        <x-lazy::button size="sm" variant="secondary">
                            <x-slot:icon>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3 6h18M7 12h10M10 18h4" />
                                </svg>
                            </x-slot:icon>
                            Filter
                            <span data-dt-filter-count hidden class="rounded-full bg-accent px-1.5 py-0.5 text-[10px] leading-none font-semibold text-accent-foreground">0</span>
                        </x-lazy::button>
                    </x-slot:trigger>

                    <form data-dt-filters onsubmit="return false">
                        <div class="space-y-3 pt-1 pb-3">
                            {{ $filters }}
                        </div>

                        <div class="flex items-center justify-between border-t border-subtle/50 pt-2.5">
                            <x-lazy::button size="xs" variant="ghost" class="-ml-2.5" data-dt-filter-reset>
                                Reset
                            </x-lazy::button>
                            <x-lazy::button size="xs" variant="secondary" data-lazy-popover-close>
                                Done
                            </x-lazy::button>
                        </div>
                    </form>
                </x-lazy::popover>
            @endisset
            @if ($columnToggle)
                <x-lazy::popover position="bottom-end" width="w-52" title="Columns" :close-button="true">
                    <x-slot:trigger>
                        <x-lazy::button size="sm" variant="secondary">
                            <x-slot:icon>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="4" width="18" height="16" rx="2" />
                                    <path d="M9 4v16M15 4v16" />
                                </svg>
                            </x-slot:icon>
                            Columns
                        </x-lazy::button>
                    </x-slot:trigger>

                    <div data-dt-columns-list class="space-y-1 pb-2"></div>
                </x-lazy::popover>
            @endif
            @isset($toolbar)
                {{ $toolbar }}
            @endisset
        </div>
    @endif

    @if ($selectable || $bulkActions !== [] || isset($bulk))
        <div
            data-dt-bulk-bar
            hidden
            class="overflow-hidden bg-elevated/45"
        >
            <div class="flex flex-wrap items-center justify-between gap-2 px-5 py-2.5 text-xs">
                <div class="flex items-center gap-2">
                    <span data-dt-selected-count class="font-medium text-primary">0 selected</span>
                    <x-lazy::button size="xs" variant="ghost" data-dt-clear-selection>
                        Clear
                    </x-lazy::button>
                </div>
                <div data-dt-bulk-actions class="flex flex-wrap items-center gap-2">
                    @foreach ($bulkActions as $act)
                        <x-lazy::button
                            size="sm"
                            :variant="$act['variant'] ?? 'secondary'"
                            data-dt-bulk-action="{{ $act['action'] ?? '' }}"
                        >
                            {{ $act['label'] ?? '' }}
                        </x-lazy::button>
                    @endforeach
                    @isset($bulk)
                        {{ $bulk }}
                    @endisset
                </div>
            </div>
        </div>
    @endif

    @php
        $slotHtml = $slot->toHtml();
        $hasThead = str_contains($slotHtml, '<thead');
    @endphp

    <table
        id="{{ $tableId }}"
        data-lazy-datatable
        data-dt-config='@json($dtConfig)'
        class="display w-full"
    >
        @if (! $hasThead && $columns !== [])
            <thead>
                <tr>
                    @foreach ($columns as $col)
                        @php
                            $colLabel = $col['label'] ?? $col['title'] ?? \Illuminate\Support\Str::headline($col['name'] ?? $col['data'] ?? '');
                        @endphp
                        <th
                            @isset($col['align']) data-align="{{ $col['align'] }}" @endisset
                            @if (($col['searchable'] ?? true) === false) data-searchable="false" @endif
                            @if (($col['orderable'] ?? true) === false) data-orderable="false" @endif
                            @if (($col['hideable'] ?? true) === false) data-hideable="false" @endif
                            @isset($col['width']) data-width="{{ $col['width'] }}" @endisset
                        >{{ $colLabel }}</th>
                    @endforeach
                </tr>
            </thead>
        @endif
        {{ $slot }}
    </table>

    @isset($expand)
        <template data-dt-expand-template>{{ $expand }}</template>
    @endisset
</div>
