@php
    $usageCode = <<<'BLADE'
<div class="grid gap-4 md:grid-cols-2">
    <x-lazy::time-picker
        name="start_time"
        label="Jam Mulai (Outline)"
        value="09:00"
    />

    <x-lazy::time-picker
        name="end_time"
        label="Jam Selesai (Filled)"
        variant="filled"
        placeholder="Pilih jam selesai..."
    />
</div>
BLADE;

    $formatSecondsCode = <<<'BLADE'
<div class="grid gap-4 md:grid-cols-2">
    <x-lazy::time-picker
        name="meeting_time"
        label="Format 12 Jam (AM/PM)"
        format="12h"
        value="14:30"
    />

    <x-lazy::time-picker
        name="exact_time"
        label="Dengan Kolom Detik"
        :seconds="true"
        value="08:15:30"
    />
</div>
BLADE;

    $stepMinMaxCode = <<<'BLADE'
<div class="grid gap-4 md:grid-cols-2">
    <x-lazy::time-picker
        name="slot_time"
        label="Interval 15 Menit (08:00 – 17:00)"
        :step="15"
        min="08:00"
        max="17:00"
        hint="Hanya tersedia di jam kerja."
    />

    <x-lazy::time-picker
        name="preset_time"
        label="Dengan Quick Presets"
        :presets="true"
        :step="30"
        placeholder="Pilih atau klik preset..."
    />
</div>
BLADE;

    $sizesValidationCode = <<<'BLADE'
<div class="space-y-4">
    <div class="flex flex-wrap items-end gap-3">
        <div class="w-56">
            <x-lazy::time-picker
                name="reminder_time"
                label="Pengingat (SM)"
                size="sm"
                placeholder="Pilih jam..."
            />
        </div>
        <x-lazy::button size="sm" variant="primary">Simpan</x-lazy::button>
    </div>

    <div class="grid gap-4 md:grid-cols-2">
        <x-lazy::time-picker
            name="deadline_time"
            label="Batas Jam"
            :required="true"
            error="Jam batas waktu wajib diisi."
        />

        <x-lazy::time-picker
            name="locked_time"
            label="Jam Terkunci"
            value="10:00"
            :disabled="true"
        />
    </div>
</div>
BLADE;
@endphp

<div class="mb-10 space-y-8">
    <x-docs.preview
        title="Usage & Variants"
        description="Pemilih waktu standar 24 jam dengan dukungan varian outline, filled, dan tombol clearable."
        :code="$usageCode"
    >
        <div class="grid gap-4 md:grid-cols-2">
            <x-lazy::time-picker
                name="start_time"
                label="Jam Mulai (Outline)"
                value="09:00"
            />

            <x-lazy::time-picker
                name="end_time"
                label="Jam Selesai (Filled)"
                variant="filled"
                placeholder="Pilih jam selesai..."
            />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="12h Format & Seconds"
        description="Mendukung format tampilan 12 jam (AM/PM) maupun kolom detik penuh."
        :code="$formatSecondsCode"
    >
        <div class="grid gap-4 md:grid-cols-2">
            <x-lazy::time-picker
                name="meeting_time"
                label="Format 12 Jam (AM/PM)"
                format="12h"
                value="14:30"
            />

            <x-lazy::time-picker
                name="exact_time"
                label="Dengan Kolom Detik"
                :seconds="true"
                value="08:15:30"
            />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Step Interval, Min/Max & Presets"
        description="Atur interval menit, batasi rentang jam kerja, atau tampilkan preset waktu cepat."
        :code="$stepMinMaxCode"
    >
        <div class="grid gap-4 md:grid-cols-2">
            <x-lazy::time-picker
                name="slot_time"
                label="Interval 15 Menit (08:00 – 17:00)"
                :step="15"
                min="08:00"
                max="17:00"
                hint="Hanya tersedia di jam kerja."
            />

            <x-lazy::time-picker
                name="preset_time"
                label="Dengan Quick Presets"
                :presets="true"
                :step="30"
                placeholder="Pilih atau klik preset..."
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
                    <x-lazy::time-picker
                        name="reminder_time"
                        label="Pengingat (SM)"
                        size="sm"
                        placeholder="Pilih jam..."
                    />
                </div>
                <x-lazy::button size="sm" variant="primary">Simpan</x-lazy::button>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <x-lazy::time-picker
                    name="deadline_time"
                    label="Batas Jam"
                    :required="true"
                    error="Jam batas waktu wajib diisi."
                />

                <x-lazy::time-picker
                    name="locked_time"
                    label="Jam Terkunci"
                    value="10:00"
                    :disabled="true"
                />
            </div>
        </div>
    </x-docs.preview>
</div>
