@props([
    'variant' => 'props',
    'title' => null,
    'rows' => [],
])

@if ($rows !== [])
    <div class="space-y-2.5">
        @if ($title)
            <h3 class="font-mono text-xs font-medium text-primary">{{ $title }}</h3>
        @endif

        <div class="lazy-surface overflow-hidden rounded-xl bg-card">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-xs">
                    <thead>
                        <tr class="border-b border-subtle/80 bg-sidebar/60 text-[11px] font-medium text-muted">
                            @if ($variant === 'props')
                                <th class="px-4 py-2.5 whitespace-nowrap">Prop</th>
                                <th class="px-4 py-2.5 whitespace-nowrap">Type</th>
                                <th class="px-4 py-2.5 whitespace-nowrap">Default</th>
                                <th class="px-4 py-2.5">Description</th>
                            @elseif ($variant === 'slots')
                                <th class="px-4 py-2.5 whitespace-nowrap">Slot</th>
                                <th class="px-4 py-2.5">Description</th>
                            @elseif ($variant === 'events')
                                <th class="px-4 py-2.5 whitespace-nowrap">Event / Type</th>
                                <th class="px-4 py-2.5 whitespace-nowrap">Payload / Detail</th>
                                <th class="px-4 py-2.5">Description</th>
                            @elseif ($variant === 'methods')
                                <th class="px-4 py-2.5 whitespace-nowrap">Method</th>
                                <th class="px-4 py-2.5 whitespace-nowrap">Signature</th>
                                <th class="px-4 py-2.5">Description</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-subtle/70">
                        @foreach ($rows as $row)
                            <tr class="align-top transition-colors hover:bg-elevated/35">
                                @if ($variant === 'props')
                                    <td class="px-4 py-2.5 whitespace-nowrap">
                                        <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-[11px] font-medium text-primary">{{ $row['name'] }}</code>
                                    </td>
                                    <td class="px-4 py-2.5 whitespace-nowrap">
                                        <code class="font-mono text-[11px] text-accent-content">{{ $row['type'] }}</code>
                                    </td>
                                    <td class="px-4 py-2.5 whitespace-nowrap">
                                        <code class="font-mono text-[11px] text-muted">{{ $row['default'] }}</code>
                                    </td>
                                    <td class="px-4 py-2.5 leading-relaxed text-secondary">{{ $row['description'] }}</td>
                                @elseif ($variant === 'slots')
                                    <td class="px-4 py-2.5 whitespace-nowrap">
                                        <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-[11px] font-medium text-primary">{{ $row['name'] }}</code>
                                    </td>
                                    <td class="px-4 py-2.5 leading-relaxed text-secondary">{{ $row['description'] }}</td>
                                @elseif ($variant === 'events')
                                    <td class="px-4 py-2.5 whitespace-nowrap">
                                        <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-[11px] font-medium text-primary">{{ $row['name'] }}</code>
                                    </td>
                                    <td class="px-4 py-2.5">
                                        <code class="font-mono text-[11px] text-muted">{{ $row['detail'] ?? '—' }}</code>
                                    </td>
                                    <td class="px-4 py-2.5 leading-relaxed text-secondary">{{ $row['description'] }}</td>
                                @elseif ($variant === 'methods')
                                    <td class="px-4 py-2.5 whitespace-nowrap">
                                        <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-[11px] font-medium text-primary">{{ $row['name'] }}</code>
                                    </td>
                                    <td class="px-4 py-2.5 whitespace-nowrap">
                                        <code class="font-mono text-[11px] text-muted">{{ $row['signature'] ?? '()' }}</code>
                                    </td>
                                    <td class="px-4 py-2.5 leading-relaxed text-secondary">{{ $row['description'] }}</td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif
