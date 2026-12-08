@php
$wizardCode = <<<'BLADE'
<x-lazy::steps id="onboarding-wizard" :current="1" :validate="true">
    <x-lazy::steps.item step="1" title="Account" description="Basic profile details" />
    <x-lazy::steps.item step="2" title="Workspace" description="Organization & slug" />
    <x-lazy::steps.item step="3" title="Confirm" description="Review & finish" />

    <x-slot:panels>
        <x-lazy::steps.panel step="1">
            <div class="lazy-surface space-y-4 rounded-2xl bg-card p-5">
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-lazy::input label="Full Name" name="name" placeholder="Alya Putri" required />
                    <x-lazy::input label="Work Email" name="email" type="email" placeholder="alya@company.com" required />
                </div>
                <div class="flex justify-end">
                    <x-lazy::button size="sm" data-lazy-steps-next>Continue</x-lazy::button>
                </div>
            </div>
        </x-lazy::steps.panel>

        <x-lazy::steps.panel step="2">
            <div class="lazy-surface space-y-4 rounded-2xl bg-card p-5">
                <x-lazy::input label="Workspace Name" name="workspace" placeholder="Nusantara Studio" required />
                <div class="flex items-center justify-between">
                    <x-lazy::button size="sm" variant="secondary" data-lazy-steps-prev>Back</x-lazy::button>
                    <x-lazy::button size="sm" data-lazy-steps-next>Review</x-lazy::button>
                </div>
            </div>
        </x-lazy::steps.panel>

        <x-lazy::steps.panel step="3">
            <div class="lazy-surface space-y-4 rounded-2xl bg-card p-5">
                <p class="text-sm text-secondary">Everything looks good. Click finish to create your workspace.</p>
                <div class="flex items-center justify-between">
                    <x-lazy::button size="sm" variant="secondary" data-lazy-steps-prev>Back</x-lazy::button>
                    <x-lazy::button size="sm" onclick="LazyToast.success('Workspace created!')">Finish Setup</x-lazy::button>
                </div>
            </div>
        </x-lazy::steps.panel>
    </x-slot:panels>
</x-lazy::steps>
BLADE;

$chevronCode = <<<'BLADE'
<x-lazy::steps variant="chevron" :current="2">
    <x-lazy::steps.item step="1" title="Business type" description="Supporting text" />
    <x-lazy::steps.item step="2" title="Business detail" description="Supporting text" />
    <x-lazy::steps.item step="3" title="Your details" description="Supporting text" />
    <x-lazy::steps.item step="4" title="Verification" description="Supporting text" />
</x-lazy::steps>
BLADE;

$barCode = <<<'BLADE'
<x-lazy::steps variant="bar" :current="2">
    <x-lazy::steps.item step="1" title="Business type" />
    <x-lazy::steps.item step="2" title="Business detail" />
    <x-lazy::steps.item step="3" title="Your details" />
    <x-lazy::steps.item step="4" title="Bank details" />
    <x-lazy::steps.item step="5" title="Verification" />
</x-lazy::steps>
BLADE;

$centeredCode = <<<'BLADE'
<x-lazy::steps variant="centered" :current="2">
    <x-lazy::steps.item step="1" title="Business type" description="Support text" />
    <x-lazy::steps.item step="2" title="Business details" description="Support text" />
    <x-lazy::steps.item step="3" title="Your details" description="Support text" />
    <x-lazy::steps.item step="4" title="Bank details" description="Support text" />
    <x-lazy::steps.item step="5" title="Statement" description="Support text" />
</x-lazy::steps>
BLADE;

$iconBarCode = <<<'BLADE'
<x-lazy::steps variant="icon-bar" :current="2">
    <x-lazy::steps.item step="1" title="Personal info" description="Support text">
        <x-slot:icon>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="14" x="3" y="5" rx="2" /><path d="M7 15h4M7 11h2" /></svg>
        </x-slot:icon>
    </x-lazy::steps.item>
    <x-lazy::steps.item step="2" title="Social accounts" description="Support text">
        <x-slot:icon>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3" /><circle cx="6" cy="12" r="3" /><circle cx="18" cy="19" r="3" /><path d="m8.59 13.51 6.83 3.98M15.41 6.51l-6.82 3.98" /></svg>
        </x-slot:icon>
    </x-lazy::steps.item>
    <x-lazy::steps.item step="3" title="Integrations" description="Support text">
        <x-slot:icon>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="7" x="3" y="3" rx="1" /><rect width="7" height="7" x="14" y="3" rx="1" /><rect width="7" height="7" x="14" y="14" rx="1" /><rect width="7" height="7" x="3" y="14" rx="1" /></svg>
        </x-slot:icon>
    </x-lazy::steps.item>
    <x-lazy::steps.item step="4" title="Payment info" description="Support text">
        <x-slot:icon>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2" /><line x1="2" x2="22" y1="10" y2="10" /></svg>
        </x-slot:icon>
    </x-lazy::steps.item>
