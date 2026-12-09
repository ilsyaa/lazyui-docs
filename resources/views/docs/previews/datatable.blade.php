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

$basicMembers = [
    [
        'initials' => 'AP',
        'tone' => 'bg-sky-500/15 text-sky-600 dark:text-sky-400',
        'name' => 'Alya Putri',
        'email' => 'alya.putri@lazyui.dev',
        'role' => 'Lead Designer',
        'location' => 'Jakarta · Hybrid',
        'department' => 'Design',
        'salary' => 6800,
        'status' => 'Active',
        'variant' => 'success',
    ],
    [
        'initials' => 'RP',
        'tone' => 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400',
        'name' => 'Raka Pratama',
        'email' => 'raka.pratama@lazyui.dev',
        'role' => 'Staff Engineer',
        'location' => 'Bandung · Remote',
        'department' => 'Engineering',
        'salary' => 8400,
        'status' => 'Active',
        'variant' => 'success',
    ],
    [
        'initials' => 'NK',
        'tone' => 'bg-violet-500/15 text-violet-600 dark:text-violet-400',
        'name' => 'Nadia Kusuma',
        'email' => 'nadia.kusuma@lazyui.dev',
        'role' => 'Product Manager',
        'location' => 'Jakarta · On-site',
        'department' => 'Product',
        'salary' => 7200,
        'status' => 'Active',
        'variant' => 'success',
    ],
    [
        'initials' => 'BS',
        'tone' => 'bg-amber-500/15 text-amber-600 dark:text-amber-400',
        'name' => 'Bima Santoso',
        'email' => 'bima.santoso@lazyui.dev',
        'role' => 'QA Engineer',
        'location' => 'Surabaya · Remote',
        'department' => 'Engineering',
        'salary' => 4900,
        'status' => 'Pending',
        'variant' => 'warning',
    ],
    [
        'initials' => 'CW',
        'tone' => 'bg-rose-500/15 text-rose-600 dark:text-rose-400',
        'name' => 'Citra Wijaya',
        'email' => 'citra.wijaya@lazyui.dev',
        'role' => 'Data Analyst',
        'location' => 'Singapore · Hybrid',
        'department' => 'Operations',
        'salary' => 5600,
        'status' => 'Active',
        'variant' => 'success',
    ],
    [
        'initials' => 'DH',
        'tone' => 'bg-cyan-500/15 text-cyan-600 dark:text-cyan-400',
        'name' => 'Dimas Hakim',
        'email' => 'dimas.hakim@lazyui.dev',
        'role' => 'Platform Engineer',
        'location' => 'Yogyakarta · Remote',
        'department' => 'Infrastructure',
        'salary' => 7600,
        'status' => 'Active',
        'variant' => 'success',
    ],
    [
        'initials' => 'FR',
        'tone' => 'bg-indigo-500/15 text-indigo-600 dark:text-indigo-400',
        'name' => 'Farah Rahmawati',
        'email' => 'farah.rahmawati@lazyui.dev',
        'role' => 'Design Systems',
        'location' => 'Jakarta · Hybrid',
        'department' => 'Design',
        'salary' => 6100,
        'status' => 'On Leave',
        'variant' => 'info',
    ],
    [
        'initials' => 'GA',
        'tone' => 'bg-teal-500/15 text-teal-600 dark:text-teal-400',
        'name' => 'Galih Aditya',
        'email' => 'galih.aditya@lazyui.dev',
        'role' => 'Security Engineer',
        'location' => 'Singapore · On-site',
        'department' => 'Infrastructure',
        'salary' => 8900,
        'status' => 'Active',
        'variant' => 'success',
    ],
    [
        'initials' => 'HL',
        'tone' => 'bg-orange-500/15 text-orange-600 dark:text-orange-400',
        'name' => 'Hana Lestari',
        'email' => 'hana.lestari@lazyui.dev',
        'role' => 'Growth Lead',
        'location' => 'Bali · Remote',
        'department' => 'Product',
        'salary' => 6400,
        'status' => 'Pending',
        'variant' => 'warning',
    ],
    [
        'initials' => 'IK',
        'tone' => 'bg-zinc-500/15 text-zinc-600 dark:text-zinc-400',
        'name' => 'Ilham Kurniawan',
        'email' => 'ilham.kurniawan@lazyui.dev',
        'role' => 'Technical Writer',
        'location' => 'Bandung · Remote',
        'department' => 'Operations',
        'salary' => 4400,
        'status' => 'Inactive',
        'variant' => 'default',
    ],
];

