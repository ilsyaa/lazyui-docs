@php
$basicCode = <<<'BLADE'
<x-lazy::table>
    <x-lazy::table.head>
        <x-lazy::table.row>
            <x-lazy::table.heading>Member</x-lazy::table.heading>
            <x-lazy::table.heading>Role</x-lazy::table.heading>
            <x-lazy::table.heading>Department</x-lazy::table.heading>
            <x-lazy::table.heading align="end">Status</x-lazy::table.heading>
        </x-lazy::table.row>
    </x-lazy::table.head>
    <x-lazy::table.body>
        <x-lazy::table.row>
            <x-lazy::table.cell class="font-medium">Alya Putri</x-lazy::table.cell>
            <x-lazy::table.cell muted>Lead Designer</x-lazy::table.cell>
            <x-lazy::table.cell muted>Design</x-lazy::table.cell>
            <x-lazy::table.cell align="end">
                <x-lazy::badge variant="success" dot>Active</x-lazy::badge>
            </x-lazy::table.cell>
        </x-lazy::table.row>
        <x-lazy::table.row selected>
            <x-lazy::table.cell class="font-medium">Raka Pratama</x-lazy::table.cell>
            <x-lazy::table.cell muted>Staff Engineer</x-lazy::table.cell>
            <x-lazy::table.cell muted>Engineering</x-lazy::table.cell>
            <x-lazy::table.cell align="end">
                <x-lazy::badge variant="success" dot>Active</x-lazy::badge>
            </x-lazy::table.cell>
        </x-lazy::table.row>
        <x-lazy::table.row>
            <x-lazy::table.cell class="font-medium">Bima Santoso</x-lazy::table.cell>
            <x-lazy::table.cell muted>QA Engineer</x-lazy::table.cell>
            <x-lazy::table.cell muted>Engineering</x-lazy::table.cell>
            <x-lazy::table.cell align="end">
                <x-lazy::badge variant="warning" dot>Pending</x-lazy::badge>
            </x-lazy::table.cell>
        </x-lazy::table.row>
    </x-lazy::table.body>
</x-lazy::table>
BLADE;

$densityCode = <<<'BLADE'
<x-lazy::table striped bordered compact>
    <x-slot:header>
        <div class="flex items-center justify-between gap-2">
            <span class="text-sm font-medium text-primary">Recent Invoices</span>
            <x-lazy::badge size="xs" variant="info">3 records</x-lazy::badge>
        </div>
    </x-slot:header>

    <x-lazy::table.head>
        <x-lazy::table.row>
            <x-lazy::table.heading sortable sorted="desc">Invoice</x-lazy::table.heading>
            <x-lazy::table.heading sortable>Customer</x-lazy::table.heading>
            <x-lazy::table.heading align="end">Amount</x-lazy::table.heading>
        </x-lazy::table.row>
    </x-lazy::table.head>
    <x-lazy::table.body>
        <x-lazy::table.row>
            <x-lazy::table.cell class="font-mono text-xs">INV-2041</x-lazy::table.cell>
            <x-lazy::table.cell>PT Nusantara Digital</x-lazy::table.cell>
            <x-lazy::table.cell align="end" class="font-mono tabular-nums">$1,240.00</x-lazy::table.cell>
        </x-lazy::table.row>
        <x-lazy::table.row>
            <x-lazy::table.cell class="font-mono text-xs">INV-2040</x-lazy::table.cell>
            <x-lazy::table.cell>Kopi Senja Studio</x-lazy::table.cell>
            <x-lazy::table.cell align="end" class="font-mono tabular-nums">$480.00</x-lazy::table.cell>
        </x-lazy::table.row>
        <x-lazy::table.row>
            <x-lazy::table.cell class="font-mono text-xs">INV-2039</x-lazy::table.cell>
            <x-lazy::table.cell>Garuda Logistics</x-lazy::table.cell>
            <x-lazy::table.cell align="end" class="font-mono tabular-nums">$2,950.00</x-lazy::table.cell>
        </x-lazy::table.row>
    </x-lazy::table.body>

    <x-slot:footer>
        <div class="flex items-center justify-between text-xs text-secondary">
            <span>Showing 1–3 of 18 invoices</span>
            <span class="font-mono text-muted">Page 1 of 6</span>
        </div>
    </x-slot:footer>
</x-lazy::table>
BLADE;

