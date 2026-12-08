@php
$invoiceCode = <<<'BLADE'
<x-lazy::repeater
    id="invoice-items"
    name="items"
    label="Invoice Line Items"
    hint="Min 1, max 6 items"
    :min="1"
    :max="6"
    add-label="Add line item"
>
    <x-lazy::repeater.item title="Line Item" :index="0">
        <div class="grid gap-3 sm:grid-cols-12">
            <div class="sm:col-span-6">
                <x-lazy::input label="Description" name="items[0][description]" value="UI Design System License" size="sm" />
            </div>
            <div class="sm:col-span-3">
                <x-lazy::input label="Qty" name="items[0][qty]" type="number" min="1" value="2" size="sm" />
            </div>
            <div class="sm:col-span-3">
                <x-lazy::input label="Unit Price ($)" name="items[0][price]" type="number" min="0" value="490" size="sm" />
            </div>
        </div>
    </x-lazy::repeater.item>

    <x-slot:template>
        <x-lazy::repeater.item title="Line Item">
            <div class="grid gap-3 sm:grid-cols-12">
                <div class="sm:col-span-6">
                    <x-lazy::input label="Description" name="items[__INDEX__][description]" placeholder="Service or product..." size="sm" />
                </div>
                <div class="sm:col-span-3">
                    <x-lazy::input label="Qty" name="items[__INDEX__][qty]" type="number" min="1" value="1" size="sm" />
                </div>
                <div class="sm:col-span-3">
                    <x-lazy::input label="Unit Price ($)" name="items[__INDEX__][price]" type="number" min="0" value="100" size="sm" />
                </div>
            </div>
        </x-lazy::repeater.item>
    </x-slot:template>
</x-lazy::repeater>
BLADE;

$inlineCardCode = <<<'BLADE'
<x-lazy::card title="Environment Variables" description="Compact inline repeater placed cleanly inside a card without nested card chrome.">
    <x-lazy::repeater name="env" variant="inline" :min="1" add-label="Add variable">
        <x-lazy::repeater.item :index="0">
            <div class="grid gap-2 sm:grid-cols-2">
                <x-lazy::input name="env[0][key]" value="APP_URL" placeholder="KEY" size="sm" class="font-mono" />
                <x-lazy::input name="env[0][value]" value="https://lazyui.dev" placeholder="VALUE" size="sm" class="font-mono" />
            </div>
        </x-lazy::repeater.item>

        <x-slot:template>
            <x-lazy::repeater.item>
                <div class="grid gap-2 sm:grid-cols-2">
                    <x-lazy::input name="env[__INDEX__][key]" placeholder="KEY" size="sm" class="font-mono" />
                    <x-lazy::input name="env[__INDEX__][value]" placeholder="VALUE" size="sm" class="font-mono" />
                </div>
            </x-lazy::repeater.item>
        </x-slot:template>
    </x-lazy::repeater>
</x-lazy::card>
BLADE;

$collapsibleCode = <<<'BLADE'
<x-lazy::repeater
    name="links"
    label="Social & External Links"
    collapsible
    :max="5"
    add-label="Add link"
>
    <x-lazy::repeater.item title="Link" :index="0">
        <div class="grid gap-3 sm:grid-cols-2">
            <x-lazy::input label="Platform" name="links[0][label]" value="GitHub" size="sm" />
            <x-lazy::input label="URL" name="links[0][url]" value="https://github.com/ilsyaa/lazyui" size="sm" />
        </div>
    </x-lazy::repeater.item>

    <x-slot:template>
        <x-lazy::repeater.item title="Link">
            <div class="grid gap-3 sm:grid-cols-2">
                <x-lazy::input label="Platform" name="links[__INDEX__][label]" placeholder="Website, X, LinkedIn..." size="sm" />
                <x-lazy::input label="URL" name="links[__INDEX__][url]" placeholder="https://..." size="sm" />
            </div>
        </x-lazy::repeater.item>
    </x-slot:template>
</x-lazy::repeater>
BLADE;
@endphp

