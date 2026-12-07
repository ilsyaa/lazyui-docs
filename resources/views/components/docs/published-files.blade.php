@props([
    'files' => [],
    'npm' => [],
    'composer' => [],
])

@if ($files !== [] || $npm !== [] || $composer !== [])
    <div class="lazy-surface overflow-hidden rounded-xl bg-card">
        <div class="flex items-center justify-between border-b border-subtle/80 bg-sidebar/60 px-4 py-2.5">
            <span class="text-xs font-medium text-primary">Published Files</span>
            <span class="font-mono text-[11px] text-muted">{{ count($files) }} {{ \Illuminate\Support\Str::plural('file', count($files)) }}</span>
        </div>

        <ul class="divide-y divide-subtle/70">
            @foreach ($files as $file)
                @php
                    $badgeClass = match ($file['type']) {
                        'JS' => 'bg-warning/15 text-warning',
                        'CSS' => 'bg-info/15 text-info',
                        'PHP' => 'bg-accent/15 text-accent-content',
                        default => 'bg-elevated text-secondary',
                    };
                @endphp
                <li class="flex flex-col gap-1 px-4 py-2.5 sm:flex-row sm:items-baseline sm:justify-between sm:gap-4">
                    <div class="flex min-w-0 items-center gap-2">
                        <span class="inline-flex w-11 shrink-0 justify-center rounded px-1.5 py-0.5 font-mono text-[10px] font-medium {{ $badgeClass }}">
                            {{ $file['type'] }}
                        </span>
                        <code class="truncate font-mono text-xs text-primary">{{ $file['path'] }}</code>
                    </div>
                    @if (! empty($file['description']))
                        <span class="text-xs text-secondary sm:text-right">{{ $file['description'] }}</span>
                    @endif
                </li>
            @endforeach
        </ul>

        @if ($npm !== [])
            <div class="border-t border-subtle/80 bg-sidebar/40 px-4 py-3">
                <div class="mb-2 flex items-center justify-between gap-2">
                    <span class="text-[11px] font-medium text-secondary">External NPM Packages (auto-installed by CLI)</span>
                    <span class="font-mono text-[11px] text-muted">{{ count($npm) }} pkg</span>
                </div>
                <div class="flex flex-wrap gap-1.5">
                    @foreach ($npm as $pkg => $version)
                        <code class="rounded-md border border-subtle bg-card px-2 py-0.5 font-mono text-[11px] text-primary">
                            {{ $pkg }}<span class="text-muted">{{ '@' . $version }}</span>
                        </code>
                    @endforeach
                </div>
            </div>
        @endif

        @if ($composer !== [])
            <div class="border-t border-subtle/80 bg-sidebar/40 px-4 py-3">
                <div class="mb-2 flex items-center justify-between gap-2">
                    <span class="text-[11px] font-medium text-secondary">Optional Composer Packages (for Server-Side / SSR)</span>
                    <span class="font-mono text-[11px] text-muted">{{ count($composer) }} pkg</span>
                </div>
                <div class="flex flex-wrap gap-1.5">
                    @foreach ($composer as $pkg => $version)
                        <code class="rounded-md border border-subtle bg-card px-2 py-0.5 font-mono text-[11px] text-primary">
                            {{ $pkg }}<span class="text-muted">{{ ':' . $version }}</span>
                        </code>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endif
