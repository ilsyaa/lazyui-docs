@extends('templates.layouts.app')

@section('title', 'User details')

@section('content')
    @php
        $recordCode = '#'.str_pad((string) $user->id, 4, '0', STR_PAD_LEFT);
        $statusVariant = match ($user->status) {
            'active' => 'success',
            'pending' => 'warning',
            'inactive' => 'danger',
            default => 'default',
        };
    @endphp

    <x-lazy::layout.container size="lg" class="space-y-6 pb-10">
        <header class="space-y-3">
            <x-lazy::breadcrumb>
                <x-lazy::breadcrumb.item :href="route('templates.crud.index')" navigate>Users</x-lazy::breadcrumb.item>
                <x-lazy::breadcrumb.item active>{{ $recordCode }}</x-lazy::breadcrumb.item>
            </x-lazy::breadcrumb>

            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-medium tracking-[-0.015em] text-primary">User details</h1>
                    <p class="mt-1 text-sm text-secondary">Read-only overview of this member record</p>
                </div>

                <div class="flex items-center gap-2.5">
                    <span class="font-mono text-xs tabular-nums text-muted">{{ $recordCode }}</span>
                    <x-lazy::badge :variant="$statusVariant" size="xs" dot>
                        {{ ucfirst($user->status ?? 'active') }}
                    </x-lazy::badge>
                </div>
            </div>
        </header>

        <x-lazy::card class="space-y-5">
            <x-lazy::form.section
                title="Profile"
                description="Name and email displayed across the directory and audit logs."
                aside
                divided
            >
                <dl class="divide-y divide-subtle/50">
                    <div class="py-3 first:pt-0 last:pb-0 sm:grid sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm text-muted">Full name</dt>
                        <dd class="mt-1 text-sm text-primary sm:col-span-2 sm:mt-0">{{ $user->name ?? '—' }}</dd>
                    </div>
                    <div class="py-3 last:pb-0 sm:grid sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm text-muted">Email address</dt>
                        <dd class="mt-1 text-sm text-primary sm:col-span-2 sm:mt-0">{{ $user->email ?? '—' }}</dd>
                    </div>
                </dl>
            </x-lazy::form.section>

            <x-lazy::form.section
                title="Role & compensation"
                description="Access level, account state, and yearly base salary in USD."
                aside
            >
                <dl class="divide-y divide-subtle/50">
                    <div class="py-3 first:pt-0 sm:grid sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm text-muted">Role</dt>
                        <dd class="mt-1 text-sm text-primary sm:col-span-2 sm:mt-0">{{ $user->role ?? '—' }}</dd>
                    </div>
                    <div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm text-muted">Status</dt>
                        <dd class="mt-1 sm:col-span-2 sm:mt-0">
                            <x-lazy::badge :variant="$statusVariant" size="sm" dot>
                                {{ ucfirst($user->status ?? 'active') }}
                            </x-lazy::badge>
                        </dd>
                    </div>
                    <div class="py-3 last:pb-0 sm:grid sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm text-muted">Annual salary</dt>
                        <dd class="mt-1 font-mono text-sm tabular-nums text-primary sm:col-span-2 sm:mt-0">${{ number_format((int) ($user->salary ?? 0)) }}/yr</dd>
                    </div>
                </dl>
            </x-lazy::form.section>

            <x-lazy::form.actions divided>
                <x-lazy::button :href="route('templates.crud.index')" variant="ghost" wire:navigate>
                    Back to users
                </x-lazy::button>
                <x-lazy::button :href="route('templates.crud.edit', $user)" wire:navigate>
                    Edit user
                </x-lazy::button>
            </x-lazy::form.actions>
        </x-lazy::card>
    </x-lazy::layout.container>
@endsection
