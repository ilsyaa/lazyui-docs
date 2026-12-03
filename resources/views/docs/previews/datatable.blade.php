@php
$ssrColumns = [
    ['data' => 'name', 'name' => 'name', 'align' => 'start'],
    ['data' => 'email', 'name' => 'email', 'align' => 'start'],
    ['data' => 'department_name', 'name' => 'department_name', 'align' => 'start'],
    ['data' => 'salary', 'name' => 'salary', 'align' => 'start'],
    ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false, 'align' => 'center'],
];

$ssrCode = <<<'BLADE'
<x-lazy::datatable
    id="users-ssr"
    :src="route('users.data')"
    :server-side="true"
    :columns="[
        ['data' => 'name', 'name' => 'name', 'align' => 'start'],
        ['data' => 'email', 'name' => 'email', 'align' => 'start'],
        ['data' => 'department_name', 'name' => 'department_name', 'align' => 'start'],
        ['data' => 'salary', 'name' => 'salary', 'align' => 'start'],
        ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false, 'align' => 'center'],
    ]"
    :order="[[0, 'asc']]"
    selectable
    :bulk-actions="[
        ['label' => 'Activate', 'action' => 'activate'],
        ['label' => 'Delete Selected', 'action' => 'delete', 'variant' => 'danger'],
    ]"
>
    <thead>
        <tr>
            <th>User</th>
            <th>Email</th>
            <th>Department</th>
            <th>Salary</th>
            <th>Action</th>
        </tr>
    </thead>
</x-lazy::datatable>
BLADE;
@endphp

<div class="space-y-8">
    <section class="space-y-4">
        <div>
            <h2 class="text-base font-medium text-primary">Interactive SSR Playground (1,500 Users)</h2>
            <p class="mt-0.5 text-sm text-secondary">
                Server-side DataTables backed by 1,500 seeded <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-xs text-primary">User</code> records, <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-xs text-primary">leftJoin</code> department sorting, bulk actions, and <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-xs text-primary">&lt;x-lazy::dropdown&gt;</code> row actions.
            </p>
        </div>

        {{-- Controls Bar --}}
        <div id="dt-playground-controls" class="lazy-surface flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-card px-4 py-3">
            <div class="flex flex-wrap items-center gap-4">
                <div class="inline-flex items-center gap-2 text-xs text-secondary">
                    <span class="font-medium text-muted">Density</span>
                    <x-lazy::select
                        id="dt-pg-density"
                        size="sm"
                        value="default"
                        native
                        class="w-32"
                        :options="[
                            ['value' => 'compact', 'label' => 'Compact'],
                            ['value' => 'default', 'label' => 'Default'],
                            ['value' => 'relaxed', 'label' => 'Relaxed'],
                        ]"
                    />
                </div>

                <div class="inline-flex items-center gap-2 text-xs text-secondary">
                    <span class="font-medium text-muted">Border</span>
                    <x-lazy::select
                        id="dt-pg-border"
                        size="sm"
                        value="horizontal"
                        native
                        class="w-36"
                        :options="[
                            ['value' => 'horizontal', 'label' => 'Horizontal'],
                            ['value' => 'dashed', 'label' => 'Dashed'],
                            ['value' => 'full', 'label' => 'Full Grid'],
                            ['value' => 'none', 'label' => 'None'],
                        ]"
                    />
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-4">
                <x-lazy::switch id="dt-pg-striped" label="Striped" size="sm" />
                <x-lazy::switch id="dt-pg-hoverable" label="Hoverable" size="sm" checked />
            </div>
        </div>

        {{-- Live SSR DataTable Preview --}}
        <div id="dt-playground-wrap" class="space-y-2.5">
            <x-lazy::datatable
                id="docs-dt-playground"
                :src="route('docs.demo.datatable')"
                :server-side="true"
                :columns="$ssrColumns"
                :order="[[0, 'asc']]"
                :page-length="10"
                :length-menu="[10, 25, 50, 100]"
                selectable
                :bulk-actions="[
                    ['label' => 'Activate', 'action' => 'activate'],
                    ['label' => 'Delete Selected', 'action' => 'delete', 'variant' => 'danger'],
                ]"
            >
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Email</th>
                        <th>Department</th>
                        <th>Salary</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </x-lazy::datatable>
            <p id="dt-pg-event-log" class="text-xs text-muted">
                Tip: Try searching across 1,500 users, sorting by Department, selecting rows for bulk actions, or opening the Action dropdown.
            </p>
        </div>

        {{-- Generated Blade Config --}}
        <div class="overflow-hidden rounded-xl border border-subtle/70 bg-card">
            <div class="flex items-center justify-between border-b border-subtle/60 bg-elevated/40 px-4 py-2">
                <span class="font-mono text-[11px] text-muted">blade · live config</span>
                <button
                    type="button"
                    id="dt-pg-copy"
                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-md px-2 py-1 text-xs font-medium text-secondary transition-colors hover:bg-elevated hover:text-primary"
                >
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="9" y="9" width="13" height="13" rx="2" />
                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" />
                    </svg>
                    <span id="dt-pg-copy-label">Copy</span>
                </button>
            </div>
            <pre class="overflow-x-auto p-4 font-mono text-xs leading-relaxed text-primary"><code id="dt-pg-code"></code></pre>
        </div>
    </section>

    <x-docs.preview
        title="Full Server-Side Example"
        description="Complete Blade markup for wiring <x-lazy::datatable> to a Laravel SSR JSON endpoint with selectable rows and bulk actions."
        :code="$ssrCode"
        bare
    >
        <div class="lazy-surface rounded-2xl bg-card p-5 text-xs text-secondary">
            Return <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-primary">{ draw, recordsTotal, recordsFiltered, data }</code> from your controller, and render <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-primary">&lt;x-lazy::dropdown&gt;</code> in the <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-primary">action</code> column.
        </div>
    </x-docs.preview>
