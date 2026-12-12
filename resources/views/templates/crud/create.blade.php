@extends('templates.layouts.app')

@section('title', 'Create user')

@section('content')
    <x-lazy::layout.container size="lg" class="space-y-6 pb-10">
        <header>
            <x-lazy::breadcrumb class="mb-3">
                <x-lazy::breadcrumb.item :href="route('templates.crud.index')" navigate>Users</x-lazy::breadcrumb.item>
                <x-lazy::breadcrumb.item active>New user</x-lazy::breadcrumb.item>
            </x-lazy::breadcrumb>
            <h1 class="text-2xl font-medium tracking-[-0.015em] text-primary">Create user</h1>
            <p class="mt-1 text-sm text-secondary">Add a member to the workspace directory with role and salary</p>
        </header>

        <x-lazy::card>
            <x-lazy::form
                :action="route('templates.crud.store')"
                method="POST"
                ajax
                toast="each"
                novalidate
                disable-on-submit
            >
                @include('templates.crud._form', ['user' => null])

                <x-lazy::form.actions divided>
                    <x-lazy::button type="submit" name="intent" value="stay" variant="ghost">
                        Save &amp; stay
                    </x-lazy::button>
                    <x-lazy::button type="submit" name="intent" value="exit">
                        Create user
                    </x-lazy::button>
                </x-lazy::form.actions>
            </x-lazy::form>
        </x-lazy::card>
    </x-lazy::layout.container>
@endsection
