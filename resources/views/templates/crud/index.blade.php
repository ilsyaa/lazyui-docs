@extends('templates.layouts.app')

@section('title', 'Users')

@section('content')
    <x-lazy::layout.container size="wide" class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-semibold tracking-tight text-primary">Users</h1>
                <p class="mt-1 text-sm text-muted">Browse, create, edit, and manage users.</p>
            </div>

            <x-lazy::button size="sm" variant="secondary" square aria-label="Add User" title="Add User" :href="route('templates.crud.create')" wire:navigate>
                <x-slot:icon>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 5v14M5 12h14" />
                    </svg>
                </x-slot:icon>
            </x-lazy::button>
        </div>

        <x-lazy::datatable
            id="users-table"
            :src="route('templates.crud.index')"
            :server-side="true"
        >
            <x-slot:header>
                <x-lazy::datatable.search placeholder="Search users..." class="w-full sm:w-64" />

                <div class="flex items-center gap-2">
                    <x-lazy::datatable.column-toggle />
                </div>
            </x-slot:header>

            <x-slot:columns>
                <x-lazy::datatable.column data="name" label="Name" />
                <x-lazy::datatable.column data="email" label="Email" />
                <x-lazy::datatable.column data="role" label="Role" />
                <x-lazy::datatable.column data="status" label="Status" />
                <x-lazy::datatable.column data="salary" label="Salary" />
                <x-lazy::datatable.column label="Action" align="center" :orderable="false" :searchable="false" :hideable="false">
                    <x-lazy::dropdown position="bottom-end" width="w-40">
                        <x-lazy::dropdown.item :href="route('templates.crud.show', ':row.id')" :navigate="true">
                            <x-slot:icon>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>
                            </x-slot:icon>
                            View
                        </x-lazy::dropdown.item>

                        <x-lazy::dropdown.item :href="route('templates.crud.edit', ':row.id')" :navigate="true">
                            <x-slot:icon>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.376 3.622a1 1 0 0 1 3.002 3.002L7.368 18.635a2 2 0 0 1-.855.506l-2.872.838a.5.5 0 0 1-.62-.62l.838-2.872a2 2 0 0 1 .506-.854z"/></svg>
                            </x-slot:icon>
                            Edit
                        </x-lazy::dropdown.item>

                        <x-lazy::dropdown.separator />

                        <x-lazy::dropdown.item
                            variant="danger"
                            data-dt-delete="{row.id}"
                            data-dt-url="{{ route('templates.crud.destroy') }}"
                            data-dt-confirm="Delete {row.name}?"
                        >
                            <x-slot:icon>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                            </x-slot:icon>
                            Delete
                        </x-lazy::dropdown.item>
                    </x-lazy::dropdown>
                </x-lazy::datatable.column>
            </x-slot:columns>

            <x-slot:bulk>
                <x-lazy::button
                    size="xs"
                    variant="danger"
                    square
                    aria-label="Delete Selected"
                    title="Delete Selected"
                    data-dt-delete="{bulk.ids}"
                    data-dt-url="{{ route('templates.crud.destroy') }}"
                    data-dt-confirm="Delete {bulk.count} selected users?"
                >
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 6h18" />
                            <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                            <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                        </svg>
                    </x-slot:icon>
                </x-lazy::button>
            </x-slot:bulk>

            <x-slot:footer>
                <div class="flex items-center gap-3">
                    <x-lazy::datatable.length />
                    <x-lazy::datatable.info />
                </div>

                <x-lazy::datatable.pagination />
            </x-slot:footer>
        </x-lazy::datatable>
    </x-lazy::layout.container>
@endsection
