<?php

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Blade;

it('renders pagination from a Laravel LengthAwarePaginator', function () {
    $paginator = new LengthAwarePaginator(
        items: range(1, 10),
        total: 95,
        perPage: 10,
        currentPage: 5,
        options: ['path' => '/users'],
    );

    $html = Blade::render('<x-lazy::pagination :paginator="$paginator" navigate />', ['paginator' => $paginator]);

    expect($html)
        ->toContain('data-lazy-pagination')
        ->toContain('Showing')
        ->toContain('41')
        ->toContain('50')
        ->toContain('95')
        ->toContain('aria-current="page"')
        ->toContain('wire:navigate')
        ->toContain('/users?page=4')
        ->toContain('/users?page=6');
});

it('renders livewire wire:click buttons, simple mode, and hides when only 1 page', function () {
    $single = new LengthAwarePaginator(range(1, 5), total: 5, perPage: 10, currentPage: 1);
    expect(trim(Blade::render('<x-lazy::pagination :paginator="$paginator" />', ['paginator' => $single])))->toBe('');

    $livewireHtml = Blade::render('<x-lazy::pagination :total="50" :per-page="10" :current-page="2" livewire />');
    expect($livewireHtml)
        ->toContain('wire:click="previousPage(\'page\')"')
        ->toContain('wire:click="gotoPage(3, \'page\')"')
        ->toContain('wire:click="nextPage(\'page\')"');

    $simpleHtml = Blade::render('<x-lazy::pagination :total="50" :per-page="10" :current-page="2" simple variant="filled" size="lg" />');
    expect($simpleHtml)
        ->toContain('Page')
        ->toContain('2')
        ->toContain('5')
        ->toContain('bg-elevated/75')
        ->toContain('h-10');
});

it('serves the pagination documentation page successfully', function () {
    $this->get('/docs/display/pagination')
        ->assertOk()
        ->assertSee('Pagination')
        ->assertSee('Inside Table Footer');
});
