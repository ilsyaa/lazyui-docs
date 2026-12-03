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
    'searchPlaceholder' => 'Search...',
    'density' => 'default',
    'border' => 'horizontal',
    'bordered' => false,
    'striped' => false,
    'hoverable' => true,
    'selectable' => false,
    'rowKey' => 'id',
    'bulkActions' => [],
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
        'searchPlaceholder' => $searchPlaceholder,
        'selectable' => (bool) $selectable,
        'rowKey' => $rowKey,
        'bulkActions' => $bulkActions !== [] ? array_values($bulkActions) : null,
    ], static fn (mixed $v): bool => $v !== null);

    $dtConfig = array_merge($dtConfig, $config);
@endphp

<div
    data-density="{{ $density }}"
    data-border="{{ $resolvedBorder }}"
    @if ($striped) data-striped @endif
    @if ($hoverable) data-hoverable @endif
    {{ $attributes->class(['lazy-datatable lazy-surface relative rounded-2xl bg-card']) }}
>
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

    <table
        id="{{ $tableId }}"
        data-lazy-datatable
        data-dt-config='@json($dtConfig)'
        class="display w-full"
    >
        {{ $slot }}
    </table>
</div>
