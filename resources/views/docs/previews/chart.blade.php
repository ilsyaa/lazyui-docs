@php
$areaCode = <<<'BLADE'
<x-lazy::chart
    id="docs-revenue-chart"
    type="area"
    :height="280"
    :categories="['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']"
    :series="[
        ['name' => 'New Users', 'data' => [30, 36, 27, 31, 33, 28, 27, 38, 31, 25, 19, 12]],
        ['name' => 'Purchases', 'data' => [6, 9, 4, 6, 7, 9, 5, 13, 21, 13, 6, 2]],
        ['name' => 'Orders', 'data' => [2, 3, 2, 3, 4, 5, 3, 10, 8, 5, 3, 1]],
    ]"
/>
BLADE;

$lineCode = <<<'BLADE'
<x-lazy::chart
    type="line"
    :height="280"
    :categories="['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']"
    :series="[
        ['name' => 'Organic', 'data' => [420, 460, 510, 495, 580, 620, 610, 690, 740, 720, 790, 845]],
        ['name' => 'Referral', 'data' => [210, 240, 235, 290, 315, 340, 360, 385, 410, 435, 460, 495]],
        ['name' => 'Direct', 'data' => [140, 155, 170, 165, 195, 210, 225, 240, 250, 265, 285, 310]],
    ]"
/>
BLADE;

$barCode = <<<'BLADE'
<x-lazy::chart
    type="bar"
    :height="280"
    :categories="['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']"
    :series="[
        ['name' => 'This year', 'data' => [22000, 43000, 54000, 57000, 55000, 60000, 58000, 62000, 59000, 65000, 34000, 77000]],
        ['name' => 'Last year', 'data' => [16000, 75000, 84000, 101000, 92000, 86000, 104000, 90000, 114000, 93000, 66000, 65000]],
    ]"
/>
BLADE;

$stackedBarCode = <<<'BLADE'
<x-lazy::chart
    type="bar"
    stacked
    :height="280"
    :categories="['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug']"
    :series="[
        ['name' => 'Starter', 'data' => [32, 38, 41, 45, 48, 52, 55, 59]],
        ['name' => 'Pro', 'data' => [24, 28, 30, 34, 38, 42, 46, 51]],
        ['name' => 'Enterprise', 'data' => [12, 14, 15, 18, 20, 22, 24, 28]],
    ]"
/>
BLADE;

$horizontalBarCode = <<<'BLADE'
<x-lazy::chart
    type="bar"
    horizontal
    :height="280"
    :categories="['Indonesia', 'Singapore', 'Malaysia', 'Japan', 'United States', 'Germany']"
    :series="[
        ['name' => 'Active Users', 'data' => [4820, 3910, 3140, 2760, 2380, 1890]],
    ]"
/>
BLADE;

$donutCode = <<<'BLADE'
<x-lazy::chart
    type="donut"
    :height="280"
    :categories="['Desktop', 'Mobile', 'Tablet', 'Other']"
    :series="[54, 31, 11, 4]"
/>
BLADE;

$pieCode = <<<'BLADE'
<x-lazy::chart
    type="pie"
    :height="280"
    :categories="['Direct', 'Search', 'Social', 'Email', 'Referral']"
    :series="[36, 28, 18, 11, 7]"
/>
BLADE;

$radialBarCode = <<<'BLADE'
<x-lazy::chart
    type="radialBar"
    :height="300"
    :categories="['Conversion', 'Retention', 'Satisfaction']"
    :series="[84, 68, 92]"
/>
BLADE;

$radarCode = <<<'BLADE'
<x-lazy::chart
    type="radar"
    :height="300"
    :categories="['Speed', 'Reliability', 'Security', 'DX', 'Accessibility', 'Scalability']"
    :series="[
        ['name' => 'LazyUI v2', 'data' => [92, 88, 90, 95, 86, 89]],
        ['name' => 'Baseline', 'data' => [68, 74, 70, 62, 65, 72]],
    ]"
/>
BLADE;

$polarAreaCode = <<<'BLADE'
<x-lazy::chart
    type="polarArea"
    :height="300"
    :categories="['API', 'Auth', 'Storage', 'Realtime', 'Analytics']"
    :series="[44, 36, 29, 22, 18]"
/>
BLADE;

$sparklineCode = <<<'BLADE'
<x-lazy::chart
    type="area"
    :height="64"
    sparkline
    :series="[['name' => 'Signups', 'data' => [18, 24, 21, 32, 29, 41, 38, 49]]]"
/>
BLADE;
@endphp

