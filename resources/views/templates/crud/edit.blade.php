@extends('templates.layouts.app')

@section('title', 'Edit user')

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
                <x-lazy::breadcrumb.item :href="route('templates.crud.show', $user)" navigate>{{ $recordCode }}</x-lazy::breadcrumb.item>
                <x-lazy::breadcrumb.item active>Edit</x-lazy::breadcrumb.item>
            </x-lazy::breadcrumb>

            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-medium tracking-[-0.015em] text-primary">Edit user</h1>
                    <p class="mt-1 text-sm text-secondary">Update profile identity, workspace role, and yearly compensation</p>
                </div>

                <div class="flex items-center gap-2.5">
                    <span class="font-mono text-xs tabular-nums text-muted">{{ $recordCode }}</span>
                    <x-lazy::badge :variant="$statusVariant" size="xs" dot>
                        {{ ucfirst($user->status ?? 'active') }}
                    </x-lazy::badge>
                </div>
            </div>
        </header>

        <x-lazy::card>
            <x-lazy::form
                :action="route('templates.crud.update', $user)"
                method="PUT"
                ajax
                toast="each"
                novalidate
                disable-on-submit
            >
                @include('templates.crud._form', ['user' => $user])

                <x-lazy::form.actions divided>
                    <x-lazy::button type="submit" name="intent" value="stay" variant="ghost">
                        Save &amp; stay
                    </x-lazy::button>
                    <x-lazy::button type="submit" name="intent" value="exit">
                        Save changes
                    </x-lazy::button>
                </x-lazy::form.actions>
            </x-lazy::form>
        </x-lazy::card>
    </x-lazy::layout.container>
@endsection
