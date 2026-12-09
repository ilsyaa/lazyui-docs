@extends('templates.layouts.app')

@section('title', 'User Details')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-semibold tracking-tight text-primary">User Details</h1>
                <p class="mt-1 text-sm text-muted">Viewing record details for this user.</p>
            </div>

            <div class="flex items-center gap-2">
                <x-lazy::button variant="secondary" :href="route('templates.crud.index')" wire:navigate>
                    Back to Users
                </x-lazy::button>
                <x-lazy::button :href="route('templates.crud.edit', $user)" wire:navigate>
                    Edit User
                </x-lazy::button>
            </div>
        </div>

        <x-lazy::card>
            <dl class="divide-y divide-subtle/60">
                <div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-medium text-muted">Name</dt>
                    <dd class="mt-1 text-sm text-primary sm:col-span-2 sm:mt-0">{{ $user->name ?? '—' }}</dd>
                </div>
                <div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-medium text-muted">Email</dt>
                    <dd class="mt-1 text-sm text-primary sm:col-span-2 sm:mt-0">{{ $user->email ?? '—' }}</dd>
                </div>
                <div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-medium text-muted">Role</dt>
                    <dd class="mt-1 text-sm text-primary sm:col-span-2 sm:mt-0">{{ $user->role ?? '—' }}</dd>
                </div>
                <div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-medium text-muted">Status</dt>
                    <dd class="mt-1 text-sm text-primary sm:col-span-2 sm:mt-0">{{ $user->status ?? '—' }}</dd>
                </div>
                <div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-medium text-muted">Salary</dt>
                    <dd class="mt-1 text-sm text-primary sm:col-span-2 sm:mt-0">{{ $user->salary ?? '—' }}</dd>
                </div>
            </dl>
        </x-lazy::card>
    </div>
@endsection
