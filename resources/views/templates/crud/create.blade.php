@extends('templates.layouts.app')

@section('title', 'Create User')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-semibold tracking-tight text-primary">Create User</h1>
                <p class="mt-1 text-sm text-muted">Fill in the details below to create a new user.</p>
            </div>

            <x-lazy::button variant="secondary" :href="route('templates.crud.index')" wire:navigate>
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
                @include('templates.crud._form', ['user' => null])

                <x-lazy::form.actions divided>
                    <x-lazy::button variant="secondary" :href="route('templates.crud.index')" wire:navigate>
                        Cancel
                    </x-lazy::button>
                    <x-lazy::button type="submit" name="intent" value="stay" variant="outline">
                        Save &amp; Create Another
                    </x-lazy::button>
                    <x-lazy::button type="submit" name="intent" value="exit">
                        Create User
                    </x-lazy::button>
                </x-lazy::form.actions>
            </x-lazy::form>
        </x-lazy::card>
    </div>
@endsection
