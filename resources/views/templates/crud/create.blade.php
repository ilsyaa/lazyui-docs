@extends('templates.layouts.app')

@section('title', 'Create User')

@section('content')
    <x-lazy::layout.container size="sm" class="space-y-6">
        <div class="border-b border-subtle/60 pb-5">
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

            <h1 class="text-xl font-semibold tracking-tight text-primary">Create User</h1>
            <p class="mt-1 text-sm text-muted">Fill in the details below to create a new user.</p>
        </div>

        <x-lazy::form
            :action="route('templates.crud.store')"
            method="POST"
            disable-on-submit
            error-summary
            spacing="lg"
        >
            @include('templates.crud._form', ['user' => null])

            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-subtle/60 pt-5">
                <x-lazy::button size="sm" variant="ghost" :href="route('templates.crud.index')" wire:navigate>
                    Cancel
                </x-lazy::button>

                <div class="flex flex-wrap items-center gap-2">
                    <x-lazy::button size="sm" type="submit" name="intent" value="stay" variant="secondary">
                        Save &amp; Create Another
                    </x-lazy::button>
                    <x-lazy::button size="sm" type="submit" name="intent" value="exit">
                        Create User
                    </x-lazy::button>
                </div>
            </div>
        </x-lazy::form>
    </x-lazy::layout.container>
@endsection