<div class="space-y-8">
    <x-docs.preview
        title="Invoice Line Items (Add, Clone, Reorder & Live Total)"
        description="Automatically re-indexes Laravel array names (items[0][...], items[1][...]) on add, clone, remove, or reorder while enforcing min/max limits."
        :code="$invoiceCode"
        bare
    >
        <div class="w-full space-y-4">
            <x-lazy::repeater
                id="docs-repeater-invoice"
                name="items"
                label="Invoice Line Items"
                hint="Min 1, max 6 items"
                :min="1"
                :max="6"
                add-label="Add line item"
            >
                <x-lazy::repeater.item title="Line Item" :index="0">
                    <div class="grid gap-3 sm:grid-cols-12">
                        <div class="sm:col-span-6">
                            <x-lazy::input label="Description" name="items[0][description]" value="UI Design System License" size="sm" />
                        </div>
                        <div class="sm:col-span-3">
                            <x-lazy::input label="Qty" name="items[0][qty]" data-inv-qty type="number" min="1" value="2" size="sm" />
                        </div>
                        <div class="sm:col-span-3">
                            <x-lazy::input label="Unit Price ($)" name="items[0][price]" data-inv-price type="number" min="0" value="490" size="sm" />
                        </div>
                    </div>
                </x-lazy::repeater.item>

                <x-lazy::repeater.item title="Line Item" :index="1">
                    <div class="grid gap-3 sm:grid-cols-12">
                        <div class="sm:col-span-6">
                            <x-lazy::input label="Description" name="items[1][description]" value="Priority Onboarding Support" size="sm" />
                        </div>
                        <div class="sm:col-span-3">
                            <x-lazy::input label="Qty" name="items[1][qty]" data-inv-qty type="number" min="1" value="1" size="sm" />
                        </div>
                        <div class="sm:col-span-3">
                            <x-lazy::input label="Unit Price ($)" name="items[1][price]" data-inv-price type="number" min="0" value="250" size="sm" />
                        </div>
                    </div>
                </x-lazy::repeater.item>

                <x-slot:template>
                    <x-lazy::repeater.item title="Line Item">
                        <div class="grid gap-3 sm:grid-cols-12">
                            <div class="sm:col-span-6">
                                <x-lazy::input label="Description" name="items[__INDEX__][description]" placeholder="Service or product..." size="sm" />
                            </div>
                            <div class="sm:col-span-3">
                                <x-lazy::input label="Qty" name="items[__INDEX__][qty]" data-inv-qty type="number" min="1" value="1" size="sm" />
                            </div>
                            <div class="sm:col-span-3">
                                <x-lazy::input label="Unit Price ($)" name="items[__INDEX__][price]" data-inv-price type="number" min="0" value="100" size="sm" />
                            </div>
                        </div>
                    </x-lazy::repeater.item>
                </x-slot:template>
            </x-lazy::repeater>

            <div class="flex items-center justify-between rounded-xl border border-subtle bg-card px-4 py-3 text-xs">
                <span class="text-secondary">Estimated Subtotal</span>
                <span id="docs-repeater-subtotal" class="font-mono text-sm font-semibold text-primary tabular-nums">$1,230.00</span>
            </div>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Inline Variant (Inside a Card)"
        description="Use variant='inline' when placing a repeater inside an existing <x-lazy::card> or form section so rows stay flat and compact without extra row borders."
        :code="$inlineCardCode"
        bare
    >
        <div class="w-full">
            <x-lazy::card title="Environment Variables" description="Key-value rows placed cleanly inside a single card.">
                <x-lazy::repeater id="docs-repeater-env" name="env" variant="inline" :min="1" add-label="Add variable">
                    <x-lazy::repeater.item :index="0">
                        <div class="grid gap-2 sm:grid-cols-2">
                            <x-lazy::input name="env[0][key]" value="APP_URL" placeholder="KEY" size="sm" class="font-mono" />
                            <x-lazy::input name="env[0][value]" value="https://lazyui.dev" placeholder="VALUE" size="sm" class="font-mono" />
                        </div>
                    </x-lazy::repeater.item>
                    <x-lazy::repeater.item :index="1">
                        <div class="grid gap-2 sm:grid-cols-2">
                            <x-lazy::input name="env[1][key]" value="QUEUE_CONNECTION" placeholder="KEY" size="sm" class="font-mono" />
                            <x-lazy::input name="env[1][value]" value="redis" placeholder="VALUE" size="sm" class="font-mono" />
                        </div>
                    </x-lazy::repeater.item>

                    <x-slot:template>
                        <x-lazy::repeater.item>
                            <div class="grid gap-2 sm:grid-cols-2">
                                <x-lazy::input name="env[__INDEX__][key]" placeholder="KEY" size="sm" class="font-mono" />
                                <x-lazy::input name="env[__INDEX__][value]" placeholder="VALUE" size="sm" class="font-mono" />
                            </div>
                        </x-lazy::repeater.item>
                    </x-slot:template>
                </x-lazy::repeater>
            </x-lazy::card>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Collapsible Rows & Empty State"
        description="Enable collapsible to let users fold long repeatable cards, and allow min=0 to see the built-in empty state."
        :code="$collapsibleCode"
        bare
    >
        <div class="w-full">
            <x-lazy::repeater
                id="docs-repeater-links"
                name="links"
                label="Social & External Links"
                collapsible
                :max="5"
                add-label="Add link"
            >
                <x-lazy::repeater.item title="Link" :index="0">
                    <div class="grid gap-3 sm:grid-cols-2">
                        <x-lazy::input label="Platform" name="links[0][label]" value="GitHub" size="sm" />
                        <x-lazy::input label="URL" name="links[0][url]" value="https://github.com/ilsyaa/lazyui" size="sm" />
                    </div>
                </x-lazy::repeater.item>

                <x-slot:template>
                    <x-lazy::repeater.item title="Link">
                        <div class="grid gap-3 sm:grid-cols-2">
                            <x-lazy::input label="Platform" name="links[__INDEX__][label]" placeholder="Website, X, LinkedIn..." size="sm" />
                            <x-lazy::input label="URL" name="links[__INDEX__][url]" placeholder="https://..." size="sm" />
                        </div>
                    </x-lazy::repeater.item>
                </x-slot:template>
            </x-lazy::repeater>
        </div>
    </x-docs.preview>
</div>

<script>
    (() => {
        const bindInvoiceTotal = () => {
            const repeater = window.LazyRepeater?.get('docs-repeater-invoice');
            const out = document.getElementById('docs-repeater-subtotal');
            if (!repeater || !out || repeater.element.dataset.totalBound === 'true') return;
            repeater.element.dataset.totalBound = 'true';

            const recalc = () => {
                let sum = 0;
                repeater.element.querySelectorAll('[data-repeater-list] > [data-repeater-item]').forEach((row) => {
                    const qty = Number.parseFloat(row.querySelector('[data-inv-qty]')?.value || '0') || 0;
                    const price = Number.parseFloat(row.querySelector('[data-inv-price]')?.value || '0') || 0;
                    sum += qty * price;
                });
                out.textContent = `$${sum.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
            };

            repeater.element.addEventListener('input', recalc);
            repeater.on('change', recalc);
            recalc();
        };

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', bindInvoiceTotal, { once: true });
        } else {
            bindInvoiceTotal();
        }
        document.addEventListener('livewire:navigated', bindInvoiceTotal);
    })();
</script>
