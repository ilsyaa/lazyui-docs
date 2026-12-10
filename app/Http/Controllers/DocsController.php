<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\User;
use App\Support\DocsInspector;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use LazyUI\Support\Tiptap;
use Yajra\DataTables\Facades\DataTables;

class DocsController extends Controller
{
    public function index(): View
    {
        $navigation = $this->navigation();

        return view('docs.index', [
            'navigation' => $navigation,
        ]);
    }

    public function installation(): View
    {
        return view('docs.installation', [
            'navigation' => $this->navigation(),
        ]);
    }

    public function motion(): View
    {
        return view('docs.motion', [
            'navigation' => $this->navigation(),
        ]);
    }

    public function show(string $category, string $slug): View
    {
        $entry = config("docs.categories.{$category}.{$slug}");

        abort_unless(is_array($entry), 404);

        $spec = DocsInspector::spec($slug);
        $installComponent = DocsInspector::installComponent($slug);
        $publishedFiles = DocsInspector::publishedFiles($slug, $spec['file_notes']);
        $npmPackages = DocsInspector::npmDependencies($slug);

        return view('docs.show', [
            'navigation' => $this->navigation(),
            'doc' => [
                'title' => $entry['title'] ?? Str::title(str_replace('-', ' ', $slug)),
                'description' => $entry['description'] ?? '',
                'category' => Str::title($category),
                'slug' => $slug,
                'component' => $entry['component'] ?? null,
            ],
            'installComponent' => $installComponent,
            'publishedFiles' => $publishedFiles,
            'npmPackages' => $npmPackages,
            'spec' => $spec,
        ]);
    }

    /**
     * Build navigation grouped by category from config/docs.php.
     *
     * @return array<string, list<array{title: string, description: string, category: string, slug: string, component: ?string, url: string}>>
     */
    protected function navigation(): array
    {
        $categories = config('docs.categories', []);
        $grouped = [];

        foreach ($categories as $category => $entries) {
            $items = [];

            foreach ($entries as $slug => $entry) {
                $items[] = [
                    'title' => $entry['title'] ?? Str::title(str_replace('-', ' ', $slug)),
                    'description' => $entry['description'] ?? '',
                    'category' => $category,
                    'slug' => $slug,
                    'component' => $entry['component'] ?? null,
                    'url' => route('docs.show', ['category' => $category, 'slug' => $slug]),
                ];
            }

            $grouped[$category] = $items;
        }

        return $grouped;
    }

    /**
     * Server-side Yajra DataTables endpoint backed by 1,500 seeded users.
     */
    public function datatableDemo(Request $request): JsonResponse
    {
        $query = User::query()
            ->leftJoin('departments', 'departments.id', '=', 'users.department_id')
            ->select([
                'users.id',
                'users.name',
                'users.email',
                'users.salary',
                'users.joined_at',
                'users.created_at',
                'departments.name as department_name',
            ]);

        return DataTables::eloquent($query)
            ->filter(function ($q) use ($request): void {
                $filters = $request->input('filters', []);
                if (! is_array($filters)) {
                    return;
                }

                $joinedFrom = $filters['joined']['start'] ?? $filters['joined_from'] ?? null;
                $joinedTo = $filters['joined']['end'] ?? $filters['joined_to'] ?? null;

                $q->when($filters['department_id'] ?? null, fn ($builder, $deptId) => $builder->where('users.department_id', (int) $deptId))
                    ->when($filters['role'] ?? null, fn ($builder, $role) => $builder->where('users.role', (string) $role))
                    ->when($filters['status'] ?? null, fn ($builder, $status) => $builder->where('users.status', (string) $status))
                    ->when(! empty($filters['active_only']), fn ($builder) => $builder->where('users.status', 'active'))
                    ->when($filters['salary_min'] ?? null, fn ($builder, $min) => $builder->where('users.salary', '>=', (int) $min))
                    ->when($filters['salary_max'] ?? null, fn ($builder, $max) => $builder->where('users.salary', '<=', (int) $max))
                    ->when($joinedFrom, fn ($builder, $from) => $builder->whereDate('users.joined_at', '>=', (string) $from))
                    ->when($joinedTo, fn ($builder, $to) => $builder->whereDate('users.joined_at', '<=', (string) $to));
            }, true)
            ->filterColumn('department_name', function ($q, string $keyword): void {
                $q->where('departments.name', 'like', "%{$keyword}%");
            })
            ->orderColumn('department_name', function ($q, string $order): void {
                $q->orderBy('departments.name', $order);
            })
            ->addColumn('action', fn (User $user): string => view('docs.partials.datatable-actions', ['user' => $user])->render())
            ->rawColumns(['action'])
            ->toJson();
    }

