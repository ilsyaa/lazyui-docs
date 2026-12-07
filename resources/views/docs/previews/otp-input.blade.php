@php
$basicCode = <<<'BLADE'
<x-lazy::otp-input
    name="otp"
    label="Verification code"
    hint="Enter or paste the 6-digit code sent to your email."
    required
/>
BLADE;

$separatorCode = <<<'BLADE'
{{-- Grouped 3-3 with hyphen separator --}}
<x-lazy::otp-input
    name="security_code"
    label="Authenticator code"
    separator-at="3"
    value="482910"
>
    <x-slot:labelTrailing>
        <button type="button" class="text-xs font-medium text-accent-content hover:underline">Resend code</button>
    </x-slot:labelTrailing>
</x-lazy::otp-input>

{{-- Filled variant + Large size --}}
<x-lazy::otp-input
    name="filled_otp"
    label="Filled & Large"
    variant="filled"
    size="lg"
    length="4"
/>
BLADE;

$pinCode = <<<'BLADE'
{{-- Alphanumeric uppercase license / voucher code --}}
<x-lazy::otp-input
    name="invite_code"
    label="Invite code (Alphanumeric)"
    type="alphanumeric"
    uppercase
    length="6"
    separator-at="3"
    value="LZ9A2K"
/>

{{-- Masked 4-digit PIN --}}
<x-lazy::otp-input
    name="pin"
    label="Transaction PIN (Masked)"
    length="4"
    mask
    value="1234"
/>
BLADE;

$eventCode = <<<'BLADE'
<x-lazy::otp-input
    id="docs-otp-live"
    name="live_otp"
    label="Try typing or pasting 482910"
    separator-at="3"
/>

<script>
    document.getElementById('docs-otp-live')?.addEventListener('lazy-otp-complete', (e) => {
        LazyToast.success(`Code entered: ${e.detail.value}`);
    });
</script>
BLADE;
@endphp

<div class="space-y-8">
    <x-docs.preview
        title="Basic Usage"
        description="Standard 6-digit numeric OTP input with auto-advance, backspace navigation, and full-code paste support."
        :code="$basicCode"
    >
        <div class="w-full max-w-sm">
            <x-lazy::otp-input
                name="demo_otp_basic"
                label="Verification code"
                hint="Enter or paste the 6-digit code sent to your email."
                required
            />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Separator, Label Trailing & Variants"
        description="Group digits visually with separator-at, add a Resend link via labelTrailing, or switch between outline and filled variants."
        :code="$separatorCode"
    >
        <div class="w-full max-w-sm space-y-5">
            <x-lazy::otp-input
                name="demo_otp_sep"
                label="Authenticator code"
                separator-at="3"
                value="482910"
            >
                <x-slot:labelTrailing>
                    <button type="button" onclick="LazyToast.info('New verification code sent.')" class="cursor-pointer text-xs font-medium text-accent-content hover:underline">
                        Resend code
                    </button>
                </x-slot:labelTrailing>
            </x-lazy::otp-input>

            <x-lazy::otp-input
                name="demo_otp_filled"
                label="Filled & Large"
                variant="filled"
                size="lg"
                length="4"
            />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Alphanumeric & Masked PIN"
        description="Allow uppercase letters for invite/voucher codes or mask digits as a password for sensitive PINs."
        :code="$pinCode"
    >
        <div class="w-full max-w-sm space-y-5">
            <x-lazy::otp-input
                name="demo_otp_alpha"
                label="Invite code (Alphanumeric)"
                type="alphanumeric"
                uppercase
                length="6"
                separator-at="3"
                value="LZ9A2K"
            />

            <x-lazy::otp-input
                name="demo_otp_pin"
                label="Transaction PIN (Masked)"
                length="4"
                mask
                value="1234"
            />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Completion Event & JS API"
        description="Listen for lazy-otp-complete to trigger verification or clear programmatically via LazyOtpInput."
        :code="$eventCode"
    >
        <div class="w-full max-w-sm space-y-3">
            <x-lazy::otp-input
                id="docs-otp-live"
                name="demo_otp_live"
                label="Try typing or pasting 482910"
                separator-at="3"
            />
            <div class="flex items-center justify-between gap-2">
                <span id="docs-otp-status" class="font-mono text-xs text-secondary">Waiting for 6 digits...</span>
                <x-lazy::button size="xs" variant="ghost" onclick="LazyOtpInput.clear('docs-otp-live')">Clear</x-lazy::button>
            </div>
        </div>
    </x-docs.preview>
</div>

<script>
    (() => {
        const bindOtpDemo = () => {
            const el = document.getElementById('docs-otp-live');
            const status = document.getElementById('docs-otp-status');
            if (!el || el.dataset.demoBound === 'true') return;
            el.dataset.demoBound = 'true';

            el.addEventListener('lazy-otp-change', (e) => {
                if (status) {
                    status.textContent = e.detail.value ? `Value: "${e.detail.value}" (${e.detail.value.length}/6)` : 'Waiting for 6 digits...';
                }
            });

            el.addEventListener('lazy-otp-complete', (e) => {
                window.LazyToast?.success(`Code entered: ${e.detail.value}`);
            });
        };

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', bindOtpDemo);
        } else {
            bindOtpDemo();
        }
        document.addEventListener('livewire:navigated', bindOtpDemo);
    })();
</script>
