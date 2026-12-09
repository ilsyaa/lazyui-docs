@extends('templates.layouts.app')

@section('title', 'Edit User')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-semibold tracking-tight text-primary">Edit User</h1>
                <p class="mt-1 text-sm text-muted">Update the details for this user.</p>
            </div>

            <x-lazy::button variant="secondary" :href="route('templates.crud.index')" wire:navigate>
                Back to Users
            </x-lazy::button>
        </div>

        <x-lazy::card>
            <x-lazy::form
                :action="route('templates.crud.update', $user)"
                method="PUT"
                disable-on-submit
                error-summary
            >
                @include('templates.crud._form', ['user' => $user])

                <x-lazy::form.actions divided>
                    <x-lazy::button variant="secondary" :href="route('templates.crud.index')" wire:navigate>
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
    </div>
@endsection
