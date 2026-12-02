@php
    $usageCode = <<<'BLADE'
<div class="grid gap-6 md:grid-cols-2">
    <x-lazy::slider
        name="volume"
        label="Audio Volume"
        :value="65"
        suffix="%"
    />

    <x-lazy::slider
        name="opacity"
        label="Layer Opacity"
        :min="0"
        :max="1"
        :step="0.05"
        :value="0.75"
    />
</div>
BLADE;

    $rangeCode = <<<'BLADE'
<div class="max-w-lg">
    <x-lazy::slider
        name="price_range"
        label="Price Range"
        :range="true"
        :min="100"
        :max="1000"
        :step="50"
        :value="[250, 750]"
        prefix="$"
        :marks="true"
        hint="Drag both handles to set the minimum and maximum limits."
    />
</div>
BLADE;

    $sizesValidationCode = <<<'BLADE'
<div class="space-y-6 max-w-lg">
    <x-lazy::slider
        name="size_sm"
        label="Small (SM)"
        size="sm"
        :value="40"
    />

    <x-lazy::slider
        name="size_lg"
        label="Large (LG) with Marks"
        size="lg"
        :value="60"
        suffix="%"
        :marks="[0 => '0%', 25 => '25%', 50 => '50%', 75 => '75%', 100 => '100%']"
    />

    <x-lazy::slider
        name="quota_error"
        label="Quota Limit"
        :value="95"
        suffix=" GB"
        error="Quota exceeds your current plan limit."
    />

    <x-lazy::slider
        name="locked_slider"
        label="Locked (Disabled)"
        :value="50"
        :disabled="true"
    />
</div>
BLADE;
@endphp

<div class="mb-10 space-y-8">
    <x-docs.preview
        title="Usage & Step Precision"
        description="Single-value slider with a live readout, drag tooltip, and decimal step support."
        :code="$usageCode"
    >
        <div class="grid gap-6 md:grid-cols-2">
            <x-lazy::slider
                name="volume"
                label="Volume Audio"
                :value="65"
                suffix="%"
            />

            <x-lazy::slider
                name="opacity"
                label="Opasitas Layer"
                :min="0"
                :max="1"
                :step="0.05"
                :value="0.75"
            />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Range Slider & Marks"
        description="Dual-thumb mode for selecting a value range with prefix/suffix formatting and automatic scale marks."
        :code="$rangeCode"
    >
        <div class="max-w-lg">
            <x-lazy::slider
                name="price_range"
                label="Rentang Harga"
                :range="true"
                :min="100"
                :max="1000"
                :step="50"
                :value="[250, 750]"
                prefix="$"
                :marks="true"
                hint="Geser kedua titik untuk menentukan batas minimum dan maksimum."
            />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Sizes & States"
        description="Supports sm/md/lg size variants, custom marks, error states, and disabled states."
        :code="$sizesValidationCode"
    >
        <div class="space-y-6 max-w-lg">
            <x-lazy::slider
                name="size_sm"
                label="Small (SM)"
                size="sm"
                :value="40"
            />

            <x-lazy::slider
                name="size_lg"
                label="Large (LG) dengan Marks"
                size="lg"
                :value="60"
                suffix="%"
                :marks="[0 => '0%', 25 => '25%', 50 => '50%', 75 => '75%', 100 => '100%']"
            />

            <x-lazy::slider
                name="quota_error"
                label="Batas Kuota"
                :value="95"
                suffix=" GB"
                error="Kuota melebihi batas paket saat ini."
            />

            <x-lazy::slider
                name="locked_slider"
                label="Terkunci (Disabled)"
                :value="50"
                :disabled="true"
            />
        </div>
    </x-docs.preview>
</div>