</x-lazy::steps>
BLADE;

$detailedCode = <<<'BLADE'
<x-lazy::steps variant="detailed" :current="2">
    <x-lazy::steps.item step="1" title="Personal info" />
    <x-lazy::steps.item step="2" title="Social accounts" />
    <x-lazy::steps.item step="3" title="Payment info" />
    <x-lazy::steps.item step="4" title="Confirmation" />
</x-lazy::steps>
BLADE;

$cardsCode = <<<'BLADE'
<x-lazy::steps variant="cards" :current="2">
    <x-lazy::steps.item step="1" title="Account" description="Email & password verified" />
    <x-lazy::steps.item step="2" title="Billing Plan" description="Choose seat tier & cycle" />
    <x-lazy::steps.item step="3" title="Invite Team" description="Add workspace members" />
</x-lazy::steps>
BLADE;

$verticalCode = <<<'BLADE'
<x-lazy::steps orientation="vertical" :current="2">
    <x-lazy::steps.item step="1" title="Connect repository" description="GitHub App authorized for main branch." />
    <x-lazy::steps.item step="2" title="Configure environment" description="Set database credentials and queue worker." />
    <x-lazy::steps.item step="3" title="Deploy to production" description="Automatic zero-downtime release." />
</x-lazy::steps>
BLADE;
@endphp

