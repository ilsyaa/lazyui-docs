@extends('templates.layouts.app')

@section('title', 'Create User · CRUD (Page) — LazyUI Templates')

@section('breadcrumb')
    <x-lazy::breadcrumb>
        <x-lazy::breadcrumb.item href="{{ route('docs.index') }}">Docs</x-lazy::breadcrumb.item>
        <x-lazy::breadcrumb.item href="{{ route('templates.crud.page.index') }}" :navigate="true">CRUD (Page)</x-lazy::breadcrumb.item>
        <x-lazy::breadcrumb.item current>Create</x-lazy::breadcrumb.item>
    </x-lazy::breadcrumb>
@endsection

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-semibold tracking-tight text-primary">Create User</h1>
                <p class="mt-1 text-sm text-muted">Standard multi-page form with Save &amp; Stay or Save &amp; Exit intents.</p>
            </div>

            <x-lazy::button size="sm" variant="secondary" :href="route('templates.crud.page.index')" wire:navigate>
                Back to Users
            </x-lazy::button>
        </div>

        <x-lazy::card>
            <x-lazy::form
                :action="route('templates.crud.store')"
                method="POST"
                disable-on-submit
                error-summary
            >
                @include('templates.crud.page._form', ['user' => null])

                <x-lazy::form.actions divided>
                    <x-lazy::button variant="secondary" :href="route('templates.crud.page.index')" wire:navigate>
                        Cancel
                    </x-lazy::button>
                    <x-lazy::button type="submit" name="intent" value="stay" variant="outline">
                        Save &amp; Stay
                    </x-lazy::button>
                    <x-lazy::button type="submit" name="intent" value="exit">
                        Create User
                    </x-lazy::button>
                </x-lazy::form.actions>
            </x-lazy::form>
        </x-lazy::card>
    </div>
@endsection
