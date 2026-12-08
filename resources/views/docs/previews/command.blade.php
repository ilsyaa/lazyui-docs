@php
$scopes = [
    ['value' => 'reactions', 'label' => 'Reactions'],
    ['value' => 'people', 'label' => 'People'],
    ['value' => 'files', 'label' => 'Files'],
    ['value' => 'actions', 'label' => 'Actions'],
];

$inlineCode = <<<'BLADE'
<x-lazy::command
    id="workspace-command"
    inline
    placeholder="Search for actions, people, or files..."
    :scopes="[
        ['value' => 'people', 'label' => 'People'],
        ['value' => 'files', 'label' => 'Files'],
        ['value' => 'actions', 'label' => 'Actions'],
    ]"
>
    <x-lazy::command.group label="Last search">
        <x-lazy::command.item scope="people" subtitle="jason@dribbble.com" meta="2">
            Jason Woodheart
        </x-lazy::command.item>
        <x-lazy::command.item scope="people" subtitle="rob@icloud.com">
            Rob Miller
        </x-lazy::command.item>
    </x-lazy::command.group>

    <x-lazy::command.group label="Quick actions">
        <x-lazy::command.item scope="actions" kbd="E">Create new task</x-lazy::command.item>
        <x-lazy::command.item scope="actions" kbd="S">Create note</x-lazy::command.item>
        <x-lazy::command.item scope="actions" kbd="R">Add member</x-lazy::command.item>
    </x-lazy::command.group>

    <x-lazy::command.group label="Files">
        <x-lazy::command.item scope="files" kbd="Share">Invoice.pdf</x-lazy::command.item>
    </x-lazy::command.group>
</x-lazy::command>
BLADE;

$modalCode = <<<'BLADE'
<x-lazy::command id="global-command" shortcut="j" placeholder="Jump to page or run action...">
    <x-slot:trigger>
        <x-lazy::button variant="secondary" size="sm">
            Open Command Palette (⌘J)
        </x-lazy::button>
    </x-slot:trigger>

    <x-lazy::command.group label="Navigation">
        <x-lazy::command.item href="/docs" navigate kbd="G D">Overview</x-lazy::command.item>
        <x-lazy::command.item href="/docs/installation" navigate kbd="G I">Installation & CLI</x-lazy::command.item>
        <x-lazy::command.item href="/docs/motion" navigate kbd="G M">Motion Utility</x-lazy::command.item>
    </x-lazy::command.group>

    <x-lazy::command.group label="Preferences">
        <x-lazy::command.item kbd="⌃D" onclick="LazySettings.setTheme('toggle')">Toggle Dark Mode</x-lazy::command.item>
    </x-lazy::command.group>
</x-lazy::command>
BLADE;

$asyncCode = <<<'BLADE'
<x-lazy::command
    id="global-search"
    inline
    :src="route('search.command')"
    :debounce="200"
    :scopes="[
        ['value' => 'users', 'label' => 'Users'],
        ['value' => 'departments', 'label' => 'Departments'],
    ]"
    placeholder="Search 1,500 users & departments from Laravel..."
>
    <x-lazy::command.empty>No matching records found.</x-lazy::command.empty>
</x-lazy::command>
BLADE;

$asyncBackendCode = <<<'PHP'
// routes/web.php
Route::get('/search/command', [SearchController::class, 'command'])->name('search.command');

// app/Http/Controllers/SearchController.php
public function command(Request $request): JsonResponse
{
    $query = trim((string) $request->query('q', ''));
    $scopes = array_filter(explode(',', (string) $request->query('scope', '')));
    $groups = [];

    if ($scopes === [] || in_array('users', $scopes, true)) {
        $users = User::query()
            ->leftJoin('departments', 'departments.id', '=', 'users.department_id')
            ->when($query !== '', fn ($q) => $q->where('users.name', 'like', "%{$query}%")
                ->orWhere('users.email', 'like', "%{$query}%"))
            ->limit(6)
            ->get(['users.id', 'users.name', 'users.email', 'departments.name as department_name']);

        if ($users->isNotEmpty()) {
            $groups[] = [
                'label' => 'Users',
                'items' => $users->map(fn ($u) => [
                    'value' => "user:{$u->id}",
                    'scope' => 'users',
                    'title' => $u->name,
                    'subtitle' => $u->email,
                    'meta' => $u->department_name ?: 'Member',
                ])->all(),
            ];
        }
    }

    return response()->json(['groups' => $groups]);
}
PHP;
@endphp

