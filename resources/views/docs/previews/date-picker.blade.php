@php
    $usageCode = <<<'BLADE'
<div class="grid gap-4 md:grid-cols-2">
    <x-lazy::date-picker
        name="event_date"
        label="Tanggal Acara (Outline)"
        placeholder="Pilih tanggal..."
        value="2026-08-17"
    />

    <x-lazy::date-picker
        name="billing_date"
        label="Tanggal Tagihan (Filled)"
        variant="filled"
        placeholder="Pilih tanggal tagihan..."
        :clearable="true"
    />
</div>
BLADE;

    $rangePresetsCode = <<<'BLADE'
<div class="max-w-md">
    <x-lazy::date-picker
        name="report_range"
        label="Periode Laporan"
        mode="range"
        :presets="true"
        placeholder="Pilih rentang tanggal..."
        hint="Pilih tanggal mulai dan selesai atau gunakan preset cepat."
    />
</div>
BLADE;

    $dateTimeCode = <<<'BLADE'
<div class="grid gap-4 md:grid-cols-2">
    <x-lazy::date-picker
        name="publish_at"
        label="Jadwal Publish (24h)"
        :time="true"
        :time-step="15"
        value="2026-08-17 14:30"
    />

    <x-lazy::date-picker
        name="meeting_at"
        label="Jadwal Meeting (12h)"
        :time="true"
        time-format="12h"
        :time-step="30"
        placeholder="Pilih tanggal & jam..."
    />
</div>
BLADE;

    $constraintsLocaleCode = <<<'BLADE'
<div class="grid gap-4 md:grid-cols-2">
    <x-lazy::date-picker
        name="schedule_date"
        label="Jadwal Kerja (Senin–Jumat)"
        locale="id-ID"
        min="2026-01-01"
        max="2026-12-31"
        :disable-weekends="true"
        placeholder="Hanya hari kerja..."
    />

    <x-lazy::date-picker
        name="blackout_dates"
        label="Pilih Beberapa Tanggal"
        mode="multiple"
        locale="id-ID"
        placeholder="Pilih satu atau lebih tanggal..."
    />
</div>
BLADE;

    $sizesValidationCode = <<<'BLADE'
<div class="space-y-4">
    <div class="flex flex-wrap items-end gap-3">
        <div class="w-64">
            <x-lazy::date-picker
                name="filter_date"
                label="Filter Cepat (SM)"
                size="sm"
                placeholder="Pilih tanggal..."
            />
        </div>
        <x-lazy::button size="sm" variant="primary">Terapkan</x-lazy::button>
    </div>

    <div class="grid gap-4 md:grid-cols-2">
        <x-lazy::date-picker
            name="deadline"
            label="Batas Waktu"
            :required="true"
            error="Tanggal batas waktu wajib diisi."
        />

        <x-lazy::date-picker
            name="locked_date"
            label="Tanggal Terkunci"
            value="2026-05-01"
            :disabled="true"
        />
    </div>
</div>
BLADE;
@endphp

<div class="mb-10 space-y-8">
    <x-docs.preview
        title="Usage & Variants"
        description="Pemilih tanggal standar dengan dukungan varian outline, filled, dan tombol clearable."
        :code="$usageCode"
    >
        <div class="grid gap-4 md:grid-cols-2">
            <x-lazy::date-picker
                name="event_date"
                label="Tanggal Acara (Outline)"
                placeholder="Pilih tanggal..."
                value="2026-08-17"
            />

            <x-lazy::date-picker
                name="billing_date"
                label="Tanggal Tagihan (Filled)"
                variant="filled"
                placeholder="Pilih tanggal tagihan..."
                :clearable="true"
            />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Date Range & Quick Presets"
        description="Mode rentang tanggal dengan hover preview serta sidebar preset cepat."
        :code="$rangePresetsCode"
    >
        <div class="max-w-md">
            <x-lazy::date-picker
                name="report_range"
                label="Periode Laporan"
                mode="range"
                :presets="true"
                placeholder="Pilih rentang tanggal..."
                hint="Pilih tanggal mulai dan selesai atau gunakan preset cepat."
            />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Date & Time Picker"
        description="Aktifkan prop time pada date-picker untuk memilih tanggal sekaligus jam (output YYYY-MM-DD HH:mm)."
        :code="$dateTimeCode"
    >
        <div class="grid gap-4 md:grid-cols-2">
            <x-lazy::date-picker
                name="publish_at"
                label="Jadwal Publish (24h)"
                :time="true"
                :time-step="15"
                value="2026-08-17 14:30"
            />

            <x-lazy::date-picker
                name="meeting_at"
                label="Jadwal Meeting (12h)"
                :time="true"
                time-format="12h"
                :time-step="30"
                placeholder="Pilih tanggal & jam..."
            />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Constraints & Locale"
        description="Pembatasan rentang min/max, penonaktifan akhir pekan, lokalisasi Intl, dan mode multiple."
        :code="$constraintsLocaleCode"
    >
        <div class="grid gap-4 md:grid-cols-2">
            <x-lazy::date-picker
                name="schedule_date"
                label="Jadwal Kerja (Senin–Jumat)"
                locale="id-ID"
                min="2026-01-01"
                max="2026-12-31"
                :disable-weekends="true"
                placeholder="Hanya hari kerja..."
            />

            <x-lazy::date-picker
                name="blackout_dates"
                label="Pilih Beberapa Tanggal"
                mode="multiple"
                locale="id-ID"
                placeholder="Pilih satu atau lebih tanggal..."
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
                <div class="w-64">
                    <x-lazy::date-picker
                        name="filter_date"
                        label="Filter Cepat (SM)"
                        size="sm"
                        placeholder="Pilih tanggal..."
                    />
                </div>
                <x-lazy::button size="sm" variant="primary">Terapkan</x-lazy::button>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <x-lazy::date-picker
                    name="deadline"
                    label="Batas Waktu"
                    :required="true"
                    error="Tanggal batas waktu wajib diisi."
                />

                <x-lazy::date-picker
                    name="locked_date"
                    label="Tanggal Terkunci"
                    value="2026-05-01"
                    :disabled="true"
                />
            </div>
        </div>
    </x-docs.preview>
</div>