<div class="space-y-8">
    <x-docs.preview
        title="Area Chart & Runtime Update"
        description="Automatically adapts to Light/Dark mode and Default/Soft palette tokens (--chart-1..5)."
        :code="$areaCode"
    >
        <div class="w-full space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <p class="text-xs text-muted">Switch period using <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-[11px] text-primary">LazyChart.get(id).update()</code></p>
                <div class="inline-flex items-center gap-1 rounded-lg bg-elevated p-1">
                    <button
                        type="button"
                        data-chart-period="h1"
                        class="h-6 cursor-pointer rounded-md bg-card px-2.5 text-xs font-medium text-primary shadow-xs"
                    >
                        H1
                    </button>
                    <button
                        type="button"
                        data-chart-period="h2"
                        class="h-6 cursor-pointer rounded-md px-2.5 text-xs font-medium text-muted hover:text-primary"
                    >
                        H2
                    </button>
                </div>
            </div>

            <x-lazy::chart
                id="docs-revenue-chart"
                type="area"
                :height="280"
                :categories="['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']"
                :series="[
                    ['name' => 'New Users', 'data' => [30, 36, 27, 31, 33, 28, 27, 38, 31, 25, 19, 12]],
                    ['name' => 'Purchases', 'data' => [6, 9, 4, 6, 7, 9, 5, 13, 21, 13, 6, 2]],
                    ['name' => 'Orders', 'data' => [2, 3, 2, 3, 4, 5, 3, 10, 8, 5, 3, 1]],
                ]"
            />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Line Chart"
        description="Crisp multi-series trend lines without area fill for comparing traffic channels."
        :code="$lineCode"
    >
        <x-lazy::chart
            type="line"
            :height="280"
            :categories="['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']"
            :series="[
                ['name' => 'Organic', 'data' => [420, 460, 510, 495, 580, 620, 610, 690, 740, 720, 790, 845]],
                ['name' => 'Referral', 'data' => [210, 240, 235, 290, 315, 340, 360, 385, 410, 435, 460, 495]],
                ['name' => 'Direct', 'data' => [140, 155, 170, 165, 195, 210, 225, 240, 250, 265, 285, 310]],
            ]"
        />
    </x-docs.preview>

    <x-docs.preview
        title="Grouped Bar Chart"
        description="Compare yearly performance with rounded bars, subtle hover highlight, and frosted tooltips."
        :code="$barCode"
    >
        <x-lazy::chart
            type="bar"
            :height="280"
            :categories="['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']"
            :series="[
                ['name' => 'This year', 'data' => [22000, 43000, 54000, 57000, 55000, 60000, 58000, 62000, 59000, 65000, 34000, 77000]],
                ['name' => 'Last year', 'data' => [16000, 75000, 84000, 101000, 92000, 86000, 104000, 90000, 114000, 93000, 66000, 65000]],
            ]"
        />
    </x-docs.preview>

    <x-docs.preview
        title="Stacked Bar Chart"
        description="Add the stacked prop to visualize part-to-whole composition across categories."
        :code="$stackedBarCode"
    >
        <x-lazy::chart
            type="bar"
            stacked
            :height="280"
            :categories="['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug']"
            :series="[
                ['name' => 'Starter', 'data' => [32, 38, 41, 45, 48, 52, 55, 59]],
                ['name' => 'Pro', 'data' => [24, 28, 30, 34, 38, 42, 46, 51]],
                ['name' => 'Enterprise', 'data' => [12, 14, 15, 18, 20, 22, 24, 28]],
            ]"
        />
    </x-docs.preview>

    <x-docs.preview
        title="Horizontal Bar Chart"
        description="Add the horizontal prop for ranked lists and long category labels."
        :code="$horizontalBarCode"
    >
        <x-lazy::chart
            type="bar"
            horizontal
            :height="280"
            :categories="['Indonesia', 'Singapore', 'Malaysia', 'Japan', 'United States', 'Germany']"
            :series="[
                ['name' => 'Active Users', 'data' => [4820, 3910, 3140, 2760, 2380, 1890]],
            ]"
        />
    </x-docs.preview>

    <x-docs.preview
        title="Donut Chart"
        description="Pass flat numeric series and labels via :categories."
        :code="$donutCode"
    >
        <x-lazy::chart
            type="donut"
            :height="280"
            :categories="['Desktop', 'Mobile', 'Tablet', 'Other']"
            :series="[54, 31, 11, 4]"
        />
    </x-docs.preview>

    <x-docs.preview
        title="Pie Chart"
        description="Full circular slice chart with clean card-colored slice separators."
        :code="$pieCode"
    >
        <x-lazy::chart
            type="pie"
            :height="280"
            :categories="['Direct', 'Search', 'Social', 'Email', 'Referral']"
            :series="[36, 28, 18, 11, 7]"
        />
    </x-docs.preview>

    <x-docs.preview
        title="Radial Bar Chart"
        description="Multi-ring progress gauges ideal for KPI targets and completion rates."
        :code="$radialBarCode"
    >
        <x-lazy::chart
            type="radialBar"
            :height="300"
            :categories="['Conversion', 'Retention', 'Satisfaction']"
            :series="[84, 68, 92]"
        />
    </x-docs.preview>

    <x-docs.preview
        title="Radar Chart"
        description="Compare multi-dimensional scores across categories on a spider grid."
        :code="$radarCode"
    >
        <x-lazy::chart
            type="radar"
            :height="300"
            :categories="['Speed', 'Reliability', 'Security', 'DX', 'Accessibility', 'Scalability']"
            :series="[
                ['name' => 'LazyUI v2', 'data' => [92, 88, 90, 95, 86, 89]],
                ['name' => 'Baseline', 'data' => [68, 74, 70, 62, 65, 72]],
            ]"
        />
    </x-docs.preview>

    <x-docs.preview
        title="Polar Area Chart"
        description="Radial wedge chart where each segment's radius reflects its magnitude."
        :code="$polarAreaCode"
    >
        <x-lazy::chart
            type="polarArea"
            :height="300"
            :categories="['API', 'Auth', 'Storage', 'Realtime', 'Analytics']"
            :series="[44, 36, 29, 22, 18]"
        />
    </x-docs.preview>

    <x-docs.preview
        title="Sparkline"
        description="Minimal inline trend chart with axes, grid, and legend hidden."
        :code="$sparklineCode"
    >
        <div class="grid w-full gap-4 sm:grid-cols-2">
            <div class="lazy-surface rounded-2xl bg-card p-4">
                <div class="flex items-baseline justify-between">
                    <span class="text-xs font-medium text-muted">Weekly Signups</span>
                    <span class="text-xs font-medium text-success tabular-nums">+18.4%</span>
                </div>
                <p class="mt-1 text-xl font-semibold text-primary tabular-nums">1,420</p>
                <div class="mt-3">
                    <x-lazy::chart
                        type="area"
                        :height="64"
                        sparkline
                        :series="[['name' => 'Signups', 'data' => [18, 24, 21, 32, 29, 41, 38, 49]]]"
                    />
                </div>
            </div>

            <div class="lazy-surface rounded-2xl bg-card p-4">
                <div class="flex items-baseline justify-between">
                    <span class="text-xs font-medium text-muted">Active Workspaces</span>
                    <span class="text-xs font-medium text-info tabular-nums">+9.2%</span>
                </div>
                <p class="mt-1 text-xl font-semibold text-primary tabular-nums">386</p>
                <div class="mt-3">
                    <x-lazy::chart
                        type="bar"
                        :height="64"
                        sparkline
                        :series="[['name' => 'Workspaces', 'data' => [28, 35, 31, 40, 44, 39, 48, 52]]]"
                    />
                </div>
            </div>
        </div>
    </x-docs.preview>
