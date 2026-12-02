@php
$usageCode = <<<'BLADE'
<div class="grid gap-4 sm:grid-cols-2">
    <x-lazy::textarea
        name="bio"
        label="Bio"
        label-trailing="Optional"
        placeholder="Write a short introduction about your role..."
        hint="Visible on your public workspace profile."
    />

    <x-lazy::textarea
        variant="filled"
        label="Internal notes"
        placeholder="Add context for reviewers..."
        hint="Filled variant without outer border."
    />
</div>
BLADE;

$featuresCode = <<<'BLADE'
<div class="grid gap-4 sm:grid-cols-2">
    <x-lazy::textarea
        label="Release summary (Auto-resize)"
        resize="auto"
        rows="2"
        maxlength="280"
        show-count
        placeholder="Type multiple lines to see the height grow automatically..."
    />

    <x-lazy::textarea
        label="Prompt template"
        clearable
        copyable
        value="Summarize deployment logs and highlight failing health checks."
    />
</div>
BLADE;

$composerCode = <<<'BLADE'
<x-lazy::textarea
    label="Leave a comment"
    resize="auto"
    rows="2"
    placeholder="Share feedback or mention a teammate..."
>
    <x-slot:actions>
        <span class="text-xs text-muted">Markdown supported</span>
        <x-lazy::button size="xs">Post Comment</x-lazy::button>
    </x-slot:actions>
</x-lazy::textarea>
BLADE;

$statesCode = <<<'BLADE'
<div class="grid gap-4 sm:grid-cols-2">
    <x-lazy::textarea
        label="Rejection reason"
        value="Missing environment variables."
        error="Please provide at least 20 characters explaining the root cause."
    />

    <x-lazy::textarea
        label="Disabled"
        value="Archived deployment logs cannot be edited."
        disabled
    />
</div>
BLADE;
@endphp

<div class="mb-10 space-y-8">
    <x-docs.preview
        title="Usage & Variants"
        description="Supports label, labelTrailing, hint, and outline or filled variants that adapt to the surface style."
        :code="$usageCode"
    >
        <div class="grid w-full gap-4 sm:grid-cols-2">
            <x-lazy::textarea
                name="preview_bio"
                label="Bio"
                label-trailing="Optional"
                placeholder="Write a short introduction about your role..."
                hint="Visible on your public workspace profile."
            />

            <x-lazy::textarea
                variant="filled"
                label="Internal notes"
                placeholder="Add context for reviewers..."
                hint="Filled variant without outer border."
            />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Auto-Resize, Counter, Clear & Copy"
        description="Use resize='auto', show-count, clearable, and copyable to fit your form or prompt needs."
        :code="$featuresCode"
    >
        <div class="grid w-full gap-4 sm:grid-cols-2">
            <x-lazy::textarea
                label="Release summary (Auto-resize)"
                resize="auto"
                rows="2"
                maxlength="280"
                show-count
                placeholder="Type multiple lines to see the height grow automatically..."
            />

            <x-lazy::textarea
                label="Prompt template"
                clearable
                copyable
                value="Summarize deployment logs and highlight failing health checks."
            />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Composer with Actions Slot"
        description="Embed a toolbar or action buttons at the bottom inside the textarea container."
        :code="$composerCode"
    >
        <div class="w-full">
            <x-lazy::textarea
                label="Leave a comment"
                resize="auto"
                rows="2"
                placeholder="Share feedback or mention a teammate..."
            >
                <x-slot:actions>
                    <span class="text-xs text-muted">Markdown supported</span>
                    <x-lazy::button size="xs">Post Comment</x-lazy::button>
                </x-slot:actions>
            </x-lazy::textarea>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Validation & States"
        description="Consistently supports error/invalid and disabled states."
        :code="$statesCode"
    >
        <div class="grid w-full gap-4 sm:grid-cols-2">
            <x-lazy::textarea
                label="Rejection reason"
                value="Missing environment variables."
                error="Please provide at least 20 characters explaining the root cause."
            />

            <x-lazy::textarea
                label="Disabled"
                value="Archived deployment logs cannot be edited."
                disabled
            />
        </div>
    </x-docs.preview>
</div>
