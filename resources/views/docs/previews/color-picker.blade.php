@php
    $usageCode = <<<'BLADE'
<div class="grid gap-4 md:grid-cols-2">
    <x-lazy::color-picker
        name="brand_color"
        label="Warna Utama (Outline)"
        value="#3B82F6"
    />

    <x-lazy::color-picker
        name="accent_color"
        label="Warna Aksen (Filled)"
        variant="filled"
        placeholder="Pilih warna aksen..."
    />
</div>
BLADE;

    $alphaSwatchesCode = <<<'BLADE'
<div class="grid gap-4 md:grid-cols-2">
    <x-lazy::color-picker
        name="overlay_color"
        label="Dengan Alpha / Opacity"
        :alpha="true"
        value="#6366F1CC"
        hint="Mendukung output hex 8-digit (#RRGGBBAA)."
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
                label="Warna Label (SM)"
                size="sm"
                value="#10B981"
            />
        </div>
        <x-lazy::button size="sm" variant="primary">Terapkan</x-lazy::button>
    </div>

    <div class="grid gap-4 md:grid-cols-2">
        <x-lazy::color-picker
            name="required_color"
            label="Warna Wajib"
            :required="true"
            error="Warna tema wajib dipilih."
        />

        <x-lazy::color-picker
            name="locked_color"
            label="Warna Terkunci"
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
        description="Pemilih warna dengan kanvas HSV 2D, hue slider, input hex, EyeDropper, dan palet swatches."
        :code="$usageCode"
    >
        <div class="grid gap-4 md:grid-cols-2">
            <x-lazy::color-picker
                name="brand_color"
                label="Warna Utama (Outline)"
                value="#3B82F6"
            />

            <x-lazy::color-picker
                name="accent_color"
                label="Warna Aksen (Filled)"
                variant="filled"
                placeholder="Pilih warna aksen..."
            />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Alpha & Custom Swatches"
        description="Aktifkan slider transparansi atau tentukan daftar swatch palet warna Anda sendiri."
        :code="$alphaSwatchesCode"
    >
        <div class="grid gap-4 md:grid-cols-2">
            <x-lazy::color-picker
                name="overlay_color"
                label="Dengan Alpha / Opacity"
                :alpha="true"
                value="#6366F1CC"
                hint="Mendukung output hex 8-digit (#RRGGBBAA)."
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
        description="Ukuran trigger sejajar dengan komponen button/input serta dukungan state error dan disabled."
        :code="$sizesValidationCode"
    >
        <div class="space-y-4">
            <div class="flex flex-wrap items-end gap-3">
                <div class="w-56">
                    <x-lazy::color-picker
                        name="tag_color"
                        label="Warna Label (SM)"
                        size="sm"
                        value="#10B981"
                    />
                </div>
                <x-lazy::button size="sm" variant="primary">Terapkan</x-lazy::button>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <x-lazy::color-picker
                    name="required_color"
                    label="Warna Wajib"
                    :required="true"
                    error="Warna tema wajib dipilih."
                />

                <x-lazy::color-picker
                    name="locked_color"
                    label="Warna Terkunci"
                    value="#8B5CF6"
                    :disabled="true"
                />
            </div>
        </div>
    </x-docs.preview>
</div>