</div>

<script>
    document.addEventListener('click', (e) => {
        const btn = e.target.closest?.('[data-chart-period]');
        if (!btn) return;

        const period = btn.getAttribute('data-chart-period');
        btn.parentElement?.querySelectorAll('[data-chart-period]').forEach((el) => {
            const active = el === btn;
            el.classList.toggle('bg-card', active);
            el.classList.toggle('text-primary', active);
            el.classList.toggle('shadow-xs', active);
            el.classList.toggle('text-muted', !active);
        });

        const chart = window.LazyChart?.get('docs-revenue-chart');

        if (period === 'h2') {
            chart?.update({
                categories: ['Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                series: [
                    { name: 'New Users', data: [27, 38, 31, 25, 19, 12] },
                    { name: 'Purchases', data: [5, 13, 21, 13, 6, 2] },
                    { name: 'Orders', data: [3, 10, 8, 5, 3, 1] },
                ],
            });
        } else {
            chart?.update({
                categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                series: [
                    { name: 'New Users', data: [30, 36, 27, 31, 33, 28, 27, 38, 31, 25, 19, 12] },
                    { name: 'Purchases', data: [6, 9, 4, 6, 7, 9, 5, 13, 21, 13, 6, 2] },
                    { name: 'Orders', data: [2, 3, 2, 3, 4, 5, 3, 10, 8, 5, 3, 1] },
                ],
            });
        }
    });
</script>
