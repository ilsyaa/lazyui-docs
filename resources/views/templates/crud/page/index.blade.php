@extends('templates.layouts.app')

@section('title', 'Users · CRUD (Page) — LazyUI Templates')

@section('breadcrumb')
    <x-lazy::breadcrumb>
        <x-lazy::breadcrumb.item href="{{ route('docs.index') }}">Docs</x-lazy::breadcrumb.item>
        <x-lazy::breadcrumb.item>CRUD</x-lazy::breadcrumb.item>
        <x-lazy::breadcrumb.item current>Page Mode</x-lazy::breadcrumb.item>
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
                    <x-lazy::badge size="xs" variant="success">CRUD (Page)</x-lazy::badge>
                </div>
                <p class="mt-1 text-sm text-muted">1,500 seeded users with dedicated <code class="font-mono text-primary">create</code> &amp; <code class="font-mono text-primary">edit</code> views using <code class="font-mono text-primary">wire:navigate</code>.</p>
            </div>

            <x-lazy::button size="sm" variant="secondary" square aria-label="Add User" title="Add User" :href="route('templates.crud.page.create')" wire:navigate>
                <x-slot:icon>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 5v14M5 12h14" />
                    </svg>
                </x-slot:icon>
            </x-lazy::button>
        </div>

        <x-lazy::datatable
            id="tpl-page-crud-table"
            :src="route('templates.crud.page.index')"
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
@endsection

@push('scripts')
<script>
    (() => {
        const TABLE_ID = 'tpl-page-crud-table';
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
                        <a href="${esc(row.show_url)}" wire:navigate role="menuitem" data-lazy-dropdown-item class="flex w-full items-center gap-2 rounded-lg px-2.5 py-1.5 text-left text-xs font-medium text-primary transition-colors hover:bg-elevated">
                            <svg class="size-3.5 shrink-0 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>
                            <span>View</span>
                        </a>
                        <a href="${esc(row.edit_url)}" wire:navigate role="menuitem" data-lazy-dropdown-item class="flex w-full items-center gap-2 rounded-lg px-2.5 py-1.5 text-left text-xs font-medium text-primary transition-colors hover:bg-elevated">
                            <svg class="size-3.5 shrink-0 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.376 3.622a1 1 0 0 1 3.002 3.002L7.368 18.635a2 2 0 0 1-.855.506l-2.872.838a.5.5 0 0 1-.62-.62l.838-2.872a2 2 0 0 1 .506-.854z"/></svg>
                            <span>Edit</span>
                        </a>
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

        const bindDemo = () => {
            const table = window.LazyDataTable?.get(TABLE_ID);
            if (!table || table.element.dataset.crudBound === 'true') return;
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

            table.element.addEventListener('click', async (event) => {
                const deleteBtn = event.target.closest?.('[data-crud-delete]');
                if (!deleteBtn) return;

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
            });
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