    /**
     * Demo image upload endpoint for the Tiptap Rich Editor preview.
     */
    public function tiptapUploadDemo(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'image' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:5120'],
        ]);

        $path = $validated['image']->store('tiptap-demo', 'public');

        return response()->json([
            'url' => '/storage/'.ltrim($path, '/'),
        ]);
    }

    /**
     * Demo AI Assistant endpoint for the Tiptap Rich Editor preview.
     */
    public function tiptapAiDemo(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'prompt' => ['required', 'string', 'max:1000'],
            'scope' => ['nullable', 'in:selection,document,insert'],
            'content' => ['nullable', 'string', 'max:20000'],
            'tools' => ['nullable', 'array'],
            'tools.*' => ['string'],
        ]);

        $tools = $validated['tools'] ?? Tiptap::PRESETS['standard'];
        $prompt = trim($validated['prompt']);
        $contentHtml = trim((string) ($validated['content'] ?? ''));
        $plainText = trim(strip_tags($contentHtml));
        $lower = strtolower($prompt);

        usleep(450000);

        if ($lower === 'proofread' || $lower === 'fix grammar') {
            $base = $plainText !== ''
                ? ucfirst(preg_replace('/\s+/', ' ', $plainText) ?? $plainText)
                : 'This paragraph has been reviewed for spelling, grammar, and punctuation.';
            $base = preg_replace('/\bhai\b/i', 'Hi', $base) ?? $base;
            if (! str_ends_with($base, '.') && ! str_ends_with($base, '!') && ! str_ends_with($base, '?')) {
                $base .= '.';
            }
            $html = '<p>'.e($base).'</p>';
        } elseif ($lower === 'improve writing') {
            $base = $plainText !== ''
                ? ucfirst(rtrim($plainText, '.')).' — crafted with clear, concise phrasing.'
                : 'LazyUI Tiptap delivers a clean, extensible editing experience with strict server-side sanitization.';
            $html = '<p>'.e($base).'</p>';
        } elseif ($lower === 'make shorter') {
            $words = preg_split('/\s+/', $plainText !== '' ? $plainText : 'LazyUI Tiptap simplifies rich-text editing in Laravel with PHP-controlled tools and built-in sanitization.') ?: [];
            $short = implode(' ', array_slice($words, 0, max(3, (int) ceil(count($words) / 2))));
            $html = '<p>'.e(rtrim($short, '.,;')).'.</p>';
        } elseif ($lower === 'make longer') {
            $existing = $contentHtml !== ''
                ? $contentHtml
                : '<p>LazyUI Tiptap pairs a distraction-free Simple Editor toolbar with PHP-controlled extensions.</p>';
            $html = $existing.'<p>It also includes an inline AI Assistant dock with word-level diff review and strict server-side HTML sanitization.</p>';
        } elseif ($lower === 'summarize') {
            $html = '<h3>Summary</h3><ul><li><p>PHP-driven tool presets and allowlists.</p></li><li><p>Floating bottom AI dock with inline Accept / Reject diff review.</p></li><li><p>Automatic HTML sanitization via <code>Tiptap::sanitize()</code>.</p></li></ul>';
        } elseif ($plainText !== '' && preg_match('/^(?:ubah|ganti|replace)\s+["\']?(.+?)["\']?\s+(?:jadi|menjadi|with|to)\s+["\']?(.+?)["\']?$/i', $prompt, $matches)) {
            $updated = preg_replace('/'.preg_quote($matches[1], '/').'/i', $matches[2], $plainText, 1) ?? $plainText;
            $html = '<p>'.e($updated).'</p>';
        } else {
            $html = ($contentHtml !== '' ? $contentHtml : '')
                .'<p><strong>AI Draft</strong> (<em>'.e($prompt).'</em>): Connect <code>ai-url</code> to your Laravel AI SDK <code>agent()</code> endpoint in production.</p>';
        }

        return response()->json([
            'html' => Tiptap::sanitize($html, tools: $tools),
        ]);
    }

    /**
     * Demo endpoint for <x-lazy::form ajax> preview (returns real JSON & 422 validation).
     */
    public function formDemo(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:120'],
            'slug' => ['required', 'string', 'min:3', 'max:120'],
            'summary' => ['nullable', 'string', 'max:500'],
            'intent' => ['nullable', 'in:stay,exit'],
        ]);

        $intent = $validated['intent'] ?? 'exit';

        return response()->json([
            'message' => $intent === 'stay'
                ? 'Draft saved! Staying on the editor.'
                : 'Article saved! Ready to redirect.',
            'intent' => $intent,
            'data' => [
                'title' => $validated['title'],
                'slug' => $validated['slug'],
            ],
            'saved_at' => now()->format('H:i:s'),
        ]);
    }

    /**
     * Async / SSR search endpoint for <x-lazy::command src="..."> preview.
     */
    public function commandDemo(Request $request): JsonResponse
    {
        $query = trim((string) $request->query('q', ''));
        $scopes = array_filter(explode(',', (string) $request->query('scope', '')));

        $groups = [];

        if ($scopes === [] || in_array('users', $scopes, true)) {
            $users = User::query()
                ->leftJoin('departments', 'departments.id', '=', 'users.department_id')
                ->when($query !== '', function ($q) use ($query): void {
                    $q->where(function ($sub) use ($query): void {
                        $sub->where('users.name', 'like', "%{$query}%")
                            ->orWhere('users.email', 'like', "%{$query}%")
                            ->orWhere('departments.name', 'like', "%{$query}%");
                    });
                })
                ->orderBy('users.name')
                ->limit(6)
                ->get(['users.id', 'users.name', 'users.email', 'departments.name as department_name']);

            if ($users->isNotEmpty()) {
                $groups[] = [
                    'label' => 'Users',
                    'items' => $users->map(fn ($user): array => [
                        'value' => "user:{$user->id}",
                        'scope' => 'users',
                        'title' => $user->name,
                        'subtitle' => $user->email,
                        'meta' => $user->department_name ?: 'Member',
                    ])->all(),
                ];
            }
        }

        if ($scopes === [] || in_array('departments', $scopes, true)) {
            $departments = Department::query()
                ->withCount('users')
                ->when($query !== '', fn ($q) => $q->where('name', 'like', "%{$query}%"))
                ->orderBy('name')
                ->limit(4)
                ->get(['id', 'name']);

            if ($departments->isNotEmpty()) {
                $groups[] = [
                    'label' => 'Departments',
                    'items' => $departments->map(fn (Department $dept): array => [
                        'value' => "dept:{$dept->id}",
                        'scope' => 'departments',
                        'title' => $dept->name,
                        'subtitle' => 'Department',
                        'meta' => "{$dept->users_count} members",
                    ])->all(),
                ];
            }
        }

        return response()->json([
            'groups' => $groups,
        ]);
    }

    /**
     * Demo endpoint for Mode 1 (Standard HTML Form) — redirects back with flash status.
     */
    public function formStandardDemo(Request $request): RedirectResponse
    {
        return back()
            ->with('docs_form_standard_status', 'Standard HTML form submitted & page reloaded at '.now()->format('H:i:s').' (HTTP '.$request->method().' via @method spoofing).')
            ->with('lazy-toast-success', 'Standard HTML form submitted & reloaded!');
    }
}
