<?php

use Illuminate\Support\Facades\Blade;

it('renders stat card with auto-detected trend delta and stat group grid', function () {
    $html = Blade::render(<<<'BLADE'
        <x-lazy::stat.group cols="3">
            <x-lazy::stat label="Total Revenue" value="$48,290" delta="+12.4%" description="vs last month" variant="success" />
            <x-lazy::stat label="Churn Rate" value="2.1%" delta="-0.6%" variant="danger" />
            <x-lazy::stat href="/reports" navigate label="Reports" value="18" delta="0%" trend="neutral" />
        </x-lazy::stat.group>
    BLADE);

    expect($html)
        ->toContain('lg:grid-cols-3')
        ->toContain('data-lazy-stat')
        ->toContain('Total Revenue')
        ->toContain('$48,290')
        ->toContain('+12.4%')
        ->toContain('text-success')
        ->toContain('-0.6%')
        ->toContain('text-danger')
        ->toContain('href="/reports"')
        ->toContain('wire:navigate');
});

it('serves the stat documentation page successfully', function () {
    $this->get('/docs/display/stat')
        ->assertOk()
        ->assertSee('Stat')
        ->assertSee('Total Revenue')
        ->assertSee('Realtime Updates &amp; Count-Up Animation', false)
        ->assertSee('LazyStat');
});
