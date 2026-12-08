@extends('templates.layouts.app')

@section('title', $user->name . ' · CRUD (Page) — LazyUI Templates')

@section('breadcrumb')
    <x-lazy::breadcrumb>
        <x-lazy::breadcrumb.item href="{{ route('docs.index') }}">Docs</x-lazy::breadcrumb.item>
        <x-lazy::breadcrumb.item href="{{ route('templates.crud.page.index') }}" :navigate="true">CRUD (Page)</x-lazy::breadcrumb.item>
        <x-lazy::breadcrumb.item current>Details</x-lazy::breadcrumb.item>
    </x-lazy::breadcrumb>
@endsection

@section('content')
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <div class="mb-2 flex items-center gap-2 text-xs text-muted">
                    <a href="{{ route('templates.crud.page.index') }}" wire:navigate class="hover:text-primary">Users</a>
                    <span>/</span>
                    <span>{{ $user->name }}</span>
                </div>
                <h1 class="text-xl font-semibold tracking-tight text-primary">{{ $user->name }}</h1>
                <p class="mt-1 text-sm text-muted">{{ $user->email }}</p>
            </div>

            <div class="flex items-center gap-2">
                <x-lazy::button variant="secondary" :href="route('templates.crud.page.index')" wire:navigate>
                    Back to List
                </x-lazy::button>
                <x-lazy::button :href="route('templates.crud.page.edit', $user->id)" wire:navigate>
                    Edit User
                </x-lazy::button>
            </div>
        </div>

        <x-lazy::card>
            <dl class="divide-y divide-subtle/60">
                <div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-medium text-muted">Full name</dt>
                    <dd class="mt-1 text-sm text-primary sm:col-span-2 sm:mt-0">{{ $user->name }}</dd>
                </div>
                <div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-medium text-muted">Email address</dt>
                    <dd class="mt-1 text-sm text-primary sm:col-span-2 sm:mt-0">{{ $user->email }}</dd>
                </div>
                <div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-medium text-muted">Department</dt>
                    <dd class="mt-1 text-sm text-primary sm:col-span-2 sm:mt-0">{{ $user->department?->name ?? '—' }}</dd>
                </div>
                <div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-medium text-muted">Role</dt>
                    <dd class="mt-1 text-sm text-primary sm:col-span-2 sm:mt-0">{{ $user->role ?? 'Member' }}</dd>
                </div>
                <div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-medium text-muted">Status</dt>
                    <dd class="mt-1 text-sm text-primary sm:col-span-2 sm:mt-0">{{ ucfirst($user->status ?? 'active') }}</dd>
                </div>
                <div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-medium text-muted">Annual salary</dt>
                    <dd class="mt-1 text-sm text-primary sm:col-span-2 sm:mt-0">${{ number_format((int) ($user->salary ?? 0)) }}</dd>
                </div>
                <div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-medium text-muted">Joined date</dt>
                    <dd class="mt-1 text-sm text-primary sm:col-span-2 sm:mt-0">{{ $user->joined_at?->format('Y-m-d') ?? '—' }}</dd>
                </div>
            </dl>
        </x-lazy::card>
    </div>
@endsection
