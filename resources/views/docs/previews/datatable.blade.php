@php
$departmentOptions = collect([
    ['value' => '', 'label' => 'All departments'],
])->merge(
    \App\Models\Department::query()
        ->orderBy('name')
        ->get(['id', 'name'])
        ->map(fn ($d) => ['value' => (string) $d->id, 'label' => $d->name])
)->all();

$roleOptions = [
    ['value' => '', 'label' => 'All roles'],
    ['value' => 'Admin', 'label' => 'Admin'],
    ['value' => 'Engineer', 'label' => 'Engineer'],
    ['value' => 'Designer', 'label' => 'Designer'],
    ['value' => 'Reviewer', 'label' => 'Reviewer'],
    ['value' => 'Editor', 'label' => 'Editor'],
    ['value' => 'Viewer', 'label' => 'Viewer'],
];

$statusOptions = [
    ['value' => '', 'label' => 'All statuses'],
    ['value' => 'active', 'label' => 'Active'],
    ['value' => 'pending', 'label' => 'Pending'],
    ['value' => 'inactive', 'label' => 'Inactive'],
];

$ssrColumns = [
    ['data' => 'name', 'name' => 'users.name', 'align' => 'start'],
    ['data' => 'department_name', 'name' => 'department_name', 'align' => 'start'],
    ['data' => 'salary', 'name' => 'users.salary', 'searchType' => 'number', 'align' => 'start'],
    ['data' => 'created_at', 'name' => 'users.created_at', 'searchType' => 'datetime', 'align' => 'start'],
    ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false, 'align' => 'center'],
];

$basicCode = <<<'BLADE'
<x-lazy::datatable :page-length="5" :length-menu="[5, 10, 25]">
    <thead>
        <tr>
            <th>Member</th>
            <th>Role</th>
            <th>Department</th>
            <th data-align="end">Status</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Alya Putri</td>
            <td>Lead Designer</td>
            <td>Design</td>
            <td>Active</td>
        </tr>
        <tr>
            <td>Raka Pratama</td>
            <td>Staff Engineer</td>
            <td>Engineering</td>
            <td>Active</td>
        </tr>
        <tr>
            <td>Nadia Kusuma</td>
            <td>Product Manager</td>
            <td>Product</td>
            <td>Active</td>
        </tr>
        <tr>
            <td>Bima Santoso</td>
            <td>QA Engineer</td>
            <td>Engineering</td>
            <td>Pending</td>
        </tr>
        <tr>
            <td>Citra Wijaya</td>
            <td>Data Analyst</td>
            <td>Operations</td>
            <td>Active</td>
        </tr>
    </tbody>
</x-lazy::datatable>
BLADE;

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

$yajraBackendCode = <<<'PHP'
// routes/web.php
Route::get('/users/data', [UserController::class, 'data'])->name('users.data');

// app/Http/Controllers/UserController.php
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

public function data(Request $request): JsonResponse
{
    $query = User::query()
        ->leftJoin('departments', 'departments.id', '=', 'users.department_id')
        ->select([
            'users.id',
            'users.name',
            'users.email',
            'users.role',
            'users.status',
            'users.salary',
            'departments.name as department_name',
        ]);

    return DataTables::eloquent($query)
        // Custom filter slot values from ?filters[...]
        ->filter(function ($q) use ($request): void {
            $filters = $request->input('filters', []);
            if (! is_array($filters)) {
                return;
            }

            $q->when($filters['department_id'] ?? null, fn ($b, $dept) => $b->where('users.department_id', (int) $dept))
                ->when($filters['role'] ?? null, fn ($b, $role) => $b->where('users.role', (string) $role))
                ->when($filters['status'] ?? null, fn ($b, $status) => $b->where('users.status', (string) $status));
        }, true)
        // Map joined alias column for global search & ColumnControl search
        ->filterColumn('department_name', function ($q, string $keyword): void {
            $q->where('departments.name', 'like', "%{$keyword}%");
        })
        ->orderColumn('department_name', function ($q, string $order): void {
            $q->orderBy('departments.name', $order);
        })
        ->addColumn('action', fn (User $user): string => view('users.partials.actions', ['user' => $user])->render())
        ->rawColumns(['action'])
        ->toJson();
}
PHP;
@endphp

