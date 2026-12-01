@php
$usageCode = <<<'BLADE'
<x-lazy::accordion>
    <x-lazy::accordion.item title="How does LazyUI publish components?" open>
        Komponen disalin langsung ke folder resources/views/lazy-components/ menggunakan Artisan sehingga kamu bebas memodifikasi kode Blade, CSS, dan JS-nya kapan saja.
    </x-lazy::accordion.item>

    <x-lazy::accordion.item title="Does it work with Livewire wire:navigate?">
        Ya. Seluruh komponen interaktif memakai delegated event listener (LazyUI.on) dan hook livewire:navigated sehingga aman saat DOM di-swap.
    </x-lazy::accordion.item>

    <x-lazy::accordion.item title="Can I customize the theme & surface style?">
        Semua komponen memakai semantic tokens dari theme.css dan otomatis beradaptasi dengan mode Light/Dark serta Shadow/Border/Flat.
    </x-lazy::accordion.item>
</x-lazy::accordion>
BLADE;

$separatedCode = <<<'BLADE'
<x-lazy::accordion variant="separated" multiple icon-type="plus">
    <x-lazy::accordion.item
        title="Automated daily backups"
        description="Encrypted snapshots stored across 2 availability zones."
        open
    >
        Backup dijalankan setiap pukul 02:00 UTC dan disimpan selama 30 hari terakhir.
    </x-lazy::accordion.item>

    <x-lazy::accordion.item
        title="Custom domain & TLS certificates"
        description="Zero-config HTTPS provisioning via Let's Encrypt."
    >
        Cukup arahkan CNAME ke edge endpoint dan sertifikat TLS akan terbit otomatis dalam hitungan detik.
    </x-lazy::accordion.item>
</x-lazy::accordion>
BLADE;

$ghostCode = <<<'BLADE'
<x-lazy::accordion variant="ghost" icon-position="left">
    <x-lazy::accordion.item title="Environment variables" open>
        <x-slot:icon>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10" />
            </svg>
        </x-slot:icon>
        Secrets dienkripsi dengan AES-256 dan hanya didekripsi saat container boot.
    </x-lazy::accordion.item>

    <x-lazy::accordion.item title="Build cache & artifacts">
        <x-slot:icon>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
            </svg>
        </x-slot:icon>
        Dependency composer dan npm di-cache antar-build untuk mempercepat deployment.
    </x-lazy::accordion.item>

    <x-lazy::accordion.item title="Enterprise audit logs" disabled>
        Tersedia pada paket Enterprise.
    </x-lazy::accordion.item>
</x-lazy::accordion>
BLADE;
@endphp

<div class="mb-10 space-y-8">
    <x-docs.preview
        title="Usage (Grouped Card)"
        description="Varian default menampilkan semua item dalam satu kartu terpadu; membuka item baru otomatis menutup item sebelumnya."
        :code="$usageCode"
    >
        <div class="w-full">
            <x-lazy::accordion>
                <x-lazy::accordion.item title="How does LazyUI publish components?" open>
                    Komponen disalin langsung ke folder <code class="text-xs text-primary">resources/views/lazy-components/</code> menggunakan Artisan sehingga kamu bebas memodifikasi kode Blade, CSS, dan JS-nya kapan saja.
                </x-lazy::accordion.item>

                <x-lazy::accordion.item title="Does it work with Livewire wire:navigate?">
                    Ya. Seluruh komponen interaktif memakai delegated event listener (<code class="text-xs text-primary">LazyUI.on</code>) dan hook <code class="text-xs text-primary">livewire:navigated</code> sehingga aman saat DOM di-swap.
                </x-lazy::accordion.item>

                <x-lazy::accordion.item title="Can I customize the theme & surface style?">
                    Semua komponen memakai semantic tokens dari <code class="text-xs text-primary">theme.css</code> dan otomatis beradaptasi dengan mode Light/Dark serta Shadow/Border/Flat.
                </x-lazy::accordion.item>
            </x-lazy::accordion>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Separated, Multiple & Plus Icon"
        description="Gunakan variant='separated', multiple, dan icon-type='plus' untuk kartu terpisah yang bisa dibuka bersamaan."
        :code="$separatedCode"
    >
        <div class="w-full">
            <x-lazy::accordion variant="separated" multiple icon-type="plus">
                <x-lazy::accordion.item
                    title="Automated daily backups"
                    description="Encrypted snapshots stored across 2 availability zones."
                    open
                >
                    Backup dijalankan setiap pukul 02:00 UTC dan disimpan selama 30 hari terakhir.
                </x-lazy::accordion.item>

                <x-lazy::accordion.item
                    title="Custom domain & TLS certificates"
                    description="Zero-config HTTPS provisioning via Let's Encrypt."
                >
                    Cukup arahkan CNAME ke edge endpoint dan sertifikat TLS akan terbit otomatis dalam hitungan detik.
                </x-lazy::accordion.item>
            </x-lazy::accordion>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Ghost Variant, Left Indicator & Icons"
        description="Varian ghost tanpa kartu luar dengan indikator di kiri, slot icon, dan item disabled."
        :code="$ghostCode"
    >
        <div class="w-full">
            <x-lazy::accordion variant="ghost" icon-position="left">
                <x-lazy::accordion.item title="Environment variables" open>
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10" />
                        </svg>
                    </x-slot:icon>
                    Secrets dienkripsi dengan AES-256 dan hanya didekripsi saat container boot.
                </x-lazy::accordion.item>

                <x-lazy::accordion.item title="Build cache & artifacts">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                        </svg>
                    </x-slot:icon>
                    Dependency composer dan npm di-cache antar-build untuk mempercepat deployment.
                </x-lazy::accordion.item>

                <x-lazy::accordion.item title="Enterprise audit logs" disabled>
                    Tersedia pada paket Enterprise.
                </x-lazy::accordion.item>
            </x-lazy::accordion>
        </div>
    </x-docs.preview>
</div>
