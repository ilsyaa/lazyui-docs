@php
    $usageCode = <<<'BLADE'
<div class="grid gap-4 md:grid-cols-2">
    <x-lazy::time-picker
        name="start_time"
        label="Start Time"
        value="09:00"
    />

    <x-lazy::time-picker
        name="end_time"
        label="End Time"
        variant="filled"
        placeholder="Select end time..."
        hint="Filled variant without outer border."
    />
</div>
BLADE;

    $formatSecondsCode = <<<'BLADE'
<div class="grid gap-4 md:grid-cols-2">
    <x-lazy::time-picker
        name="meeting_time"
        label="12-Hour Format (AM/PM)"
        format="12h"
        value="14:30"
    />

    <x-lazy::time-picker
        name="exact_time"
        label="With Seconds Column"
        :seconds="true"
        value="08:15:30"
    />
</div>
BLADE;

    $stepMinMaxCode = <<<'BLADE'
<div class="grid gap-4 md:grid-cols-2">
    <x-lazy::time-picker
        name="slot_time"
        label="15-Minute Interval (08:00 – 17:00)"
        :step="15"
        min="08:00"
        max="17:00"
        hint="Available during business hours only."
    />

    <x-lazy::time-picker
        name="preset_time"
        label="With Quick Presets"
        :presets="true"
        :step="30"
        placeholder="Select or click a preset..."
    />
</div>
BLADE;

    $sizesValidationCode = <<<'BLADE'
<div class="space-y-4">
    <div class="flex flex-wrap items-end gap-3">
        <div class="w-56">
            <x-lazy::time-picker
                name="reminder_time"
                label="Reminder (SM)"
                size="sm"
                placeholder="Select time..."
            />
        </div>
        <x-lazy::button size="sm" variant="primary">Save</x-lazy::button>
    </div>

    <div class="grid gap-4 md:grid-cols-2">
        <x-lazy::time-picker
            name="deadline_time"
            label="Deadline Time"
            :required="true"
            error="Deadline time is required."
        />

        <x-lazy::time-picker
            name="locked_time"
            label="Locked Time"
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
        description="Standard 24-hour time picker with clearable support and optional filled variant."
        :code="$usageCode"
    >
        <div class="grid gap-4 md:grid-cols-2">
            <x-lazy::time-picker
                name="start_time"
                label="Jam Mulai"
                value="09:00"
            />

            <x-lazy::time-picker
                name="end_time"
                label="Jam Selesai"
                variant="filled"
                placeholder="Pilih jam selesai..."
                hint="Varian filled tanpa border luar."
            />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="12h Format & Seconds"
        description="Supports 12-hour (AM/PM) display format as well as a full seconds column."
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
        description="Configure minute intervals, restrict working hour ranges, or display quick time presets."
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
        description="Trigger sizes align with button and input components, with support for error and disabled states."
        :code="$sizesValidationCode"
    >
        <div class="space-y-4">
            <div class="flex flex-wrap items-end gap-3">
                <div class="w-56">
                    <x-lazy::time-picker
                        name="reminder_time"
                        label="Reminder (SM)"
                        size="sm"
                        placeholder="Select time..."
                    />
                </div>
                <x-lazy::button size="sm" variant="primary">Save</x-lazy::button>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <x-lazy::time-picker
                    name="deadline_time"
                    label="Deadline Time"
                    :required="true"
                    error="Deadline time is required."
                />

                <x-lazy::time-picker
                    name="locked_time"
                    label="Locked Time"
                    value="10:00"
                    :disabled="true"
                />
            </div>
        </div>
    </x-docs.preview>
</div>