<div class="space-y-8">
    <x-docs.preview
        title="Basic Usage"
        description="Drop a standard HTML table inside <x-lazy::datatable> for zero-config client-side search, sorting, and pagination."
        :code="$basicCode"
        bare
    >
        <x-lazy::datatable id="docs-dt-basic" :page-length="5" :length-menu="[5, 10, 25]">
            <thead>
                <tr>
                    <th>Member</th>
                    <th>Role</th>
                    <th>Department</th>
                    <th data-align="end">Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Alya Putri</td>
                    <td>Lead Designer</td>
                    <td>Design</td>
                    <td><x-lazy::badge variant="success" size="sm" dot>Active</x-lazy::badge></td>
                </tr>
                <tr>
                    <td>Raka Pratama</td>
                    <td>Staff Engineer</td>
                    <td>Engineering</td>
                    <td><x-lazy::badge variant="success" size="sm" dot>Active</x-lazy::badge></td>
                </tr>
                <tr>
                    <td>Nadia Kusuma</td>
                    <td>Product Manager</td>
                    <td>Product</td>
                    <td><x-lazy::badge variant="success" size="sm" dot>Active</x-lazy::badge></td>
                </tr>
                <tr>
                    <td>Bima Santoso</td>
                    <td>QA Engineer</td>
                    <td>Engineering</td>
                    <td><x-lazy::badge variant="warning" size="sm" dot>Pending</x-lazy::badge></td>
                </tr>
                <tr>
                    <td>Citra Wijaya</td>
                    <td>Data Analyst</td>
                    <td>Operations</td>
                    <td><x-lazy::badge variant="success" size="sm" dot>Active</x-lazy::badge></td>
                </tr>
            </tbody>
        </x-lazy::datatable>
    </x-docs.preview>

    <section id="example-interactive-ssr-playground" class="scroll-mt-20 space-y-4">
        <div>
            <h3
                data-docs-toc-heading
                data-toc-id="example-interactive-ssr-playground"
                data-toc-label="Interactive SSR Playground"
                data-toc-level="3"
                class="text-base font-medium text-primary"
            >Interactive SSR Playground (1,500 Users)</h3>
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

                <div class="inline-flex items-center gap-2 text-xs text-secondary">
                    <span class="font-medium text-muted">Filter</span>
                    <x-lazy::select
                        id="dt-pg-filter-mode"
                        size="sm"
                        value="popover"
                        native
                        class="w-32"
                        :options="[
                            ['value' => 'popover', 'label' => 'Popover'],
                            ['value' => 'collapse', 'label' => 'Collapse'],
                        ]"
                    />
                </div>

                <div class="inline-flex items-center gap-2 text-xs text-secondary">
                    <span class="font-medium text-muted">Expand</span>
                    <x-lazy::select
                        id="dt-pg-expand-mode"
                        size="sm"
                        value="multi"
                        native
                        class="w-28"
                        :options="[
                            ['value' => 'multi', 'label' => 'Multi'],
                            ['value' => 'single', 'label' => 'Single'],
                        ]"
                    />
                </div>

                <div class="inline-flex items-center gap-2 text-xs text-secondary">
                    <span class="font-medium text-muted">Col Search</span>
                    <x-lazy::select
                        id="dt-pg-col-search-pos"
                        size="sm"
                        value="top"
                        native
                        class="w-28"
                        :options="[
                            ['value' => 'top', 'label' => 'Top'],
                            ['value' => 'bottom', 'label' => 'Bottom'],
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
                expandable
                column-toggle
                column-search
                filter-mode="popover"
                filter-title="Filter users"
                :bulk-actions="[
                    ['label' => 'Activate', 'action' => 'activate'],
                    ['label' => 'Delete Selected', 'action' => 'delete', 'variant' => 'danger'],
                ]"
            >
                <x-slot:filters>
                    <x-lazy::select
                        name="department_id"
                        label="Department"
                        size="sm"
                        native
                        :options="$departmentOptions"
                    />

                    <x-lazy::select
                        name="role"
                        label="Role"
                        size="sm"
                        native
                        :options="$roleOptions"
                    />

                    <x-lazy::select
                        name="status"
                        label="Status"
                        size="sm"
                        native
                        :options="$statusOptions"
                    />

                    <x-lazy::date-picker
                        name="joined"
                        mode="range"
                        label="Joined date"
                        size="sm"
                        clearable
                        presets
                    />

                    <x-lazy::input
                        name="salary_min"
                        type="number"
                        label="Min salary"
                        size="sm"
                        placeholder="4000"
                    />

                    <x-lazy::input
                        name="salary_max"
                        type="number"
                        label="Max salary"
                        size="sm"
                        placeholder="9000"
                    />

                    <div class="flex items-end pb-2">
                        <x-lazy::switch name="active_only" label="Active users only" size="sm" />
                    </div>
                </x-slot:filters>

                <x-slot:expand>
                    <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                        <div>
                            <div class="text-[11px] font-medium text-muted">User ID</div>
                            <div class="mt-0.5 font-mono text-xs text-primary">#{id}</div>
                        </div>
                        <div>
                            <div class="text-[11px] font-medium text-muted">Full Name</div>
                            <div class="mt-0.5 text-xs font-medium text-primary">{name}</div>
                        </div>
                        <div>
                            <div class="text-[11px] font-medium text-muted">Department</div>
                            <div class="mt-0.5 text-xs text-primary">{department_name}</div>
                        </div>
                        <div>
                            <div class="text-[11px] font-medium text-muted">Joined Date</div>
                            <div class="mt-0.5 text-xs tabular-nums text-primary">{joined_at}</div>
                        </div>
                    </div>
                </x-slot:expand>

                <thead>
                    <tr>
                        <th>User</th>
                        <th>Department</th>
                        <th>Salary</th>
                        <th>Created</th>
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
    <x-docs.code lang="php" :code="$yajraBackendCode" />

    <x-docs.preview
        title="Bulk Action Handler (LazyDataTable.onBulk)"
        description="Register per-action handlers or a single callback with built-in clearSelection() and reload() helpers."
        :code="<<<'JS'
