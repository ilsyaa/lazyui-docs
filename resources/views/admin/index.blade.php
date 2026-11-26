@extends('admin.layouts.app')

@section('title', 'Overview — ' . ucfirst('admin'))
@section('breadcrumb', 'overview')

@section('content')
    {{-- Page Header --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-primary">Overview</h1>
            <p class="mt-1 text-sm text-secondary">Monitor workspace activity, pending approvals, and key metrics.</p>
        </div>

        <div class="flex items-center gap-2">
            <button
                type="button"
                class="inline-flex items-center justify-center rounded-lg border border-subtle bg-elevated px-3.5 py-2 text-sm font-medium text-primary transition-colors hover:border-secondary/50"
            >
                Export
            </button>
            <button
                type="button"
                class="inline-flex items-center justify-center rounded-lg bg-accent px-3.5 py-2 text-sm font-medium text-accent-foreground transition-opacity hover:opacity-90"
            >
                New Action
            </button>
        </div>
    </div>

    {{-- Metrics Row --}}
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-xl border border-subtle bg-card p-4">
            <div class="flex items-center justify-between text-xs text-secondary">
                <span>Active Users</span>
                <span class="rounded bg-success/10 px-1.5 py-0.5 font-medium text-success">+12.4%</span>
            </div>
            <p class="mt-2 text-2xl font-semibold tracking-tight text-primary">2,840</p>
            <p class="mt-1 text-xs text-muted">Compared to last 30 days</p>
        </div>

        <div class="rounded-xl border border-subtle bg-card p-4">
            <div class="flex items-center justify-between text-xs text-secondary">
                <span>Revenue</span>
                <span class="rounded bg-success/10 px-1.5 py-0.5 font-medium text-success">+8.1%</span>
            </div>
            <p class="mt-2 text-2xl font-semibold tracking-tight text-primary">$48,920</p>
            <p class="mt-1 text-xs text-muted">Net settled volume</p>
        </div>

        <div class="rounded-xl border border-subtle bg-card p-4">
            <div class="flex items-center justify-between text-xs text-secondary">
                <span>Pending Reviews</span>
                <span class="rounded bg-warning/10 px-1.5 py-0.5 font-medium text-warning">Action</span>
            </div>
            <p class="mt-2 text-2xl font-semibold tracking-tight text-primary">4</p>
            <p class="mt-1 text-xs text-muted">Waiting for approval</p>
        </div>

        <div class="rounded-xl border border-subtle bg-card p-4">
            <div class="flex items-center justify-between text-xs text-secondary">
                <span>System Uptime</span>
                <span class="inline-flex items-center gap-1 text-success">
                    <span class="size-1.5 rounded-full bg-success"></span>
                    Healthy
                </span>
            </div>
            <p class="mt-2 text-2xl font-semibold tracking-tight text-primary">99.98%</p>
            <p class="mt-1 text-xs text-muted">All services operational</p>
        </div>
    </div>

    {{-- Main Split: Table + Action Inspector (inspired by reference) --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        {{-- Left: Recent Activity Table --}}
        <section class="overflow-hidden rounded-xl border border-subtle bg-card xl:col-span-2">
            <div class="flex items-center justify-between border-b border-subtle px-5 py-3.5">
                <div>
                    <h2 class="text-sm font-semibold text-primary">Recent Requests</h2>
                    <p class="text-xs text-secondary">4 items ready for review</p>
                </div>
                <span class="rounded-md border border-subtle bg-elevated px-2 py-1 text-xs text-secondary">Today</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-subtle text-xs text-muted">
                        <tr>
                            <th class="px-5 py-3 font-medium">Item</th>
                            <th class="px-5 py-3 font-medium">Owner</th>
                            <th class="px-5 py-3 font-medium">Status</th>
                            <th class="px-5 py-3 text-right font-medium">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-subtle">
                        <tr class="transition-colors hover:bg-elevated/50">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-2.5">
                                    <span class="font-medium text-primary">Production Deploy #412</span>
                                    <span class="rounded bg-elevated px-1.5 py-0.5 text-xs text-secondary">Priority</span>
                                </div>
                                <p class="text-xs text-muted">us-east-1 • Automated check passed</p>
                            </td>
                            <td class="px-5 py-3.5 text-secondary">Ilham</td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-warning/10 px-2 py-0.5 text-xs font-medium text-warning">
                                    <span class="size-1.5 rounded-full bg-warning"></span>
                                    Needs OK
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right font-mono text-xs text-primary">$25 / mo</td>
                        </tr>
                        <tr class="transition-colors hover:bg-elevated/50">
                            <td class="px-5 py-3.5">
                                <p class="font-medium text-primary">Database Snapshot Sync</p>
                                <p class="text-xs text-muted">Backup cluster • 6 min ago</p>
                            </td>
                            <td class="px-5 py-3.5 text-secondary">System</td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-success/10 px-2 py-0.5 text-xs font-medium text-success">
                                    <span class="size-1.5 rounded-full bg-success"></span>
                                    Completed
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right font-mono text-xs text-secondary">None</td>
                        </tr>
                        <tr class="transition-colors hover:bg-elevated/50">
                            <td class="px-5 py-3.5">
                                <p class="font-medium text-primary">Stripe Webhook Rotation</p>
                                <p class="text-xs text-muted">Billing gateway • 18 min ago</p>
                            </td>
                            <td class="px-5 py-3.5 text-secondary">Maya</td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-danger/10 px-2 py-0.5 text-xs font-medium text-danger">
                                    <span class="size-1.5 rounded-full bg-danger"></span>
                                    Expiring
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right font-mono text-xs text-primary">$15 / mo</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Right: Action Confirmation Card --}}
        <aside class="flex flex-col justify-between rounded-xl border border-subtle bg-card p-5">
            <div>
                <div class="flex items-center justify-between">
                    <span class="inline-flex items-center gap-1.5 text-xs font-medium text-warning">
                        <span class="size-1.5 rounded-full bg-warning"></span>
                        Needs your OK
                    </span>
                    <span class="text-xs text-muted">Just now</span>
                </div>

                <h2 class="mt-3 text-base font-semibold text-primary">Approve Production Deploy #412?</h2>
                <p class="mt-1.5 text-sm text-secondary">
                    This release updates database migrations and restarts queue workers. Confirm before continuing.
                </p>

                <dl class="mt-5 space-y-2.5 border-t border-subtle pt-4 text-xs">
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-muted">Scheduled</dt>
                        <dd class="font-medium text-primary">Today • 23:45</dd>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-muted">Target</dt>
                        <dd class="font-medium text-primary">us-east-1 (3 nodes)</dd>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-muted">Est. Cost</dt>
                        <dd class="font-medium text-primary">$25 / month</dd>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-muted">Rollback</dt>
                        <dd class="font-medium text-secondary">Instant snapshot</dd>
                    </div>
                </dl>
            </div>

            <div class="mt-6 flex items-center justify-end gap-2 border-t border-subtle pt-4">
                <button
                    type="button"
                    class="rounded-lg border border-subtle bg-elevated px-3.5 py-2 text-sm font-medium text-primary transition-colors hover:border-secondary/50"
                >
                    Deny
                </button>
                <button
                    type="button"
                    class="rounded-lg bg-accent px-4 py-2 text-sm font-medium text-accent-foreground transition-opacity hover:opacity-90"
                >
                    Approve
                </button>
            </div>
        </aside>
    </div>
@endsection
