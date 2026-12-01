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
        <p class="text-sm text-secondary">Ringkasan status produksi dan health check layanan.</p>
    </x-lazy::tabs.panel>
    <x-lazy::tabs.panel name="deployments">
        <p class="text-sm text-secondary">Daftar 12 deployment terbaru beserta commit hash.</p>
    </x-lazy::tabs.panel>
    <x-lazy::tabs.panel name="analytics">
        <p class="text-sm text-secondary">Metrik latensi p95, throughput, dan error rate.</p>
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
        <p class="text-sm text-secondary">Pengaturan nama workspace, slug, dan zona waktu default.</p>
    </x-lazy::tabs.panel>
    <x-lazy::tabs.panel name="members">
        <p class="text-sm text-secondary">Kelola 4 anggota tim dan peran akses mereka.</p>
    </x-lazy::tabs.panel>
    <x-lazy::tabs.panel name="domains">
        <p class="text-sm text-secondary">Hubungkan custom domain dan sertifikat TLS otomatis.</p>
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
        <p class="mt-1 text-xs text-secondary">Ubah nama tampilan, avatar, dan email utama akunmu.</p>
    </x-lazy::tabs.panel>
    <x-lazy::tabs.panel name="security">
        <p class="text-sm font-medium text-primary">Security &amp; 2FA</p>
        <p class="mt-1 text-xs text-secondary">Aktifkan autentikator atau kelola sesi login aktif.</p>
    </x-lazy::tabs.panel>
    <x-lazy::tabs.panel name="tokens">
        <p class="text-sm font-medium text-primary">Personal access tokens</p>
        <p class="mt-1 text-xs text-secondary">Buat dan cabut token API untuk integrasi CI/CD.</p>
    </x-lazy::tabs.panel>
</x-lazy::tabs>
BLADE;
@endphp

<div class="mb-10 space-y-8">
    <x-docs.preview
        title="Pill Variant (Default)"
        description="Varian segmented pill dengan indikator aktif meluncur halus, badge count, dan status disabled."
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
                    <p class="text-sm text-secondary">Ringkasan status produksi dan health check layanan.</p>
                </x-lazy::tabs.panel>
                <x-lazy::tabs.panel name="deployments">
                    <p class="text-sm text-secondary">Daftar 12 deployment terbaru beserta commit hash.</p>
                </x-lazy::tabs.panel>
                <x-lazy::tabs.panel name="analytics">
                    <p class="text-sm text-secondary">Metrik latensi p95, throughput, dan error rate.</p>
                </x-lazy::tabs.panel>
            </x-lazy::tabs>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Underline Variant"
        description="Tab horizontal minimalis dengan garis bawah meluncur dan dukungan ikon."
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
                    <p class="text-sm text-secondary">Pengaturan nama workspace, slug, dan zona waktu default.</p>
                </x-lazy::tabs.panel>
                <x-lazy::tabs.panel name="members">
                    <p class="text-sm text-secondary">Kelola 4 anggota tim dan peran akses mereka.</p>
                </x-lazy::tabs.panel>
                <x-lazy::tabs.panel name="domains">
                    <p class="text-sm text-secondary">Hubungkan custom domain dan sertifikat TLS otomatis.</p>
                </x-lazy::tabs.panel>
            </x-lazy::tabs>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Vertical Variant"
        description="Navigasi tab vertikal di sisi kiri untuk halaman pengaturan."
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
                    <p class="mt-1 text-xs text-secondary">Ubah nama tampilan, avatar, dan email utama akunmu.</p>
                </x-lazy::tabs.panel>
                <x-lazy::tabs.panel name="security">
                    <p class="text-sm font-medium text-primary">Security &amp; 2FA</p>
                    <p class="mt-1 text-xs text-secondary">Aktifkan autentikator atau kelola sesi login aktif.</p>
                </x-lazy::tabs.panel>
                <x-lazy::tabs.panel name="tokens">
                    <p class="text-sm font-medium text-primary">Personal access tokens</p>
                    <p class="mt-1 text-xs text-secondary">Buat dan cabut token API untuk integrasi CI/CD.</p>
                </x-lazy::tabs.panel>
            </x-lazy::tabs>
        </div>
    </x-docs.preview>
</div>
