@extends('presets.sidebar-inset.layouts.app')

@section('title', 'All users — Admin')

@section('breadcrumb')
    <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-muted">
        <span>Users</span>
        <svg class="size-3 text-muted/60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m9 18 6-6-6-6" />
        </svg>
        <span class="font-medium text-primary">All users</span>
    </nav>
@endsection

@section('content')
    @php
        $users = \App\Models\User::query()
            ->with('department:id,name')
            ->orderBy('id')
            ->limit(40)
            ->get();

        $totalUsers = \App\Models\User::count();

        $pastelSquares = [
            'bg-amber-200 text-zinc-900',
            'bg-orange-200 text-zinc-900',
            'bg-violet-200 text-zinc-900',
            'bg-emerald-200 text-zinc-900',
            'bg-sky-200 text-zinc-900',
            'bg-rose-200 text-zinc-900',
        ];
    @endphp

    <div class="space-y-6">
        {{-- Page Header --}}
        <div class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h1 class="text-xl font-semibold tracking-tight text-primary">All users</h1>
                <span class="text-xs text-muted">Showing {{ $users->count() }} of {{ number_format($totalUsers) }} users</span>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-4">
                    {{-- Avatar Stack --}}
                    <div class="flex items-center -space-x-2">
                        @foreach ($users->take(4) as $stackUser)
                            <img
                                src="https://ui-avatars.com/api/?name={{ urlencode($stackUser->name) }}&background=3f3f46&color=ffffff&size=64"
                                alt="{{ $stackUser->name }}"
                                class="size-7 rounded-full object-cover ring-2 ring-canvas"
                            >
                        @endforeach
                        @if ($totalUsers > 4)
                            <span class="inline-flex h-7 min-w-7 items-center justify-center rounded-full bg-elevated px-2 text-[11px] font-medium text-secondary ring-2 ring-canvas tabular-nums">
                                +{{ $totalUsers - 4 > 99 ? '99+' : $totalUsers - 4 }}
                            </span>
                        @endif
                    </div>

                    <x-lazy::switch id="preset-show-active" size="sm" label="Show active only" />
                </div>

                <div class="flex items-center gap-2">
                    <x-lazy::button variant="primary" size="sm" class="whitespace-nowrap">
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="size-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 5v14M5 12h14" />
                            </svg>
                            <span>New user</span>
                        </span>
                    </x-lazy::button>
                </div>
            </div>
        </div>

        {{-- Users DataTable --}}
        <x-lazy::datatable
            id="preset-users-table"
            density="compact"
            :page-length="10"
            :length-menu="[10, 25, 40]"
            search-placeholder="Search users..."
            selectable
            column-toggle
            :bulk-actions="[
                ['label' => 'Activate', 'action' => 'activate'],
                ['label' => 'Remove', 'action' => 'delete', 'variant' => 'danger'],
            ]"
        >
            <thead>
                <tr>
                    <th>User</th>
                    <th>Status</th>
                    <th>Progress</th>
                    <th>Role</th>
                    <th>Department</th>
                    <th>Joined</th>
                    <th class="text-right">Salary</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $index => $user)
                    @php
                        $initial = strtoupper(substr($user->name, 0, 1));
                        $squareClass = $pastelSquares[$index % count($pastelSquares)];

                        $status = $user->status ?? 'active';
                        $statusVariant = match ($status) {
                            'active' => 'success',
                            'pending' => 'warning',
                            default => 'danger',
                        };

                        $progress = match ($status) {
                            'active' => 68 + (($user->id * 7) % 33),
                            'pending' => 35 + (($user->id * 11) % 35),
                            default => 12 + (($user->id * 5) % 28),
                        };

                        $barColor = match (true) {
                            $progress >= 70 => 'bg-success',
                            $progress >= 40 => 'bg-warning',
                            default => 'bg-danger',
                        };

                        $role = $user->role ?? 'Viewer';
                        $roleVariant = match ($role) {
                            'Admin' => 'accent',
                            'Engineer' => 'info',
                            'Designer' => 'default',
                            'Reviewer' => 'warning',
                            'Editor' => 'success',
                            default => 'default',
                        };
                    @endphp
                    <tr data-user-status="{{ $status }}">
                        <td>
                            <div class="flex items-center gap-3">
                                <span class="inline-flex size-8 shrink-0 items-center justify-center rounded-lg text-xs font-semibold {{ $squareClass }}">
                                    {{ $initial }}
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-medium text-primary">{{ $user->name }}</p>
                                    <p class="truncate font-mono text-[11px] text-muted">USR-{{ 1000 + $user->id }}</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <x-lazy::badge :variant="$statusVariant" dot size="sm">
                                {{ ucfirst($status) }}
                            </x-lazy::badge>
                        </td>
                        <td>
                            <div class="flex items-center gap-2.5">
                                <div class="h-1.5 w-20 overflow-hidden rounded-full bg-elevated">
                                    <div class="h-full rounded-full {{ $barColor }}" style="width: {{ $progress }}%"></div>
                                </div>
                                <span class="text-xs text-muted tabular-nums">{{ $progress }}%</span>
                            </div>
                        </td>
                        <td>
                            <x-lazy::badge :variant="$roleVariant" size="sm">
                                {{ $role }}
                            </x-lazy::badge>
                        </td>
                        <td class="text-xs text-secondary">
                            {{ $user->department?->name ?? 'General' }}
                        </td>
                        <td class="text-xs text-muted tabular-nums">
                            {{ ($user->joined_at ?? $user->created_at)?->format('M j, Y') ?? '—' }}
                        </td>
                        <td class="text-right text-xs font-medium text-primary tabular-nums">
                            ${{ number_format((float) ($user->salary ?? 0)) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </x-lazy::datatable>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('change', (e) => {
                if (e.target?.id !== 'preset-show-active') return;
                const tableEl = document.getElementById('preset-users-table');
                const dt = window.LazyUI?.datatable?.getInstance?.(tableEl)?.dt;
                if (!dt) return;
                dt.column(2).search(e.target.checked ? 'Active' : '').draw();
            });
        </script>
    @endpush
@endsection
