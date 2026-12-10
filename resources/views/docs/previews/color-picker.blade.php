@php
    $usageCode = <<<'BLADE'
<div class="grid gap-4 md:grid-cols-2">
    <x-lazy::color-picker
        name="brand_color"
        label="Primary Color"
        value="#3B82F6"
    />

    <x-lazy::color-picker
        name="accent_color"
        label="Accent Color"
        variant="filled"
        placeholder="Pick an accent color..."
        hint="Filled variant without outer border."
    />
</div>
BLADE;

    $alphaSwatchesCode = <<<'BLADE'
<div class="grid gap-4 md:grid-cols-2">
    <x-lazy::color-picker
        name="overlay_color"
        label="With Alpha / Opacity"
        :alpha="true"
        value="#6366F1CC"
        hint="Supports 8-digit hex output (#RRGGBBAA)."
    />

    <x-lazy::color-picker
        name="theme_palette"
        label="Custom Swatches"
        :swatches="['#0F172A', '#334155', '#0EA5E9', '#14B8A6', '#F43F5E', '#F59E0B', '#F8FAFC']"
        value="#0EA5E9"
    />
</div>
BLADE;

    $sizesValidationCode = <<<'BLADE'
<div class="space-y-4">
    <div class="flex flex-wrap items-end gap-3">
        <div class="w-56">
            <x-lazy::color-picker
                name="tag_color"
                label="Label Color (SM)"
                size="sm"
                value="#10B981"
            />
        </div>
        <x-lazy::button size="sm" variant="primary">Apply</x-lazy::button>
    </div>

    <div class="grid gap-4 md:grid-cols-2">
        <x-lazy::color-picker
            name="required_color"
            label="Required Color"
            :required="true"
            error="Theme color is required."
        />

        <x-lazy::color-picker
            name="locked_color"
            label="Locked Color"
            value="#8B5CF6"
            :disabled="true"
        />
    </div>
</div>
BLADE;
@endphp

<div class="mb-10 space-y-8">
    <x-docs.preview
        title="Usage & Variants"
        description="Color picker with a 2D HSV canvas, hue slider, hex input, EyeDropper, and swatch palette."
        :code="$usageCode"
    >
        <div class="grid gap-4 md:grid-cols-2">
            <x-lazy::color-picker
                name="brand_color"
                label="Primary Color"
                value="#3B82F6"
            />

            <x-lazy::color-picker
                name="accent_color"
                label="Accent Color"
                variant="filled"
                placeholder="Pick an accent color..."
                hint="Filled variant without outer border."
            />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Alpha & Custom Swatches"
        description="Enable the transparency slider or define your own custom color palette swatches."
        :code="$alphaSwatchesCode"
    >
        <div class="grid gap-4 md:grid-cols-2">
            <x-lazy::color-picker
                name="overlay_color"
                label="With Alpha / Opacity"
                :alpha="true"
                value="#6366F1CC"
                hint="Supports 8-digit hex output (#RRGGBBAA)."
            />

            <x-lazy::color-picker
                name="theme_palette"
                label="Custom Swatches"
                :swatches="['#0F172A', '#334155', '#0EA5E9', '#14B8A6', '#F43F5E', '#F59E0B', '#F8FAFC']"
                value="#0EA5E9"
            />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Sizes & Validation"
        description="Trigger sizes align with button/input components, with support for error and disabled states."
        :code="$sizesValidationCode"
    >
        <div class="space-y-4">
            <div class="flex flex-wrap items-end gap-3">
                <div class="w-56">
                    <x-lazy::color-picker
                        name="tag_color"
                        label="Label Color (SM)"
                        size="sm"
                        value="#10B981"
                    />
                </div>
                <x-lazy::button size="sm" variant="primary">Apply</x-lazy::button>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <x-lazy::color-picker
                    name="required_color"
                    label="Required Color"
                    :required="true"
                    error="Theme color is required."
                />

                <x-lazy::color-picker
                    name="locked_color"
                    label="Locked Color"
                    value="#8B5CF6"
                    :disabled="true"
                />
            </div>
        </div>
    </x-docs.preview>
</div>
