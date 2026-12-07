<?php

use Illuminate\Support\Facades\Blade;

it('renders lightweight table with composable sub-components and density flags', function () {
    $html = Blade::render(<<<'BLADE'
        <x-lazy::table striped bordered compact sticky-header max-height="300px" loading>
            <x-slot:header>Users</x-slot:header>
            <x-lazy::table.head>
                <x-lazy::table.row>
                    <x-lazy::table.heading sortable sorted="asc">Name</x-lazy::table.heading>
                    <x-lazy::table.heading align="end">Role</x-lazy::table.heading>
                </x-lazy::table.row>
            </x-lazy::table.head>
            <x-lazy::table.body>
                <x-lazy::table.row selected clickable>
                    <x-lazy::table.cell>Alya</x-lazy::table.cell>
                    <x-lazy::table.cell align="end" muted>Admin</x-lazy::table.cell>
                </x-lazy::table.row>
            </x-lazy::table.body>
            <x-slot:footer>Page 1</x-slot:footer>
        </x-lazy::table>
    BLADE);

    expect($html)
        ->toContain('data-lazy-table')
        ->toContain('data-striped="true"')
        ->toContain('data-bordered="true"')
        ->toContain('data-compact="true"')
        ->toContain('data-sticky-header="true"')
        ->toContain('data-loading="true"')
        ->toContain('max-height: 300px')
        ->toContain('aria-sort="ascending"')
        ->toContain('data-selected="true"')
        ->toContain('cursor-pointer')
        ->toContain('Users')
        ->toContain('Page 1');
});

it('renders table empty state cleanly', function () {
    $html = Blade::render(<<<'BLADE'
        <x-lazy::table>
            <x-lazy::table.body>
                <x-lazy::table.empty colspan="3" title="Nothing here" description="Add a record." />
            </x-lazy::table.body>
        </x-lazy::table>
    BLADE);

    expect($html)
        ->toContain('lazy-table-empty')
        ->toContain('colspan="3"')
        ->toContain('Nothing here')
        ->toContain('Add a record.');
});

it('serves the table documentation page successfully', function () {
    $this->get('/docs/display/table')
        ->assertOk()
        ->assertSee('Table')
        ->assertSee('Sticky Header')
        ->assertSee('Empty State');
});
