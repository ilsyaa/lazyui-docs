@php
    $usageCode = <<<'BLADE'
<div class="grid gap-4 md:grid-cols-2">
    <x-lazy::date-picker
        name="event_date"
        label="Event Date (Outline)"
        placeholder="Select a date..."
        value="2026-08-17"
    />

    <x-lazy::date-picker
        name="billing_date"
        label="Billing Date (Filled)"
        variant="filled"
        placeholder="Select billing date..."
        :clearable="true"
    />
</div>
BLADE;

    $rangePresetsCode = <<<'BLADE'
<div class="max-w-md">
    <x-lazy::date-picker
        name="report_range"
        label="Report Period"
        mode="range"
        :presets="true"
        placeholder="Select a date range..."
        hint="Select a start and end date or use a quick preset."
    />
</div>
BLADE;

    $dateTimeCode = <<<'BLADE'
<div class="grid gap-4 md:grid-cols-2">
    <x-lazy::date-picker
        name="publish_at"
        label="Publish Schedule (24h)"
        :time="true"
        :time-step="15"
        value="2026-08-17 14:30"
    />

    <x-lazy::date-picker
        name="meeting_at"
        label="Meeting Schedule (12h)"
        :time="true"
        time-format="12h"
        :time-step="30"
        placeholder="Select date & time..."
    />
</div>
BLADE;

    $constraintsLocaleCode = <<<'BLADE'
<div class="grid gap-4 md:grid-cols-2">
    <x-lazy::date-picker
        name="schedule_date"
        label="Work Schedule (Mon–Fri)"
        locale="id-ID"
        min="2026-01-01"
        max="2026-12-31"
        :disable-weekends="true"
        placeholder="Weekdays only..."
    />

    <x-lazy::date-picker
        name="blackout_dates"
        label="Select Multiple Dates"
        mode="multiple"
        locale="id-ID"
        placeholder="Select one or more dates..."
    />
</div>
BLADE;

    $sizesValidationCode = <<<'BLADE'
<div class="space-y-4">
    <div class="flex flex-wrap items-end gap-3">
        <div class="w-64">
            <x-lazy::date-picker
                name="filter_date"
                label="Quick Filter (SM)"
                size="sm"
                placeholder="Select a date..."
            />
        </div>
        <x-lazy::button size="sm" variant="primary">Apply</x-lazy::button>
    </div>

    <div class="grid gap-4 md:grid-cols-2">
        <x-lazy::date-picker
            name="deadline"
            label="Deadline"
            :required="true"
            error="Deadline date is required."
        />

        <x-lazy::date-picker
            name="locked_date"
            label="Locked Date"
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
        description="Standard date picker supporting outline and filled variants plus a clearable button."
        :code="$usageCode"
    >
        <div class="grid gap-4 md:grid-cols-2">
            <x-lazy::date-picker
                name="event_date"
                label="Event Date (Outline)"
                placeholder="Select a date..."
                value="2026-08-17"
            />

            <x-lazy::date-picker
                name="billing_date"
                label="Billing Date (Filled)"
                variant="filled"
                placeholder="Select billing date..."
                :clearable="true"
            />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Date Range & Quick Presets"
        description="Date range mode with hover preview and a quick presets sidebar."
        :code="$rangePresetsCode"
    >
        <div class="max-w-md">
            <x-lazy::date-picker
                name="report_range"
                label="Report Period"
                mode="range"
                :presets="true"
                placeholder="Select a date range..."
                hint="Select a start and end date or use a quick preset."
            />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Date & Time Picker"
        description="Enable the time prop on date-picker to select both date and time (outputs YYYY-MM-DD HH:mm)."
        :code="$dateTimeCode"
    >
        <div class="grid gap-4 md:grid-cols-2">
            <x-lazy::date-picker
                name="publish_at"
                label="Publish Schedule (24h)"
                :time="true"
                :time-step="15"
                value="2026-08-17 14:30"
            />

            <x-lazy::date-picker
                name="meeting_at"
                label="Meeting Schedule (12h)"
                :time="true"
                time-format="12h"
                :time-step="30"
                placeholder="Select date & time..."
            />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Constraints & Locale"
        description="Min/max range limits, weekend disabling, Intl localization, and multiple selection mode."
        :code="$constraintsLocaleCode"
    >
        <div class="grid gap-4 md:grid-cols-2">
            <x-lazy::date-picker
                name="schedule_date"
                label="Work Schedule (Mon–Fri)"
                locale="id-ID"
                min="2026-01-01"
                max="2026-12-31"
                :disable-weekends="true"
                placeholder="Weekdays only..."
            />

            <x-lazy::date-picker
                name="blackout_dates"
                label="Select Multiple Dates"
                mode="multiple"
                locale="id-ID"
                placeholder="Select one or more dates..."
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
                <div class="w-64">
                    <x-lazy::date-picker
                        name="filter_date"
                        label="Quick Filter (SM)"
                        size="sm"
                        placeholder="Select a date..."
                    />
                </div>
                <x-lazy::button size="sm" variant="primary">Apply</x-lazy::button>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <x-lazy::date-picker
                    name="deadline"
                    label="Deadline"
                    :required="true"
                    error="Deadline date is required."
                />

                <x-lazy::date-picker
                    name="locked_date"
                    label="Locked Date"
                    value="2026-05-01"
                    :disabled="true"
                />
            </div>
        </div>
    </x-docs.preview>
</div>