$basicCode = <<<'BLADE'
<x-lazy::datatable :page-length="5">
    <x-slot:header>
        <x-lazy::datatable.search placeholder="Search members, roles, or departments..." class="w-full sm:w-72" />
    </x-slot:header>

    <thead>
        <tr>
            <th>Member</th>
            <th>Role</th>
            <th>Department</th>
            <th data-align="end">Monthly</th>
            <th data-align="end">Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($members as $member)
            <tr>
                <td data-order="{{ $member['name'] }}">{{ $member['name'] }}</td>
                <td>{{ $member['role'] }}</td>
                <td><x-lazy::badge size="xs">{{ $member['department'] }}</x-lazy::badge></td>
                <td data-order="{{ $member['salary'] }}">${{ number_format($member['salary']) }}</td>
                <td><x-lazy::badge :variant="$member['variant']" size="sm" dot>{{ $member['status'] }}</x-lazy::badge></td>
            </tr>
        @endforeach
    </tbody>

    <x-slot:footer>
        <div class="flex items-center gap-3">
            <x-lazy::datatable.length :menu="[5, 10, 25]" />
            <x-lazy::datatable.info />
        </div>
        <x-lazy::datatable.pagination />
    </x-slot:footer>
</x-lazy::datatable>
BLADE;

$externalControlsCode = <<<'BLADE'
{{-- Controls placed anywhere outside <x-lazy::datatable> using for="table-id" --}}
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <x-lazy::datatable.search for="users-table" placeholder="Search users..." class="w-full sm:w-64" />

    <div class="flex items-center gap-2">
        <x-lazy::datatable.filters for="users-table" mode="popover" title="Filter users">
            <x-lazy::select name="role" label="Role" size="sm" native :options="$roles" />
        </x-lazy::datatable.filters>

        <x-lazy::datatable.column-toggle for="users-table" />
    </div>
</div>

<x-lazy::datatable id="users-table" :src="route('users.index')" :server-side="true">
    <x-slot:columns>
        <x-lazy::datatable.column data="name" />
        <x-lazy::datatable.column data="email" />
        <x-lazy::datatable.column data="role" />
    </x-slot:columns>
</x-lazy::datatable>

<div class="mt-3 flex flex-wrap items-center justify-between gap-3">
    <x-lazy::datatable.info for="users-table" />
    <x-lazy::datatable.pagination for="users-table" />
</div>
BLADE;

$yajraBackendCode = <<<'PHP'
// routes/web.php
Route::delete('users', [UserController::class, 'destroy'])->name('users.destroy');
Route::resource('users', UserController::class)->only(['index', 'create', 'store', 'show', 'edit', 'update']);

// app/Http/Controllers/UserController.php (Pure JSON — zero HTML in PHP)
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

public function index(Request $request): View|JsonResponse
{
    if ($request->expectsJson()) {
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
            ->filter(function ($q) use ($request): void {
                $filters = $request->input('filters', []);
                if (! is_array($filters)) {
                    return;
                }

                $q->when($filters['department_id'] ?? null, fn ($b, $dept) => $b->where('users.department_id', (int) $dept))
                    ->when($filters['role'] ?? null, fn ($b, $role) => $b->where('users.role', (string) $role));
            }, true)
            ->filterColumn('department_name', fn ($q, string $kw) => $q->where('departments.name', 'like', "%{$kw}%"))
            ->orderColumn('department_name', fn ($q, string $dir) => $q->orderBy('departments.name', $dir))
            ->toJson();
    }

    return view('users.index');
}

