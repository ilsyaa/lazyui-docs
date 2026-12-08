@extends('templates.layouts.app')

@section('title', 'Edit ' . $user->name . ' · CRUD (Page) — LazyUI Templates')

@section('breadcrumb')
    <x-lazy::breadcrumb>
        <x-lazy::breadcrumb.item href="{{ route('docs.index') }}">Docs</x-lazy::breadcrumb.item>
        <x-lazy::breadcrumb.item href="{{ route('templates.crud.page.index') }}" :navigate="true">CRUD (Page)</x-lazy::breadcrumb.item>
        <x-lazy::breadcrumb.item current>Edit</x-lazy::breadcrumb.item>
    </x-lazy::breadcrumb>
@endsection

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-semibold tracking-tight text-primary">Edit {{ $user->name }}</h1>
                <p class="mt-1 text-sm text-muted">{{ $user->email }} · Update user details below and save.</p>
            </div>

            <x-lazy::button size="sm" variant="secondary" :href="route('templates.crud.page.index')" wire:navigate>
                Back to Users
            </x-lazy::button>
        </div>

        <x-lazy::card>
            <x-lazy::form
                :action="route('templates.crud.update', $user->id)"
                method="PUT"
                disable-on-submit
                error-summary
            >
                @include('templates.crud.page._form', ['user' => $user])

                <x-lazy::form.actions divided>
                    <x-lazy::button variant="secondary" :href="route('templates.crud.page.index')" wire:navigate>
                        Cancel
                    </x-lazy::button>
                    <x-lazy::button type="submit" name="intent" value="stay" variant="outline">
                        Save &amp; Stay
                    </x-lazy::button>
                    <x-lazy::button type="submit" name="intent" value="exit">
                        Update User
                    </x-lazy::button>
                </x-lazy::form.actions>
            </x-lazy::form>
        </x-lazy::card>

        <x-lazy::card>
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-sm font-medium text-primary">Delete this user</h2>
                    <p class="mt-0.5 text-xs text-muted">Uses <code class="font-mono text-primary">&lt;x-lazy::form confirm&gt;</code> with <code class="font-mono text-primary">LazyAlert</code> confirmation.</p>
                </div>

                <x-lazy::form
                    :action="route('templates.crud.destroy')"
                    method="DELETE"
                    confirm="Delete {{ $user->name }}? This action cannot be undone."
                    confirm-title="Delete User?"
                >
                    <input type="hidden" name="ids[]" value="{{ $user->id }}" />
                    <x-lazy::button type="submit" size="sm" variant="danger">
                        Delete User
                    </x-lazy::button>
                </x-lazy::form>
            </div>
        </x-lazy::card>
    </div>
@endsection