$stickyCode = <<<'BLADE'
<x-lazy::table sticky-header max-height="220px" compact>
    <x-lazy::table.head>
        <x-lazy::table.row>
            <x-lazy::table.heading>#</x-lazy::table.heading>
            <x-lazy::table.heading>Endpoint</x-lazy::table.heading>
            <x-lazy::table.heading align="end">Latency</x-lazy::table.heading>
        </x-lazy::table.row>
    </x-lazy::table.head>
    <x-lazy::table.body>
        @foreach (range(1, 8) as $i)
            <x-lazy::table.row>
                <x-lazy::table.cell muted class="font-mono text-xs">{{ $i }}</x-lazy::table.cell>
                <x-lazy::table.cell class="font-mono text-xs">/api/v1/events/{{ $i }}</x-lazy::table.cell>
                <x-lazy::table.cell align="end" class="font-mono text-xs tabular-nums">{{ 12 + $i * 3 }} ms</x-lazy::table.cell>
            </x-lazy::table.row>
        @endforeach
    </x-lazy::table.body>
</x-lazy::table>
BLADE;

$emptyCode = <<<'BLADE'
<x-lazy::table>
    <x-lazy::table.head>
        <x-lazy::table.row>
            <x-lazy::table.heading>Name</x-lazy::table.heading>
            <x-lazy::table.heading>Email</x-lazy::table.heading>
            <x-lazy::table.heading align="end">Joined</x-lazy::table.heading>
        </x-lazy::table.row>
    </x-lazy::table.head>
    <x-lazy::table.body>
        <x-lazy::table.empty
            colspan="3"
            title="No team members yet"
            description="Invite collaborators to start sharing workspaces and deployments."
        >
            <x-lazy::button size="xs">Invite member</x-lazy::button>
        </x-lazy::table.empty>
    </x-lazy::table.body>
</x-lazy::table>
BLADE;
@endphp

