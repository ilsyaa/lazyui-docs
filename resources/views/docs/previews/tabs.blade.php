@php
$pillCode = <<<'BLADE'
<x-lazy::tabs default="overview">
    <x-lazy::tabs.list>
        <x-lazy::tabs.tab name="overview">Overview</x-lazy::tabs.tab>
        <x-lazy::tabs.tab name="deployments" badge="12">Deployments</x-lazy::tabs.tab>
        <x-lazy::tabs.tab name="analytics">Analytics</x-lazy::tabs.tab>
        <x-lazy::tabs.tab name="billing" disabled>Billing</x-lazy::tabs.tab>
    </x-lazy::tabs.list>

    <x-lazy::tabs.panel name="overview">
        <p class="text-sm text-secondary">Summary of production status and service health checks.</p>
    </x-lazy::tabs.panel>
    <x-lazy::tabs.panel name="deployments">
        <p class="text-sm text-secondary">List of the 12 most recent deployments with commit hashes.</p>
    </x-lazy::tabs.panel>
    <x-lazy::tabs.panel name="analytics">
        <p class="text-sm text-secondary">Metrics for p95 latency, throughput, and error rate.</p>
    </x-lazy::tabs.panel>
</x-lazy::tabs>
BLADE;

$underlineCode = <<<'BLADE'
<x-lazy::tabs variant="underline" default="general">
    <x-lazy::tabs.list>
        <x-lazy::tabs.tab name="general">
            <x-slot:icon>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <circle cx="12" cy="12" r="3" />
                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.6.77 1 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z" />
                </svg>
            </x-slot:icon>
            General
        </x-lazy::tabs.tab>
        <x-lazy::tabs.tab name="members" badge="4">Members</x-lazy::tabs.tab>
        <x-lazy::tabs.tab name="domains">Domains</x-lazy::tabs.tab>
    </x-lazy::tabs.list>

    <x-lazy::tabs.panel name="general">
        <p class="text-sm text-secondary">Settings for workspace name, slug, and default timezone.</p>
    </x-lazy::tabs.panel>
    <x-lazy::tabs.panel name="members">
        <p class="text-sm text-secondary">Manage 4 team members and their access roles.</p>
    </x-lazy::tabs.panel>
    <x-lazy::tabs.panel name="domains">
        <p class="text-sm text-secondary">Connect custom domains and automatic TLS certificates.</p>
    </x-lazy::tabs.panel>
</x-lazy::tabs>
BLADE;

$verticalCode = <<<'BLADE'
<x-lazy::tabs variant="vertical" default="profile">
    <x-lazy::tabs.list>
        <x-lazy::tabs.tab name="profile">Profile</x-lazy::tabs.tab>
        <x-lazy::tabs.tab name="security">Security</x-lazy::tabs.tab>
        <x-lazy::tabs.tab name="tokens">API Tokens</x-lazy::tabs.tab>
    </x-lazy::tabs.list>

    <x-lazy::tabs.panel name="profile">
        <p class="text-sm font-medium text-primary">Profile details</p>
        <p class="mt-1 text-xs text-secondary">Update your display name, avatar, and primary account email.</p>
    </x-lazy::tabs.panel>
    <x-lazy::tabs.panel name="security">
        <p class="text-sm font-medium text-primary">Security &amp; 2FA</p>
        <p class="mt-1 text-xs text-secondary">Enable an authenticator or manage active login sessions.</p>
    </x-lazy::tabs.panel>
    <x-lazy::tabs.panel name="tokens">
        <p class="text-sm font-medium text-primary">Personal access tokens</p>
        <p class="mt-1 text-xs text-secondary">Create and revoke API tokens for CI/CD integrations.</p>
    </x-lazy::tabs.panel>
</x-lazy::tabs>
BLADE;
@endphp

