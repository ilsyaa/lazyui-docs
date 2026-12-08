@extends('templates.layouts.app')

@section('title', 'Users · CRUD (Sheet) — LazyUI Templates')

@section('breadcrumb')
    <x-lazy::breadcrumb>
        <x-lazy::breadcrumb.item href="{{ route('docs.index') }}">Docs</x-lazy::breadcrumb.item>
        <x-lazy::breadcrumb.item>CRUD</x-lazy::breadcrumb.item>
        <x-lazy::breadcrumb.item current>Sheet Mode</x-lazy::breadcrumb.item>
    </x-lazy::breadcrumb>
@endsection

@php
    $columns = [
        ['data' => 'name', 'name' => 'users.name', 'label' => 'User'],
        ['data' => 'department_name', 'name' => 'departments.name', 'label' => 'Department'],
        ['data' => 'role', 'name' => 'users.role', 'label' => 'Role'],
        ['data' => 'salary', 'name' => 'users.salary', 'label' => 'Salary', 'align' => 'end'],
        ['data' => 'status', 'name' => 'users.status', 'label' => 'Status', 'align' => 'center'],
        ['data' => 'id', 'name' => 'action', 'label' => 'Action', 'orderable' => false, 'searchable' => false, 'hideable' => false, 'align' => 'center'],
    ];
@endphp

@section('content')
    <div class="space-y-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-xl font-semibold tracking-tight text-primary">Users</h1>
                    <x-lazy::badge size="xs" variant="info">CRUD (Sheet)</x-lazy::badge>
                </div>
                <p class="mt-1 text-sm text-muted">1,500 seeded users powered by <code class="font-mono text-primary">&lt;x-lazy::datatable&gt;</code>, <code class="font-mono text-primary">&lt;x-lazy::sheet&gt;</code>, and <code class="font-mono text-primary">&lt;x-lazy::form ajax&gt;</code>.</p>
            </div>

            <x-lazy::button type="button" size="sm" variant="secondary" square aria-label="Add User" title="Add User" onclick="window.__tplSheetCrudCreate?.()">
                <x-slot:icon>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 5v14M5 12h14" />
                    </svg>
                </x-slot:icon>
            </x-lazy::button>
        </div>

        <x-lazy::datatable
            id="tpl-sheet-crud-table"
            :src="route('templates.crud.sheet')"
            :server-side="true"
            :columns="$columns"
            selectable
            column-toggle
        >
            <x-slot:bulk>
                <x-lazy::button size="xs" variant="danger" square aria-label="Delete Selected" title="Delete Selected" data-dt-bulk-action="delete">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 6h18" />
                            <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                            <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                        </svg>
                    </x-slot:icon>
                </x-lazy::button>
            </x-slot:bulk>
        </x-lazy::datatable>
    </div>

    <x-lazy::sheet
        id="tpl-sheet-crud-drawer"
        title="New User"
        description="Submit to save via Laravel validation and reload the DataTable immediately."
        size="md"
    >
        <x-lazy::form
            id="tpl-sheet-crud-form"
            :action="route('templates.crud.store')"
            method="POST"
            ajax
            disable-on-submit
            error-summary
        >
            <input type="hidden" name="_method" value="POST" data-crud-method />

            <x-lazy::input name="name" label="Full name" placeholder="e.g. Alya Putri" required />

            <x-lazy::input name="email" type="email" label="Email address" placeholder="alya@company.com" required />

            <x-lazy::form.grid cols="2">
                <x-lazy::select
                    id="tpl-sheet-dept"
                    name="department_id"
                    label="Department"
                    placeholder="Select department..."
                    :options="$departments"
                />
                <x-lazy::select
                    id="tpl-sheet-role"
                    name="role"
                    label="Role"
                    :options="$roles"
                    value="Engineer"
                    required
                />
            </x-lazy::form.grid>

            <x-lazy::form.grid cols="2">
                <x-lazy::number-input id="tpl-sheet-salary" name="salary" label="Annual salary" prefix="$" :min="0" :step="1000" :value="65000" required />
                <x-lazy::select
                    id="tpl-sheet-status"
                    name="status"
                    label="Status"
                    :options="$statuses"
                    value="active"
                    required
                />
            </x-lazy::form.grid>

            <x-lazy::date-picker id="tpl-sheet-joined" name="joined_at" label="Joined date" />
        </x-lazy::form>

        <x-slot:footer>
            <div class="flex items-center justify-end gap-2">
                <x-lazy::button type="button" variant="secondary" data-lazy-sheet-close="tpl-sheet-crud-drawer">
                    Cancel
                </x-lazy::button>
                <x-lazy::button type="submit" form="tpl-sheet-crud-form">
                    Save User
                </x-lazy::button>
            </div>
        </x-slot:footer>
    </x-lazy::sheet>
    <x-lazy::sheet
        id="tpl-sheet-crud-view-drawer"
        title="User Details"
        description="Viewing user profile details."
        size="md"
    >
        <dl id="tpl-sheet-crud-view-details" class="divide-y divide-subtle/60"></dl>

        <x-slot:footer>
            <div class="flex items-center justify-end gap-2">
                <x-lazy::button type="button" variant="secondary" data-lazy-sheet-close="tpl-sheet-crud-view-drawer">
                    Close
                </x-lazy::button>
                <x-lazy::button type="button" data-crud-view-edit>
                    Edit User
                </x-lazy::button>
            </div>
        </x-slot:footer>
    </x-lazy::sheet>
