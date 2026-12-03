<x-lazy::dropdown position="bottom-end" width="w-40">
    <x-slot:trigger>
        <button
            type="button"
            aria-label="Actions for {{ $user->name }}"
            class="inline-flex size-7 cursor-pointer items-center justify-center rounded-lg text-muted transition-colors hover:bg-elevated hover:text-primary"
        >
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <circle cx="5" cy="12" r="1" />
                <circle cx="12" cy="12" r="1" />
                <circle cx="19" cy="12" r="1" />
            </svg>
        </button>
    </x-slot:trigger>

    <x-lazy::dropdown.item data-dt-row-action="view" data-dt-row-id="{{ $user->id }}" data-dt-row-name="{{ $user->name }}">
        View details
    </x-lazy::dropdown.item>
    <x-lazy::dropdown.item data-dt-row-action="edit" data-dt-row-id="{{ $user->id }}" data-dt-row-name="{{ $user->name }}">
        Edit user
    </x-lazy::dropdown.item>
    <x-lazy::dropdown.separator />
    <x-lazy::dropdown.item variant="danger" data-dt-row-action="delete" data-dt-row-id="{{ $user->id }}" data-dt-row-name="{{ $user->name }}">
        Delete
    </x-lazy::dropdown.item>
</x-lazy::dropdown>
