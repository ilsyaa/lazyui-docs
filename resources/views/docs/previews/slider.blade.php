@php
    $usageCode = <<<'BLADE'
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
BLADE;

    $rangeCode = <<<'BLADE'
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
BLADE;
@endphp

<div class="mb-10 space-y-8">
    <x-docs.preview
        title="Usage & Step Precision"
        description="Slider nilai tunggal dengan tampilan readout langsung, tooltip saat drag, dan dukungan step desimal."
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
        description="Mode dua thumb untuk memilih rentang nilai dengan prefix/suffix dan skala marks otomatis."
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
        description="Mendukung variasi ukuran sm/md/lg, custom marks, state error, dan disabled."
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