<div class="space-y-8">
    <x-docs.preview
        title="Interactive Wizard with Required Validation"
        description="Try clicking Continue with empty required fields — Steps automatically validates the active panel, highlights the step as error, and blocks advancing until valid."
        :code="$wizardCode"
        bare
    >
        <div class="w-full">
            <x-lazy::steps id="docs-steps-wizard" :current="1" :validate="true">
                <x-lazy::steps.item step="1" title="Account" description="Basic profile details" />
                <x-lazy::steps.item step="2" title="Workspace" description="Organization & slug" />
                <x-lazy::steps.item step="3" title="Confirm" description="Review & finish" />

                <x-slot:panels>
                    <x-lazy::steps.panel step="1">
                        <div class="lazy-surface space-y-4 rounded-2xl bg-card p-5">
                            <div class="grid gap-4 sm:grid-cols-2">
                                <x-lazy::input id="docs-step-name" label="Full Name" placeholder="Alya Putri" required />
                                <x-lazy::input id="docs-step-email" label="Work Email" type="email" placeholder="alya@company.com" required />
                            </div>
                            <div class="flex justify-end">
                                <x-lazy::button size="sm" data-lazy-steps-next>Continue</x-lazy::button>
                            </div>
                        </div>
                    </x-lazy::steps.panel>

                    <x-lazy::steps.panel step="2">
                        <div class="lazy-surface space-y-4 rounded-2xl bg-card p-5">
                            <x-lazy::input id="docs-step-org" label="Workspace Name" placeholder="Nusantara Studio" required />
                            <div class="flex items-center justify-between">
                                <x-lazy::button size="sm" variant="secondary" data-lazy-steps-prev>Back</x-lazy::button>
                                <x-lazy::button size="sm" data-lazy-steps-next>Review</x-lazy::button>
                            </div>
                        </div>
                    </x-lazy::steps.panel>

                    <x-lazy::steps.panel step="3">
                        <div class="lazy-surface space-y-4 rounded-2xl bg-card p-5">
                            <p class="text-sm text-secondary">All required fields are valid. Click Finish Setup or go back to edit previous steps.</p>
                            <div class="flex items-center justify-between">
                                <x-lazy::button size="sm" variant="secondary" data-lazy-steps-prev>Back</x-lazy::button>
                                <x-lazy::button size="sm" onclick="window.LazyToast?.success('Wizard completed!')">Finish Setup</x-lazy::button>
                            </div>
                        </div>
                    </x-lazy::steps.panel>
                </x-slot:panels>
            </x-lazy::steps>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Chevron Panels Variant"
        description="Interlocking chevron arrow panels with completed fill, highlighted active step, and crisp vector dividers."
        :code="$chevronCode"
        bare
    >
        <div class="w-full">
            <x-lazy::steps variant="chevron" :current="2" :linear="false">
                <x-lazy::steps.item step="1" title="Business type" description="Supporting text" />
                <x-lazy::steps.item step="2" title="Business detail" description="Supporting text" />
                <x-lazy::steps.item step="3" title="Your details" description="Supporting text" />
                <x-lazy::steps.item step="4" title="Verification" description="Supporting text" />
            </x-lazy::steps>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Top Bar & Inline Dot Variant"
        description="Segmented top progress bar paired with compact inline check/dot status indicators."
        :code="$barCode"
        bare
    >
        <div class="lazy-surface w-full rounded-2xl bg-card p-5">
            <x-lazy::steps variant="bar" :current="2" :linear="false">
                <x-lazy::steps.item step="1" title="Business type" />
                <x-lazy::steps.item step="2" title="Business detail" />
                <x-lazy::steps.item step="3" title="Your details" />
                <x-lazy::steps.item step="4" title="Bank details" />
                <x-lazy::steps.item step="5" title="Verification" />
            </x-lazy::steps>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Centered Numbered Circles Variant"
        description="Centered padded step circles (01, 02, ...) with double-ring active highlight and centered labels."
        :code="$centeredCode"
        bare
    >
        <div class="lazy-surface w-full rounded-2xl bg-card p-6">
            <x-lazy::steps variant="centered" :current="2" :linear="false">
                <x-lazy::steps.item step="1" title="Business type" description="Support text" />
                <x-lazy::steps.item step="2" title="Business details" description="Support text" />
                <x-lazy::steps.item step="3" title="Your details" description="Support text" />
                <x-lazy::steps.item step="4" title="Bank details" description="Support text" />
                <x-lazy::steps.item step="5" title="Statement" description="Support text" />
            </x-lazy::steps>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Icon & Continuous Track Variant"
        description="Soft icon badges above a continuous horizontal progress bar with accent-highlighted active titles."
        :code="$iconBarCode"
        bare
    >
        <div class="lazy-surface w-full rounded-2xl bg-card p-6">
            <x-lazy::steps variant="icon-bar" :current="2" :linear="false">
                <x-lazy::steps.item step="1" title="Personal info" description="Support text">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="14" x="3" y="5" rx="2" /><path d="M7 15h4M7 11h2" /></svg>
                    </x-slot:icon>
                </x-lazy::steps.item>
                <x-lazy::steps.item step="2" title="Social accounts" description="Support text">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3" /><circle cx="6" cy="12" r="3" /><circle cx="18" cy="19" r="3" /><path d="m8.59 13.51 6.83 3.98M15.41 6.51l-6.82 3.98" /></svg>
                    </x-slot:icon>
                </x-lazy::steps.item>
                <x-lazy::steps.item step="3" title="Integrations" description="Support text">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="7" x="3" y="3" rx="1" /><rect width="7" height="7" x="14" y="3" rx="1" /><rect width="7" height="7" x="14" y="14" rx="1" /><rect width="7" height="7" x="3" y="14" rx="1" /></svg>
                    </x-slot:icon>
                </x-lazy::steps.item>
                <x-lazy::steps.item step="4" title="Payment info" description="Support text">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2" /><line x1="2" x2="22" y1="10" y2="10" /></svg>
                    </x-slot:icon>
                </x-lazy::steps.item>
            </x-lazy::steps>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Detailed Status Track Variant"
        description="Compact dot track with automatic Step N labels and semantic status text (Completed, In Progress, Pending, Error)."
        :code="$detailedCode"
        bare
    >
        <div class="lazy-surface w-full rounded-2xl bg-card p-6">
            <x-lazy::steps variant="detailed" :current="2" :linear="false">
                <x-lazy::steps.item step="1" title="Personal info" />
                <x-lazy::steps.item step="2" title="Social accounts" />
                <x-lazy::steps.item step="3" title="Payment info" />
                <x-lazy::steps.item step="4" title="Confirmation" />
            </x-lazy::steps>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Step Cards Variant"
        description="Elevated card-style steps with crisp active border tint, subtle ring, and completed checkmark badges."
        :code="$cardsCode"
        bare
    >
        <div class="w-full">
            <x-lazy::steps variant="cards" :current="2" :linear="false">
                <x-lazy::steps.item step="1" title="Account" description="Email & password verified" />
                <x-lazy::steps.item step="2" title="Billing Plan" description="Choose seat tier & cycle" />
                <x-lazy::steps.item step="3" title="Invite Team" description="Add workspace members" />
            </x-lazy::steps>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Vertical Orientation"
        description="Stack steps vertically for sidebars, setup checklists, or narrow containers."
        :code="$verticalCode"
        bare
    >
        <div class="lazy-surface w-full rounded-2xl bg-card p-6">
            <x-lazy::steps orientation="vertical" :current="2" :linear="false">
                <x-lazy::steps.item step="1" title="Connect repository" description="GitHub App authorized for main branch." />
                <x-lazy::steps.item step="2" title="Configure environment" description="Set database credentials and queue worker." />
                <x-lazy::steps.item step="3" title="Deploy to production" description="Automatic zero-downtime release." />
            </x-lazy::steps>
        </div>
    </x-docs.preview>
</div>
