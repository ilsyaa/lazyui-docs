@php
$basicCode = <<<'BLADE'
<div class="grid gap-4 sm:grid-cols-2">
    <x-lazy::number-input
        name="seats"
        label="Team seats"
        :value="5"
        :min="1"
        :max="50"
        hint="Hold − or + to step continuously."
    />

    <x-lazy::number-input
        name="discount"
        label="Discount step (5%)"
        :value="15"
        :min="0"
        :max="100"
        :step="5"
        suffix="%"
        wheel
        hint="Scroll wheel enabled when focused."
    />
</div>
BLADE;

$controlsCode = <<<'BLADE'
<div class="grid gap-4 sm:grid-cols-3">
    <x-lazy::number-input label="Split (Default)" :value="10" controls="split" />
    <x-lazy::number-input label="Stacked" :value="24" controls="stacked" />
    <x-lazy::number-input label="None (Keyboard only)" :value="100" controls="none" suffix="px" />
</div>
BLADE;

$precisionCode = <<<'BLADE'
<div class="grid gap-4 sm:grid-cols-2">
    <x-lazy::number-input
        label="Unit price"
        :value="19.99"
        :min="0"
        :step="0.25"
        :precision="2"
        prefix="$"
        controls="stacked"
    />

    <x-lazy::number-input
        label="Package weight"
        :value="1.5"
        :min="0.1"
        :max="25"
        :step="0.1"
        :precision="1"
        suffix="kg"
    />
</div>
BLADE;

$sizesCode = <<<'BLADE'
<div class="grid gap-4 sm:grid-cols-2">
    <x-lazy::number-input label="Small (sm)" size="sm" :value="3" />
    <x-lazy::number-input label="Filled variant" variant="filled" :value="12" />
    <x-lazy::number-input label="Invalid state" :value="999" :max="100" error="Must not exceed 100." />
    <x-lazy::number-input label="Disabled" :value="8" disabled />
</div>
BLADE;

$jsApiCode = <<<'BLADE'
<x-lazy::number-input id="seat-count" label="Interactive seats" :value="4" :min="1" :max="20" />

<script>
    const qty = LazyNumberInput.get('seat-count');
    qty?.on('change', ({ value }) => console.log('Changed:', value));
    qty?.setValue(8);
</script>
BLADE;
@endphp

<div class="space-y-8">
    <x-docs.preview
        title="Basic Usage & Bounds"
        description="Numeric stepper with automatic min/max button disabling, hold-to-repeat, keyboard shortcuts (Arrow/Shift+Arrow/PageUp/Home/End), and optional wheel stepping."
        :code="$basicCode"
    >
        <div class="grid w-full gap-4 sm:grid-cols-2">
            <x-lazy::number-input
                name="demo_seats"
                label="Team seats"
                :value="5"
                :min="1"
                :max="50"
                hint="Hold − or + to step continuously."
            />

            <x-lazy::number-input
                name="demo_discount"
                label="Discount step (5%)"
                :value="15"
                :min="0"
                :max="100"
                :step="5"
                suffix="%"
                wheel
                hint="Scroll wheel enabled when focused."
            />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Controls Layouts (split, stacked, none)"
        description="Choose split (−/+ on sides), stacked (compact up/down arrows on the right), or none for keyboard-only numeric entry."
        :code="$controlsCode"
    >
        <div class="grid w-full gap-4 sm:grid-cols-3">
            <x-lazy::number-input label="Split (Default)" :value="10" controls="split" />
            <x-lazy::number-input label="Stacked" :value="24" controls="stacked" />
            <x-lazy::number-input label="None (Keyboard only)" :value="100" controls="none" suffix="px" />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Decimal Precision, Prefix & Suffix"
        description="Integer-scaled arithmetic keeps decimal steps like 0.1 or 0.25 exact with zero floating-point drift."
        :code="$precisionCode"
    >
        <div class="grid w-full gap-4 sm:grid-cols-2">
            <x-lazy::number-input
                label="Unit price"
                :value="19.99"
                :min="0"
                :step="0.25"
                :precision="2"
                prefix="$"
                controls="stacked"
            />

            <x-lazy::number-input
                label="Package weight"
                :value="1.5"
                :min="0.1"
                :max="25"
                :step="0.1"
                :precision="1"
                suffix="kg"
            />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Sizes, Variants & States"
        description="Matches all LazyUI input sizes (xs–lg), outline/filled variants, validation errors, and disabled states."
        :code="$sizesCode"
    >
        <div class="grid w-full gap-4 sm:grid-cols-2">
            <x-lazy::number-input label="Small (sm)" size="sm" :value="3" />
            <x-lazy::number-input label="Filled variant" variant="filled" :value="12" />
            <x-lazy::number-input label="Invalid state" :value="999" :max="100" error="Must not exceed 100." />
            <x-lazy::number-input label="Disabled" :value="8" disabled />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Programmatic Control (LazyNumberInput.get)"
        description="Resolve the instance via LazyNumberInput.get(id) to step, set values, or subscribe to change events."
        :code="$jsApiCode"
    >
        <div class="w-full max-w-sm space-y-3">
            <x-lazy::number-input id="docs-number-live" label="Interactive seats" :value="4" :min="1" :max="20" />
            <div class="flex flex-wrap items-center justify-between gap-2">
                <span id="docs-number-status" class="font-mono text-xs text-secondary">Value: 4</span>
                <div class="flex items-center gap-1.5">
                    <x-lazy::button size="xs" variant="secondary" onclick="LazyNumberInput.get('docs-number-live')?.stepDown(5)">-5</x-lazy::button>
                    <x-lazy::button size="xs" variant="secondary" onclick="LazyNumberInput.get('docs-number-live')?.stepUp(5)">+5</x-lazy::button>
                    <x-lazy::button size="xs" variant="ghost" onclick="LazyNumberInput.get('docs-number-live')?.clear()">Clear</x-lazy::button>
                </div>
            </div>
        </div>
    </x-docs.preview>
</div>

<script>
    (() => {
        const bindNumberDemo = () => {
            const num = window.LazyNumberInput?.get('docs-number-live');
            const out = document.getElementById('docs-number-status');
            if (!num || num.element.dataset.demoBound === 'true') return;
            num.element.dataset.demoBound = 'true';

            num.on('change', ({ value }) => {
                if (out) out.textContent = value === null ? 'Value: null' : `Value: ${value}`;
            });
        };

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', bindNumberDemo, { once: true });
        } else {
            bindNumberDemo();
        }
        document.addEventListener('livewire:navigated', bindNumberDemo);
    })();
</script>