// Unified single & bulk delete — receives { "ids": [...] } from data-dt-delete
public function destroy(Request $request): JsonResponse|RedirectResponse
{
    $validated = $request->validate([
        'ids' => ['required', 'array', 'min:1'],
        'ids.*' => ['required'],
    ]);

    $deleted = User::query()->whereKey($validated['ids'])->delete();

    if ($request->expectsJson()) {
        return response()->json([
            'message' => "{$deleted} users deleted.",
            'deleted' => $deleted,
        ]);
    }

    return to_route('users.index')->with('status', "{$deleted} users deleted.");
}
PHP;
@endphp

<div class="space-y-8">
    <x-docs.preview
        title="Basic Usage (Client-Side HTML)"
        description="Compose header search and footer length/info/pagination slots around a standard HTML table for zero-JS client-side search, numeric sorting via data-order, and pagination."
        :code="$basicCode"
        bare
    >
        <x-lazy::datatable id="docs-dt-basic" :page-length="5">
            <x-slot:header>
                <x-lazy::datatable.search placeholder="Search members, roles, or departments..." class="w-full sm:w-72" />
            </x-slot:header>

            <thead>
                <tr>
                    <th>Member</th>
                    <th>Role</th>
                    <th>Department</th>
                    <th data-align="end">Monthly</th>
                    <th data-align="end">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($basicMembers as $member)
                    <tr>
                        <td data-order="{{ $member['name'] }}">
                            <div class="flex items-center gap-3">
                                <span class="inline-flex size-8 shrink-0 items-center justify-center rounded-full text-xs font-semibold {{ $member['tone'] }}">
                                    {{ $member['initials'] }}
                                </span>
                                <div class="min-w-0">
                                    <div class="truncate font-medium text-primary">{{ $member['name'] }}</div>
                                    <div class="truncate text-xs text-muted">{{ $member['email'] }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="font-medium text-primary">{{ $member['role'] }}</div>
                            <div class="text-xs text-muted">{{ $member['location'] }}</div>
                        </td>
                        <td>
                            <x-lazy::badge size="xs">{{ $member['department'] }}</x-lazy::badge>
                        </td>
                        <td data-order="{{ $member['salary'] }}" class="font-mono text-xs font-medium tabular-nums text-primary">
                            ${{ number_format($member['salary']) }}
                        </td>
                        <td>
                            <x-lazy::badge :variant="$member['variant']" size="sm" dot>{{ $member['status'] }}</x-lazy::badge>
                        </td>
                    </tr>
                @endforeach
            </tbody>

            <x-slot:footer>
                <div class="flex items-center gap-3">
                    <x-lazy::datatable.length :menu="[5, 10, 25]" />
                    <x-lazy::datatable.info />
                </div>
                <x-lazy::datatable.pagination />
            </x-slot:footer>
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
                Server-side DataTable composed entirely in Blade via <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-xs text-primary">&lt;x-slot:header&gt;</code>, <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-xs text-primary">&lt;x-slot:columns&gt;</code>, <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-xs text-primary">&lt;x-lazy::datatable.column&gt;</code>, <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-xs text-primary">&lt;x-lazy::datatable.expand&gt;</code>, <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-xs text-primary">&lt;x-slot:bulk&gt;</code>, and <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-xs text-primary">&lt;x-slot:footer&gt;</code>.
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
                    <span class="font-medium text-muted">Col Control</span>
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
                :order="[['name', 'asc']]"
                :page-length="10"
                column-control="top"
            >
                <x-slot:header>
                    <x-lazy::datatable.search placeholder="Search 1,500 users..." class="w-full sm:w-64" />

                    <div class="flex flex-wrap items-center gap-2">
                        <x-lazy::datatable.filters mode="popover" title="Filter users">
                            <x-lazy::select name="department_id" label="Department" size="sm" native :options="$departmentOptions" />
                            <x-lazy::select name="role" label="Role" size="sm" native :options="$roleOptions" />
                            <x-lazy::select name="status" label="Status" size="sm" native :options="$statusOptions" />
                            <x-lazy::date-picker name="joined" mode="range" label="Joined date" size="sm" clearable presets />
                            <x-lazy::input name="salary_min" type="number" label="Min salary" size="sm" placeholder="4000" />
                            <x-lazy::input name="salary_max" type="number" label="Max salary" size="sm" placeholder="9000" />
                            <div class="flex items-end pb-2">
                                <x-lazy::switch name="active_only" label="Active users only" size="sm" />
                            </div>
                        </x-lazy::datatable.filters>

                        <x-lazy::datatable.column-toggle />
                    </div>
                </x-slot:header>

                <x-slot:columns>
                    <x-lazy::datatable.column data="name" name="users.name" label="User" control="string">
                        <div class="min-w-0">
                            <div class="truncate font-medium text-primary">{row.name}</div>
                            <div class="truncate text-xs text-muted">{row.email}</div>
                        </div>
                    </x-lazy::datatable.column>

                    <x-lazy::datatable.column data="department_name" name="department_name" label="Department" />

                    <x-lazy::datatable.column data="salary" name="users.salary" label="Salary" control="number" />

                    <x-lazy::datatable.column data="created_at" name="users.created_at" label="Created" control="datetime" />

                    <x-lazy::datatable.column label="Action" align="center" :orderable="false" :searchable="false" :hideable="false">
                        <x-lazy::dropdown position="bottom-end" width="w-40">
                            <x-lazy::dropdown.item data-dt-row-action="view" data-dt-row-id="{row.id}" data-dt-row-name="{row.name}">
                                View details
                            </x-lazy::dropdown.item>
                            <x-lazy::dropdown.item data-dt-row-action="edit" data-dt-row-id="{row.id}" data-dt-row-name="{row.name}">
                                Edit user
                            </x-lazy::dropdown.item>
                            <x-lazy::dropdown.separator />
                            <x-lazy::dropdown.item variant="danger" data-dt-row-action="delete" data-dt-row-id="{row.id}" data-dt-row-name="{row.name}">
                                Delete
                            </x-lazy::dropdown.item>
                        </x-lazy::dropdown>
                    </x-lazy::datatable.column>
                </x-slot:columns>

                <x-lazy::datatable.expand>
                    <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                        <div>
                            <div class="text-[11px] font-medium text-muted">User ID</div>
                            <div class="mt-0.5 font-mono text-xs text-primary">#{row.id}</div>
                        </div>
                        <div>
                            <div class="text-[11px] font-medium text-muted">Full Name</div>
                            <div class="mt-0.5 text-xs font-medium text-primary">{row.name}</div>
                        </div>
                        <div>
                            <div class="text-[11px] font-medium text-muted">Department</div>
                            <div class="mt-0.5 text-xs text-primary">{row.department_name}</div>
                        </div>
                        <div>
                            <div class="text-[11px] font-medium text-muted">Joined Date</div>
                            <div class="mt-0.5 text-xs tabular-nums text-primary">{row.joined_at}</div>
                        </div>
                    </div>
                </x-lazy::datatable.expand>

                <x-slot:bulk>
                    <x-lazy::button size="xs" variant="secondary" data-dt-bulk-action="activate">
                        Activate
                    </x-lazy::button>
                    <x-lazy::button size="xs" variant="danger" data-dt-bulk-action="delete">
                        Delete Selected
                    </x-lazy::button>
                </x-slot:bulk>

                <x-slot:footer>
                    <div class="flex items-center gap-3">
                        <x-lazy::datatable.length :menu="[10, 25, 50, 100]" />
                        <x-lazy::datatable.info />
                    </div>
                    <x-lazy::datatable.pagination />
                </x-slot:footer>
            </x-lazy::datatable>

            <p id="dt-pg-event-log" class="text-xs text-muted">
                Tip: Try searching across 1,500 users, sorting by Department, selecting rows for bulk actions, or opening the Action dropdown.
            </p>
        </div>

        {{-- Generated Blade Config --}}
        <div data-docs-code-wrap class="lazy-surface overflow-hidden rounded-xl bg-card">
            <div class="flex items-center justify-between bg-sidebar/70 px-4 py-2">
                <span class="font-mono text-xs text-muted">blade · live config</span>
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
            <pre class="overflow-x-auto px-4 py-3.5 font-mono text-[13px] leading-relaxed text-primary"><code id="dt-pg-code" data-docs-lang="blade"></code></pre>
        </div>
    </section>

    <x-docs.preview
        title="Backend Example (Laravel + Yajra)"
        description="Pure JSON controller returning Yajra DataTables responses alongside a unified single and bulk DELETE endpoint."
        :code="$yajraBackendCode"
        lang="php"
        bare
    >
        <div class="lazy-surface rounded-2xl bg-card p-5 text-xs text-secondary space-y-2">
            <p>
                <strong class="text-primary">Placeholder contract:</strong>
                <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-primary">{row.field}</code> reads directly from each JSON row returned by <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-primary">:src</code>,
                <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-primary">:row.field</code> is the URL-safe alias for Laravel <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-primary">route('users.show', ':row.id')</code> (both path and query params),
                <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-primary">{value}</code> reads the current column value, and
                <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-primary">{bulk.ids}</code> / <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-primary">{bulk.count}</code> read the active row selection.
            </p>
            <p>
                <strong class="text-primary">Delete contract:</strong>
                Both <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-primary">data-dt-delete="{row.id}"</code> and <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-primary">data-dt-delete="{bulk.ids}"</code> send a <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-primary">DELETE</code> request with JSON body <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-primary">{"ids": [...]}</code> to <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-primary">data-dt-url</code>.
            </p>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="External Controls (for=&quot;table-id&quot;)"
        description="Place search, filters, column toggle, length, info, or pagination anywhere outside <x-lazy::datatable> by binding for=&quot;table-id&quot;. Omitting <x-slot:header> or <x-slot:footer> leaves those areas cleanly empty."
        :code="$externalControlsCode"
        bare
    >
        <div class="lazy-surface rounded-2xl bg-card p-5 text-xs text-secondary">
            Controls inside <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-primary">&lt;x-slot:header&gt;</code> or <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-primary">&lt;x-slot:footer&gt;</code> auto-bind to the parent table. Controls placed outside bind to any table by ID via <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-primary">for="users-table"</code>.
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Custom Bulk Action Handler (table.onBulk)"
        description="For non-delete bulk actions (such as Activate or Export), register handlers on LazyDataTable.get(id) with built-in clearSelection() and reload() helpers."
        :code="<<<'JS'
const table = LazyDataTable.get('users-table');

table?.onBulk({
    activate: async (ids, { clearSelection, reload }) => {
        // await fetch('/users/bulk-activate', { ... });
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
        const formatCurrency = (val) => {
            const num = Number(val);
            return Number.isNaN(num)
                ? String(val ?? '')
                : new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD', maximumFractionDigits: 0 }).format(num);
        };

        const formatDateTime = (val) => {
            if (!val) return '—';
            const d = new Date(val);
            if (Number.isNaN(d.getTime())) return String(val);
            return new Intl.DateTimeFormat('en-US', {
                month: 'short',
                day: '2-digit',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
            }).format(d);
        };

        window.__lazyDtRenderers = window.__lazyDtRenderers || {};
        window.__lazyDtRenderers['docs-dt-playground'] = {
            'users.salary': (data, type) => (type === 'display' ? `<span class="font-mono text-xs tabular-nums text-primary">${formatCurrency(data)}</span>` : data),
            'users.created_at': (data, type) => (type === 'display' ? `<span class="text-xs tabular-nums text-muted">${formatDateTime(data)}</span>` : data),
        };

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

        let collapseToggleBtn = null;
        let collapsePanel = null;
        let popoverRoot = null;

        const ensureFilterModes = () => {
            if (!popoverRoot) {
                const form = dtCard.querySelector('form[data-dt-filters]');
                popoverRoot = form?.closest('[data-lazy-popover]') || null;
            }
            if (!popoverRoot) return false;

            if (!collapseToggleBtn) {
                collapseToggleBtn = document.createElement('button');
                collapseToggleBtn.type = 'button';
                collapseToggleBtn.setAttribute('data-dt-filter-toggle', '');
                collapseToggleBtn.setAttribute('aria-expanded', 'false');
                collapseToggleBtn.hidden = true;
                collapseToggleBtn.className = 'lazy-control inline-flex h-8 cursor-pointer items-center justify-center gap-1.5 rounded-lg bg-elevated/80 px-3 text-xs font-medium text-primary transition-colors hover:bg-elevated';
                collapseToggleBtn.innerHTML = `
                    <svg class="size-3.5 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 6h18M7 12h10M10 18h4" />
                    </svg>
                    <span>Filter</span>
                    <span data-dt-filter-count hidden class="rounded-full bg-accent px-1.5 py-0.5 text-[10px] leading-none font-semibold text-accent-foreground">0</span>
                `;
                popoverRoot.before(collapseToggleBtn);
            }

            if (!collapsePanel) {
                collapsePanel = document.createElement('div');
                collapsePanel.setAttribute('data-dt-filter-collapse', '');
                collapsePanel.hidden = true;
                collapsePanel.className = 'overflow-hidden border-t border-subtle/50 bg-elevated/25';
                collapsePanel.innerHTML = `
                    <form data-dt-filters class="px-5 py-4" onsubmit="return false">
                        <div data-dt-collapse-grid class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4"></div>
                        <div class="mt-3 flex items-center justify-end gap-2">
                            <button type="button" data-dt-filter-reset class="inline-flex h-7 cursor-pointer items-center rounded-md px-2 text-xs font-medium text-muted transition-colors hover:bg-elevated hover:text-primary">Reset</button>
                        </div>
                    </form>
                `;
                const headerEl = dtCard.querySelector('[data-dt-header]');
                if (headerEl) {
                    headerEl.after(collapsePanel);
                } else {
                    dtCard.prepend(collapsePanel);
                }
            }

            return true;
        };

        const applyFilterMode = (mode) => {
            if (!ensureFilterModes()) return;

            const popoverBody = popoverRoot.querySelector('form[data-dt-filters] > div:first-child');
            const collapseGrid = collapsePanel.querySelector('[data-dt-collapse-grid]');
            if (!popoverBody || !collapseGrid) return;

            if (mode === 'collapse') {
                popoverRoot.hidden = true;
                collapseToggleBtn.hidden = false;
                while (popoverBody.firstElementChild) {
                    collapseGrid.appendChild(popoverBody.firstElementChild);
                }
                if (collapsePanel.hidden) {
                    collapseToggleBtn.click();
                }
            } else {
                collapseToggleBtn.hidden = true;
                collapsePanel.hidden = true;
                collapsePanel.dataset.dtState = 'closed';
                collapseToggleBtn.setAttribute('aria-expanded', 'false');
                popoverRoot.hidden = false;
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
            const table = window.LazyDataTable?.get('docs-dt-playground');
            table?.setExpandMode(expandMode);
            table?.setColumnControlPosition(colSearchPos);

            const attrs = [
                'id="users-table"',
                ':src="route(\'users.index\')"',
                ':server-side="true"',
                ':order="[[\'name\', \'asc\']]"',
                `column-control="${colSearchPos}"`,
            ];
            if (density !== 'default') attrs.push(`density="${density}"`);
            if (border !== 'horizontal') attrs.push(`border="${border}"`);
            if (striped) attrs.push('striped');
            if (!hoverable) attrs.push(':hoverable="false"');

            const filterAttr = filterMode !== 'popover' ? ` mode="${filterMode}"` : '';
            const expandAttr = expandMode !== 'multi' ? ` mode="${expandMode}"` : '';

            const liveCode =
                `<x-lazy::datatable\n    ${attrs.join("\n    ")}\n>\n` +
                `    <x-slot:header>\n` +
                `        <x-lazy::datatable.search placeholder="Search users..." class="w-full sm:w-64" />\n\n` +
                `        <div class="flex flex-wrap items-center gap-2">\n` +
                `            <x-lazy::datatable.filters${filterAttr} title="Filter users">\n` +
                `                <x-lazy::select name="department_id" label="Department" size="sm" native :options="$departments" />\n` +
                `                <x-lazy::date-picker name="joined" mode="range" label="Joined date" size="sm" clearable presets />\n` +
                `            </x-lazy::datatable.filters>\n` +
                `            <x-lazy::datatable.column-toggle />\n` +
                `        </div>\n` +
                `    </x-slot:header>\n\n` +
                `    <x-slot:columns>\n` +
                `        <x-lazy::datatable.column data="name" label="User" control="string">\n` +
                `            <div class="min-w-0">\n` +
                `                <p class="truncate font-medium text-primary">{row.name}</p>\n` +
                `                <p class="truncate text-xs text-muted">{row.email}</p>\n` +
                `            </div>\n` +
                `        </x-lazy::datatable.column>\n` +
                `        <x-lazy::datatable.column data="department_name" name="departments.name" label="Department" :control="false" />\n` +
                `        <x-lazy::datatable.column data="salary" align="end" control="number" />\n` +
                `        <x-lazy::datatable.column data="created_at" label="Created" control="datetime" />\n` +
                `        <x-lazy::datatable.column label="Action" align="center" :orderable="false" :searchable="false" :hideable="false">\n` +
                `            <x-lazy::dropdown position="bottom-end" width="w-40">\n` +
                `                {{-- Named route (:row.id) or direct URL ({row.id}) --}}\n` +
                `                <x-lazy::dropdown.item :href="route('users.show', ':row.id')" :navigate="true">View</x-lazy::dropdown.item>\n` +
                `                <x-lazy::dropdown.item href="/users/{row.id}/edit" :navigate="true">Edit</x-lazy::dropdown.item>\n` +
                `                <x-lazy::dropdown.separator />\n` +
                `                <x-lazy::dropdown.item variant="danger" data-dt-delete="{row.id}" data-dt-url="{{ route('users.destroy') }}" data-dt-confirm="Delete {row.name}?">Delete</x-lazy::dropdown.item>\n` +
                `            </x-lazy::dropdown>\n` +
                `        </x-lazy::datatable.column>\n` +
                `    </x-slot:columns>\n\n` +
                `    <x-lazy::datatable.expand${expandAttr}>\n` +
                `        <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">\n` +
                `            <div>{row.department_name}</div>\n` +
                `            <div>{row.joined_at}</div>\n` +
                `        </div>\n` +
                `    </x-lazy::datatable.expand>\n\n` +
                `    <x-slot:bulk>\n` +
                `        <x-lazy::button size="xs" variant="danger" data-dt-delete="{bulk.ids}" data-dt-url="{{ route('users.destroy') }}" data-dt-confirm="Delete {bulk.count} selected users?">\n` +
                `            Delete Selected\n` +
                `        </x-lazy::button>\n` +
                `    </x-slot:bulk>\n\n` +
                `    <x-slot:footer>\n` +
                `        <div class="flex items-center gap-3">\n` +
                `            <x-lazy::datatable.length :menu="[10, 25, 50, 100]" />\n` +
                `            <x-lazy::datatable.info />\n` +
                `        </div>\n` +
                `        <x-lazy::datatable.pagination />\n` +
                `    </x-slot:footer>\n` +
                `</x-lazy::datatable>`;

            codeEl.dataset.rawCode = liveCode;
            codeEl.textContent = liveCode;
            delete codeEl.dataset.shikiDone;
            window.highlightDocsCode?.();
        };

        [densityEl, borderEl, filterModeEl, expandModeEl, colSearchPosEl, stripedEl, hoverableEl].forEach((el) => {
            el.addEventListener('change', sync);
        });

        copyBtn?.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(codeEl.dataset.rawCode || codeEl.textContent || '');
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

        const initPlaygroundBulk = () => {
            const table = window.LazyDataTable?.get('docs-dt-playground');
            table?.onBulk({
                activate: (ids, { clearSelection }) => {
                    window.LazyToast?.success(`Activated ${ids.length} user(s).`);
                    clearSelection();
                },
                delete: async (ids, { clearSelection }) => {
                    const ok = await window.LazyAlert?.danger({
                        title: `Delete ${ids.length} selected user(s)?`,
                        description: 'This is a demo preview — no database records will be removed.',
                    });
                    if (!ok) return;
                    window.LazyToast?.info(`Demo: would delete IDs [${ids.join(', ')}].`);
                    clearSelection();
                },
            });
        };

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => {
                initPlaygroundBulk();
                sync();
            });
        } else {
            initPlaygroundBulk();
            sync();
        }
    })();
@endverbatim
</script>
