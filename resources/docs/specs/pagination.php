<?php

return [
    'file_notes' => [
        'resources/views/lazy-components/pagination/index.blade.php' => 'Zero-JS <x-lazy::pagination> Blade template supporting Laravel Paginator, manual counts, wire:navigate, and Livewire WithPagination.',
    ],
    'props' => [
        '<x-lazy::pagination>' => [
            ['name' => 'paginator', 'type' => '?Paginator', 'default' => 'null', 'description' => 'Laravel Paginator or LengthAwarePaginator instance (e.g. $users = User::paginate(15)).'],
            ['name' => 'total', 'type' => '?int', 'default' => 'null', 'description' => 'Total item count when rendering manual/stateless pagination without $paginator.'],
            ['name' => 'perPage', 'type' => 'int', 'default' => '15', 'description' => 'Items per page when using manual pagination.'],
            ['name' => 'currentPage', 'type' => 'int', 'default' => '1', 'description' => 'Active page number when using manual pagination.'],
            ['name' => 'pageName', 'type' => 'string', 'default' => "'page'", 'description' => 'Query parameter / Livewire pageName used for URLs and gotoPage().'],
            ['name' => 'onEachSide', 'type' => 'int', 'default' => '1', 'description' => 'Number of page links rendered on each side of the current page.'],
            ['name' => 'size', 'type' => 'string', 'default' => "'sm'", 'description' => "Control size: 'xs' (h-7), 'sm' (h-8), 'md' (h-9), or 'lg' (h-10)."],
            ['name' => 'variant', 'type' => 'string', 'default' => "'outline'", 'description' => "Button surface style matching <x-lazy::input>: 'outline' (ideal on canvas) or 'filled' (ideal inside cards/table footers)."],
            ['name' => 'shape', 'type' => 'string', 'default' => "'default'", 'description' => "Corner style: 'default' or 'pill' (rounded-full)."],
            ['name' => 'showSummary', 'type' => 'bool', 'default' => 'true', 'description' => 'Displays "Showing X–Y of Z results" alongside the page controls.'],
            ['name' => 'simple', 'type' => 'bool', 'default' => 'false', 'description' => 'Renders compact Previous / Page X of Y / Next controls instead of numbered pages.'],
            ['name' => 'navigate', 'type' => 'bool', 'default' => 'false', 'description' => 'Adds wire:navigate to page links for SPA-like transitions.'],
            ['name' => 'livewire', 'type' => 'bool', 'default' => 'false', 'description' => 'Renders buttons with wire:click="gotoPage / previousPage / nextPage" for Livewire WithPagination.'],
            ['name' => 'prevLabel', 'type' => 'string', 'default' => "'Previous'", 'description' => 'Label and aria-label for the Previous button.'],
            ['name' => 'nextLabel', 'type' => 'string', 'default' => "'Next'", 'description' => 'Label and aria-label for the Next button.'],
        ],
    ],
    'slots' => [],
    'events' => [],
    'js_api' => [],
    'notes' => [
        ['title' => 'Auto-Hides When Only 1 Page', 'body' => 'When total items fit within a single page (hasPages() === false), <x-lazy::pagination> renders nothing so your layout stays clean automatically.'],
        ['title' => 'Livewire WithPagination Ready', 'body' => 'Set the livewire prop (<x-lazy::pagination :paginator="$this->users" livewire />) to emit wire:click="gotoPage(...)", previousPage(), and nextPage() with automatic wire:loading.attr="disabled".'],
    ],
];
