@extends('templates.layouts.app')

@section('title', 'User Details')

@section('content')
    <x-lazy::layout.container size="sm" class="space-y-6">
        <div class="flex flex-wrap items-end justify-between gap-4 border-b border-subtle/60 pb-5">
            <div>
                <a
                    href="{{ route('templates.crud.index') }}"
                    wire:navigate
                    class="mb-3 inline-flex items-center gap-1.5 text-xs font-medium text-muted transition-colors hover:text-primary"
                >
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m15 18-6-6 6-6" />
                    </svg>
                    Back to Users
                </a>

                <h1 class="text-xl font-semibold tracking-tight text-primary">User Details</h1>
                <p class="mt-1 text-sm text-muted">Viewing record details for this user.</p>
            </div>

            <x-lazy::button size="sm" :href="route('templates.crud.edit', $user)" wire:navigate>
                Edit User
            </x-lazy::button>
        </div>

        <dl class="divide-y divide-subtle/60">
            <div class="py-3.5 sm:grid sm:grid-cols-3 sm:gap-4">
                <dt class="text-sm font-medium text-muted">Name</dt>
                <dd class="mt-1 text-sm text-primary sm:col-span-2 sm:mt-0">{{ $user->name ?? '—' }}</dd>
            </div>
            <div class="py-3.5 sm:grid sm:grid-cols-3 sm:gap-4">
                <dt class="text-sm font-medium text-muted">Email</dt>
                <dd class="mt-1 text-sm text-primary sm:col-span-2 sm:mt-0">{{ $user->email ?? '—' }}</dd>
            </div>
            <div class="py-3.5 sm:grid sm:grid-cols-3 sm:gap-4">
                <dt class="text-sm font-medium text-muted">Role</dt>
                <dd class="mt-1 text-sm text-primary sm:col-span-2 sm:mt-0">{{ $user->role ?? '—' }}</dd>
            </div>
            <div class="py-3.5 sm:grid sm:grid-cols-3 sm:gap-4">
                <dt class="text-sm font-medium text-muted">Status</dt>
                <dd class="mt-1 text-sm text-primary sm:col-span-2 sm:mt-0">{{ $user->status ?? '—' }}</dd>
            </div>
            <div class="py-3.5 sm:grid sm:grid-cols-3 sm:gap-4">
                <dt class="text-sm font-medium text-muted">Salary</dt>
                <dd class="mt-1 text-sm text-primary sm:col-span-2 sm:mt-0">{{ $user->salary ?? '—' }}</dd>
            </div>
        </dl>
    </x-lazy::layout.container>
@endsection