@endsection

@push('scripts')
<script>
    (() => {
        const TABLE_ID = 'tpl-sheet-crud-table';
        const SHEET_ID = 'tpl-sheet-crud-drawer';
        const VIEW_SHEET_ID = 'tpl-sheet-crud-view-drawer';
        const FORM_ID = 'tpl-sheet-crud-form';
        const STORE_URL = @js(route('templates.crud.store'));
        const DELETE_URL = @js(route('templates.crud.destroy'));
        const CSRF = document.querySelector('meta[name="csrf-token"]')?.content || '';

        const esc = (v) => String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        const rowsById = new Map();

        const statusBadge = (status) => {
            if (status === 'active') return '<span class="inline-flex items-center rounded-full bg-success/12 px-2 py-0.5 text-[11px] font-medium text-success">Active</span>';
            if (status === 'invited') return '<span class="inline-flex items-center rounded-full bg-warning/15 px-2 py-0.5 text-[11px] font-medium text-warning">Invited</span>';
            return '<span class="inline-flex items-center rounded-full bg-danger/12 px-2 py-0.5 text-[11px] font-medium text-danger">Suspended</span>';
        };

        const cellRenderers = {
            name: (data, type, row) => {
                if (type !== 'display') return data;
                return `<div class="min-w-0">
                    <p class="truncate font-medium text-primary">${esc(data)}</p>
                    <p class="truncate text-xs text-muted">${esc(row.email)}</p>
                </div>`;
            },
            salary: (data, type) => (type === 'display' ? `<span class="font-mono tabular-nums text-primary">$${Number(data || 0).toLocaleString('en-US')}</span>` : data),
            status: (data, type) => (type === 'display' ? statusBadge(data) : data),
            action: (id, type, row) => {
                if (type !== 'display') return '';
                rowsById.set(String(row.id), row);
                const rowId = esc(row.id);
                return `<div data-lazy-dropdown data-position="bottom-end" data-offset="6" class="relative inline-flex items-center justify-center text-left">
                    <button type="button" data-lazy-dropdown-trigger aria-haspopup="menu" aria-expanded="false" aria-label="Actions" class="inline-flex size-8 cursor-pointer items-center justify-center rounded-md text-secondary transition-colors hover:bg-elevated hover:text-primary">
                        <svg class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="5" cy="12" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="19" cy="12" r="2"/></svg>
                    </button>
                    <div role="menu" data-lazy-dropdown-panel class="lazy-dropdown-panel lazy-surface fixed z-60 hidden w-40 overflow-hidden rounded-xl bg-card p-1 text-primary">
                        <button type="button" role="menuitem" data-lazy-dropdown-item data-crud-view="${rowId}" class="flex w-full cursor-pointer items-center gap-2 rounded-lg px-2.5 py-1.5 text-left text-xs font-medium text-primary transition-colors hover:bg-elevated">
                            <svg class="size-3.5 shrink-0 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>
                            <span>View</span>
                        </button>
                        <button type="button" role="menuitem" data-lazy-dropdown-item data-crud-edit="${rowId}" class="flex w-full cursor-pointer items-center gap-2 rounded-lg px-2.5 py-1.5 text-left text-xs font-medium text-primary transition-colors hover:bg-elevated">
                            <svg class="size-3.5 shrink-0 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.376 3.622a1 1 0 0 1 3.002 3.002L7.368 18.635a2 2 0 0 1-.855.506l-2.872.838a.5.5 0 0 1-.62-.62l.838-2.872a2 2 0 0 1 .506-.854z"/></svg>
                            <span>Edit</span>
                        </button>
                        <div role="separator" class="my-1 h-px bg-subtle/60"></div>
                        <button type="button" role="menuitem" data-lazy-dropdown-item data-crud-delete="${rowId}" class="flex w-full cursor-pointer items-center gap-2 rounded-lg px-2.5 py-1.5 text-left text-xs font-medium text-danger transition-colors hover:bg-danger/10">
                            <svg class="size-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                            <span>Delete</span>
                        </button>
                    </div>
                </div>`;
            },
        };

        (window.__lazyDtRenderers ??= {})[TABLE_ID] = cellRenderers;

        const setSheetTitle = (title) => {
            const heading = document.getElementById(SHEET_ID)?.querySelector('h2, h3');
            if (heading) heading.textContent = title;
        };

        const populateForm = (row = null) => {
            const formEl = document.getElementById(FORM_ID);
            if (!formEl) return;
            formEl.reset();

            const methodInput = formEl.querySelector('[data-crud-method]');
            if (row) {
                formEl.setAttribute('action', row.update_url);
                if (methodInput) methodInput.value = 'PUT';
                setSheetTitle(`Edit "${row.name}"`);
            } else {
                formEl.setAttribute('action', STORE_URL);
                if (methodInput) methodInput.value = 'POST';
                setSheetTitle('New User');
            }

            const setField = (name, val) => {
                const el = formEl.querySelector(`[name="${name}"]`);
                if (el) el.value = val ?? '';
            };

            setField('name', row ? row.name : '');
            setField('email', row ? row.email : '');

            window.LazySelect?.get('tpl-sheet-dept')?.setValue(row?.department_id ?? '');
            window.LazySelect?.get('tpl-sheet-role')?.setValue(row?.role ?? 'Engineer');
            window.LazySelect?.get('tpl-sheet-status')?.setValue(row?.status ?? 'active');
            window.LazyNumberInput?.get('tpl-sheet-salary')?.setValue(row ? row.salary : 65000, false);

            const joined = window.LazyDatePicker?.get('tpl-sheet-joined');
            if (row?.joined_at) {
                joined?.setValue(row.joined_at);
            } else {
                joined?.clear();
            }
        };

        window.__tplSheetCrudCreate = () => {
            populateForm(null);
            window.LazySheet?.get(SHEET_ID)?.open();
        };

        const bindDemo = () => {
            const table = window.LazyDataTable?.get(TABLE_ID);
            if (table && table.element.dataset.crudBound !== 'true') {
                table.element.dataset.crudBound = 'true';
                table.render(cellRenderers);

                table.onBulk({
                    delete: async (ids, { clearSelection, reload }) => {
                        const ok = await window.LazyAlert?.danger({
                            title: `Delete ${ids.length} selected user(s)?`,
                            description: 'This action cannot be undone.',
                        });
                        if (!ok) return;

                        const res = await fetch(DELETE_URL, {
                            method: 'DELETE',
                            headers: {
                                'Content-Type': 'application/json',
                                Accept: 'application/json',
                                'X-CSRF-TOKEN': CSRF,
                            },
                            body: JSON.stringify({ ids }),
                        });

                        if (res.ok) {
                            clearSelection();
                            reload();
                            window.LazyToast?.success(`${ids.length} user(s) deleted.`);
                        }
                    },
                });

                let viewingRow = null;
                const openViewSheet = (row) => {
                    viewingRow = row;
                    const list = document.getElementById('tpl-sheet-crud-view-details');
                    if (list) {
                        const rows = [
                            ['Full name', row.name],
                            ['Email address', row.email],
                            ['Department', row.department_name || '—'],
                            ['Role', row.role || 'Member'],
                            ['Status', row.status ? row.status.charAt(0).toUpperCase() + row.status.slice(1) : 'Active'],
                            ['Annual salary', `$${Number(row.salary || 0).toLocaleString('en-US')}`],
                            ['Joined date', row.joined_at || '—'],
                        ];
                        list.innerHTML = rows.map(([label, val]) => `<div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                            <dt class="text-xs font-medium text-muted">${esc(label)}</dt>
                            <dd class="mt-1 text-sm text-primary sm:col-span-2 sm:mt-0">${esc(val)}</dd>
                        </div>`).join('');
                    }
                    window.LazySheet?.get(VIEW_SHEET_ID)?.open();
                };

                document.getElementById(VIEW_SHEET_ID)?.querySelector('[data-crud-view-edit]')?.addEventListener('click', () => {
                    if (!viewingRow) return;
                    const row = viewingRow;
                    window.LazySheet?.get(VIEW_SHEET_ID)?.close();
                    populateForm(row);
                    window.LazySheet?.get(SHEET_ID)?.open();
                });

                table.element.addEventListener('click', async (event) => {
                    const viewBtn = event.target.closest?.('[data-crud-view]');
                    if (viewBtn) {
                        const row = rowsById.get(viewBtn.getAttribute('data-crud-view'));
                        if (row) openViewSheet(row);
                        return;
                    }

                    const editBtn = event.target.closest?.('[data-crud-edit]');
                    if (editBtn) {
                        const row = rowsById.get(editBtn.getAttribute('data-crud-edit'));
                        if (row) {
                            populateForm(row);
                            window.LazySheet?.get(SHEET_ID)?.open();
                        }
                        return;
                    }

                    const deleteBtn = event.target.closest?.('[data-crud-delete]');
                    if (deleteBtn) {
                        const row = rowsById.get(deleteBtn.getAttribute('data-crud-delete'));
                        if (!row) return;

                        const ok = await window.LazyAlert?.danger({
                            title: `Delete "${row.name}"?`,
                            description: 'This action cannot be undone.',
                        });
                        if (!ok) return;

                        const res = await fetch(DELETE_URL, {
                            method: 'DELETE',
                            headers: {
                                'Content-Type': 'application/json',
                                Accept: 'application/json',
                                'X-CSRF-TOKEN': CSRF,
                            },
                            body: JSON.stringify({ ids: [row.id] }),
                        });

                        if (res.ok) {
                            table.reload();
                            window.LazyToast?.success(`Deleted "${row.name}".`);
                        }
                    }
                });
            }

            const form = window.LazyForm?.get(FORM_ID);
            if (form && form.element.dataset.crudBound !== 'true') {
                form.element.dataset.crudBound = 'true';
                form.on('after-submit', (detail) => {
                    if (detail.status === 'success') {
                        window.LazySheet?.get(SHEET_ID)?.close();
                        window.LazyDataTable?.get(TABLE_ID)?.reload();
                        window.LazyToast?.success(detail.response?.message || 'Saved.');
                    } else {
                        window.LazyToast?.error(detail.error || 'Please check the form fields.');
                    }
                });
            }
        };

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', bindDemo, { once: true });
        } else {
            bindDemo();
        }
        document.addEventListener('livewire:navigated', bindDemo);
    })();
</script>
@endpush