</div>

<script>
    (() => {
        const wrap = document.getElementById('dt-playground-wrap');
        const dtCard = wrap?.querySelector('.lazy-datatable');
        const densityEl = document.getElementById('dt-pg-density');
        const borderEl = document.getElementById('dt-pg-border');
        const stripedEl = document.getElementById('dt-pg-striped');
        const hoverableEl = document.getElementById('dt-pg-hoverable');
        const codeEl = document.getElementById('dt-pg-code');
        const copyBtn = document.getElementById('dt-pg-copy');
        const copyLabel = document.getElementById('dt-pg-copy-label');
        const eventLog = document.getElementById('dt-pg-event-log');

        if (!dtCard || !densityEl || !borderEl || !stripedEl || !hoverableEl || !codeEl) return;

        const sync = () => {
            const density = densityEl.value;
            const border = borderEl.value;
            const striped = stripedEl.checked;
            const hoverable = hoverableEl.checked;

            dtCard.setAttribute('data-density', density);
            dtCard.setAttribute('data-border', border);

            if (striped) dtCard.setAttribute('data-striped', '');
            else dtCard.removeAttribute('data-striped');

            if (hoverable) dtCard.setAttribute('data-hoverable', '');
            else dtCard.removeAttribute('data-hoverable');

            const attrs = [
                'id="users-table"',
                ':src="route(\'users.data\')"',
                ':server-side="true"',
                ':columns="$columns"',
                'selectable',
            ];
            if (density !== 'default') attrs.push(`density="${density}"`);
            if (border !== 'horizontal') attrs.push(`border="${border}"`);
            if (striped) attrs.push('striped');
            if (!hoverable) attrs.push(':hoverable="false"');

            codeEl.textContent =
                `<x-lazy::datatable\n    ${attrs.join("\n    ")}\n>\n` +
                `    <thead>\n` +
                `        <tr>\n` +
                `            <th>User</th>\n` +
                `            <th>Email</th>\n` +
                `            <th>Department</th>\n` +
                `            <th>Salary</th>\n` +
                `            <th>Action</th>\n` +
                `        </tr>\n` +
                `    </thead>\n` +
                `</x-lazy::datatable>`;
        };

        [densityEl, borderEl, stripedEl, hoverableEl].forEach((el) => {
            el.addEventListener('change', sync);
        });

        copyBtn?.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(codeEl.textContent || '');
                if (copyLabel) copyLabel.textContent = 'Copied!';
                setTimeout(() => {
                    if (copyLabel) copyLabel.textContent = 'Copy';
                }, 1500);
            } catch {
                // Clipboard unavailable
            }
        });

        dtCard.addEventListener('lazy:datatable:bulk', (e) => {
            if (eventLog) {
                eventLog.textContent = `Bulk action "${e.detail.action}" triggered for user IDs: [${e.detail.ids.join(', ')}].`;
            }
        });

        dtCard.addEventListener('click', (e) => {
            const btn = e.target instanceof Element ? e.target.closest('[data-dt-row-action]') : null;
            if (!btn || !eventLog) return;
            const action = btn.getAttribute('data-dt-row-action');
            const id = btn.getAttribute('data-dt-row-id');
            const name = btn.getAttribute('data-dt-row-name');
            eventLog.textContent = `Row action "${action}" clicked for #${id} (${name}).`;
        });

        sync();
    })();
</script>