LazyDataTable.onBulk('users-table', {
    activate: async (ids, { clearSelection, reload }) => {
        // await fetch('/users/bulk-activate', { ... });
        clearSelection();
        reload();
    },
    delete: async (ids, { clearSelection, reload }) => {
        const ok = await LazyAlert.danger({
            title: `Delete ${ids.length} selected users?`,
            description: 'This action cannot be undone.',
        });
        if (!ok) return;

        // await fetch('/users/bulk-delete', { ... });
        clearSelection();
        reload();
    },
});
JS"
        lang="js"
        bare
    >
        <div class="lazy-surface rounded-2xl bg-card p-5 text-xs text-secondary">
            Each handler receives <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-primary">(ids, { action, dt, table, clearSelection, reload })</code>. Try selecting rows in the playground above and clicking <strong class="text-primary">Activate</strong> or <strong class="text-primary">Delete Selected</strong>.
        </div>
    </x-docs.preview>
</div>

<script>
@verbatim
    (() => {
        const esc = (v) => String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        const cellRenderers = {
            'users.name': (data, type, row) => {
                if (type !== 'display') return data;
                return `<div class="min-w-0">
                    <div class="truncate font-medium text-primary">${esc(row.name)}</div>
                    <div class="truncate text-xs text-muted">${esc(row.email)}</div>
                </div>`;
            },
            'users.salary': (data, type) => {
                if (type !== 'display') return data;
                return `<span class="tabular-nums font-medium">$${Number(data || 0).toLocaleString('en-US')}</span>`;
            },
            'users.created_at': (data, type) => {
                if (type !== 'display') return data;
                const formatted = data ? String(data).slice(0, 16).replace('T', ' ') : '—';
                return `<span class="tabular-nums text-muted">${esc(formatted)}</span>`;
            },
        };
        if (window.LazyDataTable?.render) {
            window.LazyDataTable.render('docs-dt-playground', cellRenderers);
        } else {
            (window.__lazyDtRenderers ??= {})['docs-dt-playground'] = cellRenderers;
        }

        window.LazyDataTable?.onBulk?.('docs-dt-playground', {
            activate: (ids, { clearSelection }) => {
                clearSelection();
                window.LazyToast?.success?.('Activated', `${ids.length} selected user(s) activated (demo).`);
            },
            delete: async (ids, { clearSelection }) => {
                const ok = await window.LazyAlert?.danger({
                    title: `Delete ${ids.length} selected user(s)?`,
                    description: 'Demo bulk action confirmation via LazyDataTable.onBulk().',
                });
                if (!ok) return;
                clearSelection();
                window.LazyToast?.success?.('Deleted', `${ids.length} selected user(s) deleted (demo).`);
            },
        });

        const wrap = document.getElementById('dt-playground-wrap');
        const dtCard = wrap?.querySelector('.lazy-datatable');
        const densityEl = document.getElementById('dt-pg-density');
        const borderEl = document.getElementById('dt-pg-border');
        const filterModeEl = document.getElementById('dt-pg-filter-mode');
        const expandModeEl = document.getElementById('dt-pg-expand-mode');
        const colSearchPosEl = document.getElementById('dt-pg-col-search-pos');
        const stripedEl = document.getElementById('dt-pg-striped');
        const hoverableEl = document.getElementById('dt-pg-hoverable');
        const codeEl = document.getElementById('dt-pg-code');
        const copyBtn = document.getElementById('dt-pg-copy');
        const copyLabel = document.getElementById('dt-pg-copy-label');
        const eventLog = document.getElementById('dt-pg-event-log');

        if (!dtCard || !densityEl || !borderEl || !filterModeEl || !expandModeEl || !colSearchPosEl || !stripedEl || !hoverableEl || !codeEl) return;

        const popoverEl = dtCard.querySelector('[data-lazy-popover]');
        const popoverForm = popoverEl?.querySelector('form[data-dt-filters]');
        const popoverBody = popoverForm?.firstElementChild;
        const toolbarEl = dtCard.querySelector('[data-dt-toolbar]');

        let collapseBtn = null;
        let collapsePanel = null;
        let collapseGrid = null;

        const ensureCollapseHost = () => {
            if (collapseBtn && collapsePanel) return;
            const triggerBtn = popoverEl?.querySelector('[data-lazy-popover-trigger] button');
            collapseBtn = triggerBtn ? triggerBtn.cloneNode(true) : document.createElement('button');
            collapseBtn.type = 'button';
            collapseBtn.setAttribute('data-dt-filter-toggle', '');
            collapseBtn.setAttribute('aria-expanded', 'false');
            collapseBtn.hidden = true;
            toolbarEl?.appendChild(collapseBtn);

            collapsePanel = document.createElement('div');
            collapsePanel.setAttribute('data-dt-filter-collapse', '');
            collapsePanel.hidden = true;
            collapsePanel.className = 'overflow-hidden border-t border-subtle/50 bg-elevated/25';

            const innerWrap = document.createElement('div');
            innerWrap.className = 'px-5 py-4';
            collapseGrid = document.createElement('div');
            collapseGrid.className = 'grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4';
            innerWrap.appendChild(collapseGrid);

            const footerRow = document.createElement('div');
            footerRow.className = 'mt-3 flex items-center justify-end gap-2';
            const resetBtn = popoverForm?.querySelector('[data-dt-filter-reset]')?.cloneNode(true);
            if (resetBtn) footerRow.appendChild(resetBtn);
            innerWrap.appendChild(footerRow);

            collapsePanel.appendChild(innerWrap);
            const topRow = dtCard.querySelector('.dt-layout-row:first-child');
            if (topRow) {
                topRow.after(collapsePanel);
            } else {
                dtCard.prepend(collapsePanel);
            }
        };

        const applyFilterMode = (mode) => {
            if (!popoverEl || !popoverForm || !popoverBody) return;
            ensureCollapseHost();

            if (mode === 'collapse') {
                popoverEl.hidden = true;
                popoverForm.removeAttribute('data-dt-filters');
                collapseBtn.hidden = false;
                while (popoverBody.firstElementChild) {
                    collapseGrid.appendChild(popoverBody.firstElementChild);
                }
                const inner = collapsePanel.firstElementChild;
                if (!inner.firstElementChild?.matches('form')) {
                    const formWrap = document.createElement('form');
                    formWrap.setAttribute('data-dt-filters', '');
                    formWrap.setAttribute('onsubmit', 'return false');
                    formWrap.className = 'block';
                    while (inner.firstChild) formWrap.appendChild(inner.firstChild);
                    inner.appendChild(formWrap);
                } else {
                    inner.firstElementChild.setAttribute('data-dt-filters', '');
                }
            } else {
                collapseBtn.hidden = true;
                collapseBtn.setAttribute('aria-expanded', 'false');
                collapsePanel.hidden = true;
                collapsePanel.dataset.dtState = 'closed';
                collapsePanel.querySelector('form')?.removeAttribute('data-dt-filters');
                popoverForm.setAttribute('data-dt-filters', '');
                popoverEl.hidden = false;
                while (collapseGrid.firstElementChild) {
                    popoverBody.appendChild(collapseGrid.firstElementChild);
                }
            }
        };

        const sync = () => {
            const density = densityEl.value;
            const border = borderEl.value;
            const filterMode = filterModeEl.value;
            const expandMode = expandModeEl.value;
            const colSearchPos = colSearchPosEl.value;
            const striped = stripedEl.checked;
            const hoverable = hoverableEl.checked;

            dtCard.setAttribute('data-density', density);
            dtCard.setAttribute('data-border', border);

            if (striped) dtCard.setAttribute('data-striped', '');
            else dtCard.removeAttribute('data-striped');

            if (hoverable) dtCard.setAttribute('data-hoverable', '');
            else dtCard.removeAttribute('data-hoverable');

            applyFilterMode(filterMode);
            window.LazyDataTable?.setExpandMode('docs-dt-playground', expandMode);
            window.LazyDataTable?.setColumnSearchPosition('docs-dt-playground', colSearchPos);

            const attrs = [
                'id="users-table"',
                ':src="route(\'users.data\')"',
                ':server-side="true"',
                ':columns="$columns"',
                'selectable',
                'expandable',
                'column-toggle',
                'column-search',
            ];
            if (colSearchPos !== 'top') attrs.push(`column-search-position="${colSearchPos}"`);
            if (expandMode !== 'multi') attrs.push(`expand-mode="${expandMode}"`);
            if (filterMode !== 'popover') attrs.push(`filter-mode="${filterMode}"`);
            if (density !== 'default') attrs.push(`density="${density}"`);
            if (border !== 'horizontal') attrs.push(`border="${border}"`);
            if (striped) attrs.push('striped');
            if (!hoverable) attrs.push(':hoverable="false"');

            codeEl.textContent =
                `<x-lazy::datatable\n    ${attrs.join("\n    ")}\n>\n` +
                `    <x-slot:filters>\n` +
                `        <x-lazy::select name="department_id" label="Department" size="sm" native :options="$departments" />\n` +
                `        <x-lazy::date-picker name="joined" mode="range" label="Joined date" size="sm" clearable presets />\n` +
                `    </x-slot:filters>\n\n` +
                `    <thead>\n` +
                `        <tr>\n` +
                `            <th>User</th>\n` +
                `            <th>Department</th>\n` +
                `            <th>Salary</th>\n` +
                `            <th>Created</th>\n` +
                `            <th>Action</th>\n` +
                `        </tr>\n` +
                `    </thead>\n` +
                `</x-lazy::datatable>`;
        };

        [densityEl, borderEl, filterModeEl, expandModeEl, colSearchPosEl, stripedEl, hoverableEl].forEach((el) => {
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

        dtCard.addEventListener('lazy:datatable:ready', () => {
            if (collapsePanel) {
                const topRow = dtCard.querySelector('.dt-layout-row:first-child');
                if (topRow) topRow.after(collapsePanel);
            }
            sync();
        });

        sync();
    })();
@endverbatim
</script>