<div class="mb-10 space-y-8">
    <x-docs.preview
        title="Basic Usage (Pill Variant)"
        description="Default segmented pill tabs with a smooth sliding active indicator, badge count, and disabled state."
        :code="$pillCode"
    >
        <div class="w-full">
            <x-lazy::tabs default="overview">
                <x-lazy::tabs.list>
                    <x-lazy::tabs.tab name="overview">Overview</x-lazy::tabs.tab>
                    <x-lazy::tabs.tab name="deployments" badge="12">Deployments</x-lazy::tabs.tab>
                    <x-lazy::tabs.tab name="analytics">Analytics</x-lazy::tabs.tab>
                    <x-lazy::tabs.tab name="billing" disabled>Billing</x-lazy::tabs.tab>
                </x-lazy::tabs.list>

                <x-lazy::tabs.panel name="overview">
                    <p class="text-sm text-secondary">Summary of production status and service health checks.</p>
                </x-lazy::tabs.panel>
                <x-lazy::tabs.panel name="deployments">
                    <p class="text-sm text-secondary">List of the 12 most recent deployments with commit hashes.</p>
                </x-lazy::tabs.panel>
                <x-lazy::tabs.panel name="analytics">
                    <p class="text-sm text-secondary">Metrics for p95 latency, throughput, and error rate.</p>
                </x-lazy::tabs.panel>
            </x-lazy::tabs>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Underline Variant"
        description="Minimalist horizontal tabs with a sliding underline and icon support."
        :code="$underlineCode"
    >
        <div class="w-full">
            <x-lazy::tabs variant="underline" default="general">
                <x-lazy::tabs.list>
                    <x-lazy::tabs.tab name="general">
                        <x-slot:icon>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <circle cx="12" cy="12" r="3" />
                                <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.6.77 1 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z" />
                            </svg>
                        </x-slot:icon>
                        General
                    </x-lazy::tabs.tab>
                    <x-lazy::tabs.tab name="members" badge="4">Members</x-lazy::tabs.tab>
                    <x-lazy::tabs.tab name="domains">Domains</x-lazy::tabs.tab>
                </x-lazy::tabs.list>

                <x-lazy::tabs.panel name="general">
                    <p class="text-sm text-secondary">Settings for workspace name, slug, and default timezone.</p>
                </x-lazy::tabs.panel>
                <x-lazy::tabs.panel name="members">
                    <p class="text-sm text-secondary">Manage 4 team members and their access roles.</p>
                </x-lazy::tabs.panel>
                <x-lazy::tabs.panel name="domains">
                    <p class="text-sm text-secondary">Connect custom domains and automatic TLS certificates.</p>
                </x-lazy::tabs.panel>
            </x-lazy::tabs>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Vertical Variant"
        description="Left-aligned vertical tab navigation for settings pages."
        :code="$verticalCode"
    >
        <div class="w-full">
            <x-lazy::tabs variant="vertical" default="profile">
                <x-lazy::tabs.list>
                    <x-lazy::tabs.tab name="profile">Profile</x-lazy::tabs.tab>
                    <x-lazy::tabs.tab name="security">Security</x-lazy::tabs.tab>
                    <x-lazy::tabs.tab name="tokens">API Tokens</x-lazy::tabs.tab>
                </x-lazy::tabs.list>

                <x-lazy::tabs.panel name="profile">
                    <p class="text-sm font-medium text-primary">Profile details</p>
                    <p class="mt-1 text-xs text-secondary">Update your display name, avatar, and primary account email.</p>
                </x-lazy::tabs.panel>
                <x-lazy::tabs.panel name="security">
                    <p class="text-sm font-medium text-primary">Security &amp; 2FA</p>
                    <p class="mt-1 text-xs text-secondary">Enable an authenticator or manage active login sessions.</p>
                </x-lazy::tabs.panel>
                <x-lazy::tabs.panel name="tokens">
                    <p class="text-sm font-medium text-primary">Personal access tokens</p>
                    <p class="mt-1 text-xs text-secondary">Create and revoke API tokens for CI/CD integrations.</p>
                </x-lazy::tabs.panel>
            </x-lazy::tabs>
        </div>
    </x-docs.preview>
</div>