<div class="space-y-8">
    <x-docs.preview
        title="Basic Usage"
        description="Zero-JS composable HTML table with clean surface tokens, row hover, and selected row highlighting."
        :code="$basicCode"
        bare
    >
        <x-lazy::table>
            <x-lazy::table.head>
                <x-lazy::table.row>
                    <x-lazy::table.heading>Member</x-lazy::table.heading>
                    <x-lazy::table.heading>Role</x-lazy::table.heading>
                    <x-lazy::table.heading>Department</x-lazy::table.heading>
                    <x-lazy::table.heading align="end">Status</x-lazy::table.heading>
                </x-lazy::table.row>
            </x-lazy::table.head>
            <x-lazy::table.body>
                <x-lazy::table.row>
                    <x-lazy::table.cell class="font-medium">Alya Putri</x-lazy::table.cell>
                    <x-lazy::table.cell muted>Lead Designer</x-lazy::table.cell>
                    <x-lazy::table.cell muted>Design</x-lazy::table.cell>
                    <x-lazy::table.cell align="end">
                        <x-lazy::badge variant="success" dot>Active</x-lazy::badge>
                    </x-lazy::table.cell>
                </x-lazy::table.row>
                <x-lazy::table.row selected>
                    <x-lazy::table.cell class="font-medium">Raka Pratama</x-lazy::table.cell>
                    <x-lazy::table.cell muted>Staff Engineer</x-lazy::table.cell>
                    <x-lazy::table.cell muted>Engineering</x-lazy::table.cell>
                    <x-lazy::table.cell align="end">
                        <x-lazy::badge variant="success" dot>Active</x-lazy::badge>
                    </x-lazy::table.cell>
                </x-lazy::table.row>
                <x-lazy::table.row>
                    <x-lazy::table.cell class="font-medium">Bima Santoso</x-lazy::table.cell>
                    <x-lazy::table.cell muted>QA Engineer</x-lazy::table.cell>
                    <x-lazy::table.cell muted>Engineering</x-lazy::table.cell>
                    <x-lazy::table.cell align="end">
                        <x-lazy::badge variant="warning" dot>Pending</x-lazy::badge>
                    </x-lazy::table.cell>
                </x-lazy::table.row>
            </x-lazy::table.body>
        </x-lazy::table>
    </x-docs.preview>

    <x-docs.preview
        title="Striped, Bordered, Compact & Header/Footer Slots"
        description="Combine striped, bordered, compact, sortable headings, and header/footer slots (ideal for Laravel pagination links)."
        :code="$densityCode"
        bare
    >
        <x-lazy::table striped bordered compact>
            <x-slot:header>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-sm font-medium text-primary">Recent Invoices</span>
                    <x-lazy::badge size="xs" variant="info">3 records</x-lazy::badge>
                </div>
            </x-slot:header>

            <x-lazy::table.head>
                <x-lazy::table.row>
                    <x-lazy::table.heading sortable sorted="desc">Invoice</x-lazy::table.heading>
                    <x-lazy::table.heading sortable>Customer</x-lazy::table.heading>
                    <x-lazy::table.heading align="end">Amount</x-lazy::table.heading>
                </x-lazy::table.row>
            </x-lazy::table.head>
            <x-lazy::table.body>
                <x-lazy::table.row>
                    <x-lazy::table.cell class="font-mono text-xs">INV-2041</x-lazy::table.cell>
                    <x-lazy::table.cell>PT Nusantara Digital</x-lazy::table.cell>
                    <x-lazy::table.cell align="end" class="font-mono tabular-nums">$1,240.00</x-lazy::table.cell>
                </x-lazy::table.row>
                <x-lazy::table.row>
                    <x-lazy::table.cell class="font-mono text-xs">INV-2040</x-lazy::table.cell>
                    <x-lazy::table.cell>Kopi Senja Studio</x-lazy::table.cell>
                    <x-lazy::table.cell align="end" class="font-mono tabular-nums">$480.00</x-lazy::table.cell>
                </x-lazy::table.row>
                <x-lazy::table.row>
                    <x-lazy::table.cell class="font-mono text-xs">INV-2039</x-lazy::table.cell>
                    <x-lazy::table.cell>Garuda Logistics</x-lazy::table.cell>
                    <x-lazy::table.cell align="end" class="font-mono tabular-nums">$2,950.00</x-lazy::table.cell>
                </x-lazy::table.row>
            </x-lazy::table.body>

            <x-slot:footer>
                <div class="flex items-center justify-between text-xs text-secondary">
                    <span>Showing 1–3 of 18 invoices</span>
                    <span class="font-mono text-muted">Page 1 of 6</span>
                </div>
            </x-slot:footer>
        </x-lazy::table>
    </x-docs.preview>

    <x-docs.preview
        title="Sticky Header & Scrollable Height"
        description="Set sticky-header and max-height to keep column headings pinned while scrolling long lists."
        :code="$stickyCode"
        bare
    >
        <x-lazy::table sticky-header max-height="220px" compact>
            <x-lazy::table.head>
                <x-lazy::table.row>
                    <x-lazy::table.heading>#</x-lazy::table.heading>
                    <x-lazy::table.heading>Endpoint</x-lazy::table.heading>
                    <x-lazy::table.heading align="end">Latency</x-lazy::table.heading>
                </x-lazy::table.row>
            </x-lazy::table.head>
            <x-lazy::table.body>
                @foreach (range(1, 8) as $i)
                    <x-lazy::table.row>
                        <x-lazy::table.cell muted class="font-mono text-xs">{{ $i }}</x-lazy::table.cell>
                        <x-lazy::table.cell class="font-mono text-xs">/api/v1/events/{{ $i }}</x-lazy::table.cell>
                        <x-lazy::table.cell align="end" class="font-mono text-xs tabular-nums">{{ 12 + $i * 3 }} ms</x-lazy::table.cell>
                    </x-lazy::table.row>
                @endforeach
            </x-lazy::table.body>
        </x-lazy::table>
    </x-docs.preview>

    <x-docs.preview
        title="Empty State"
        description="Render <x-lazy::table.empty> inside @empty with an icon, title, description, and optional CTA button."
        :code="$emptyCode"
        bare
    >
        <x-lazy::table>
            <x-lazy::table.head>
                <x-lazy::table.row>
                    <x-lazy::table.heading>Name</x-lazy::table.heading>
                    <x-lazy::table.heading>Email</x-lazy::table.heading>
                    <x-lazy::table.heading align="end">Joined</x-lazy::table.heading>
                </x-lazy::table.row>
            </x-lazy::table.head>
            <x-lazy::table.body>
                <x-lazy::table.empty
                    colspan="3"
                    title="No team members yet"
                    description="Invite collaborators to start sharing workspaces and deployments."
                >
                    <x-lazy::button size="xs">Invite member</x-lazy::button>
                </x-lazy::table.empty>
            </x-lazy::table.body>
        </x-lazy::table>
    </x-docs.preview>
</div>