<div class="space-y-8">
    <x-docs.preview
        title="Inline Command Palette with Scopes, Live Counts & Match Highlighting"
        description="Try typing 'adam' or 'task', clicking the scope filter chips, or expanding nested collections."
        :code="$inlineCode"
        bare
    >
        <div class="flex w-full justify-center">
            <x-lazy::command
                id="docs-cmd-inline"
                inline
                max-height="none"
                :scopes="$scopes"
                placeholder="Search for actions, people, or files..."
            >
                <x-lazy::command.group label="Last search">
                    <x-lazy::command.item scope="people" subtitle="jason@dribbble.com" meta="2">
                        <x-slot:icon>
                            <span class="inline-flex size-5 items-center justify-center rounded-full bg-emerald-500/20 text-[10px] font-semibold text-emerald-500">JW</span>
                        </x-slot:icon>
                        Jason Woodheart
                    </x-lazy::command.item>
                    <x-lazy::command.item scope="people" subtitle="adam@icloud.com" meta="5">
                        <x-slot:icon>
                            <span class="inline-flex size-5 items-center justify-center rounded-full bg-violet-500/20 text-[10px] font-semibold text-violet-500">AS</span>
                        </x-slot:icon>
                        Adam Stanford
                    </x-lazy::command.item>
                    <x-lazy::command.item scope="reactions" subtitle="replied in thread" meta="6">
                        <x-slot:icon>
                            <span class="text-xs">🔥</span>
                        </x-slot:icon>
                        Hannah Steward
                    </x-lazy::command.item>
                </x-lazy::command.group>

                <x-lazy::command.group label="Quick actions">
                    <x-lazy::command.item scope="actions" kbd="E">
                        <x-slot:icon>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14" /></svg>
                        </x-slot:icon>
                        Create new task
                    </x-lazy::command.item>
                    <x-lazy::command.item scope="actions" kbd="S">
                        <x-slot:icon>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14" /></svg>
                        </x-slot:icon>
                        Create note
                    </x-lazy::command.item>
                    <x-lazy::command.item scope="actions" kbd="R">
                        <x-slot:icon>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14" /></svg>
                        </x-slot:icon>
                        Add member
                    </x-lazy::command.item>
                </x-lazy::command.group>

                <x-lazy::command.group label="Files">
                    <x-lazy::command.item scope="files" subtitle="2.4 MB" kbd="Share">
                        <x-slot:icon>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z" /><path d="M14 2v4a2 2 0 0 0 2 2h4" /></svg>
                        </x-slot:icon>
                        Adam's Invoice 1.pdf
                    </x-lazy::command.item>
                </x-lazy::command.group>

                <x-lazy::command.group label="Collections">
                    <x-lazy::command.item scope="people" meta="4">
                        <x-slot:icon>
                            <span class="size-3.5 rounded-full border-2 border-amber-400"></span>
                        </x-slot:icon>
                        <x-slot:titleSlot>Customers</x-slot:titleSlot>
                        <x-slot:tree>
                            <div class="flex items-center justify-between py-1 text-xs">
                                <span class="truncate text-secondary"><strong class="font-medium text-primary">Paid</strong> · Adam Stanford, Teddy Cleveland</span>
                                <span class="font-mono text-[11px] text-muted">16</span>
                            </div>
                            <div class="flex items-center justify-between py-1 text-xs">
                                <span class="truncate text-secondary"><strong class="font-medium text-primary">Free</strong> · Aly Steward, Adam Miller</span>
                                <span class="font-mono text-[11px] text-muted">21</span>
                            </div>
                        </x-slot:tree>
                    </x-lazy::command.item>
                </x-lazy::command.group>
            </x-lazy::command>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Modal Command Palette (Shortcut & Trigger)"
        description="Press ⌘J / Ctrl+J or click the trigger button to open the floating dialog palette."
        :code="$modalCode"
        bare
    >
        <x-lazy::command id="docs-cmd-modal" shortcut="j" placeholder="Jump to page or run action...">
            <x-slot:trigger>
                <x-lazy::button variant="secondary" size="sm">
                    Open Command Palette (⌘J)
                </x-lazy::button>
            </x-slot:trigger>

            <x-lazy::command.group label="Navigation">
                <x-lazy::command.item href="{{ route('docs.index') }}" navigate kbd="G D">Overview</x-lazy::command.item>
                <x-lazy::command.item href="{{ route('docs.installation') }}" navigate kbd="G I">Installation &amp; CLI</x-lazy::command.item>
                <x-lazy::command.item href="{{ route('docs.motion') }}" navigate kbd="G M">Motion Utility</x-lazy::command.item>
            </x-lazy::command.group>

            <x-lazy::command.group label="Preferences">
                <x-lazy::command.item kbd="⌃D" onclick="window.LazySettings?.setTheme('toggle')">
                    Toggle Dark Mode
                </x-lazy::command.item>
            </x-lazy::command.group>
        </x-lazy::command>
    </x-docs.preview>

    <x-docs.preview
        title="Async / Server-Side Search (1,500 Users)"
        description="Pass src to query a Laravel JSON endpoint with automatic debounce, loading spinner, AbortController, and scope filtering (?q=...&scope=...)."
        :code="$asyncCode"
        bare
    >
        <div class="flex w-full flex-col items-center gap-3">
            <x-lazy::command
                id="docs-cmd-ssr"
                inline
                :src="route('docs.demo.command')"
                :debounce="200"
                :scopes="[
                    ['value' => 'users', 'label' => 'Users'],
                    ['value' => 'departments', 'label' => 'Departments'],
                ]"
                placeholder="Type a name, email, or department (e.g. 'eng' or 'putri')..."
            >
                <x-lazy::command.group label="Users">
                    <x-lazy::command.item scope="users" subtitle="Type to search 1,500 seeded users..." meta="SSR">
                        Search Database
                    </x-lazy::command.item>
                </x-lazy::command.group>
            </x-lazy::command>
            <p id="docs-cmd-ssr-log" class="text-xs text-muted">
                Powered by <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-primary">{{ route('docs.demo.command') }}</code>
            </p>
        </div>
    </x-docs.preview>
    <x-docs.code lang="php" :code="$asyncBackendCode" />
</div>

<script>
    (() => {
        const bindSsrLog = () => {
            const ssr = document.getElementById('docs-cmd-ssr');
            const log = document.getElementById('docs-cmd-ssr-log');
            if (ssr && ssr.dataset.docsSsrBound !== 'true') {
                ssr.dataset.docsSsrBound = 'true';
                ssr.addEventListener('lazy-command-select', (e) => {
                    if (log) log.textContent = `Selected from backend: ${e.detail?.label} (${e.detail?.value})`;
                    window.LazyToast?.info(`Selected: ${e.detail?.label}`);
                });
            }
        };
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', bindSsrLog, { once: true });
        } else {
            bindSsrLog();
        }
        document.addEventListener('livewire:navigated', bindSsrLog);
    })();
</script>
