<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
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

    public function show(string $category, string $slug): View
    {
        $filePath = base_path("packages/lazyui/docs/components/{$category}/{$slug}.md");

        abort_unless(File::isFile($filePath), 404);

        $parsed = $this->parseMarkdownFile($filePath, $category, $slug);
        $hasPreview = view()->exists("docs.previews.{$slug}");
        $sections = $this->splitDocSections($parsed['body'], $hasPreview);

        $markdownOptions = [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ];

        $referenceHtml = Str::markdown($sections['reference'], $markdownOptions);
        $referenceHtml = str_replace(
            ['<table>', '</table>'],
            ['<div class="lazy-prose-table"><table>', '</table></div>'],
            $referenceHtml,
        );

        return view('docs.show', [
            'navigation' => $this->navigation(),
            'doc' => $parsed,
            'hasPreview' => $hasPreview,
            'setupHtml' => $sections['setup'] !== '' ? Str::markdown($sections['setup'], $markdownOptions) : null,
            'html' => $referenceHtml,
        ]);
    }

    /**
     * Build navigation grouped by category folder from packages/lazyui/docs/components.
     *
     * @return array<string, list<array{title: string, description: string, category: string, slug: string, component: ?string, url: string}>>
     */
    protected function navigation(): array
    {
        $docsDir = base_path('packages/lazyui/docs/components');

        if (! File::isDirectory($docsDir)) {
            return [];
        }

        $ordered = [
            'display' => [],
            'input' => [],
            'layout' => [],
            'overlay' => [],
            'external' => [],
        ];

        $grouped = [];

        foreach (File::directories($docsDir) as $categoryDir) {
            $category = basename($categoryDir);
            $items = [];

            foreach (File::glob("{$categoryDir}/*.md") as $file) {
                $slug = basename($file, '.md');
                $parsed = $this->parseMarkdownFile($file, $category, $slug);

                $items[] = [
                    'title' => $parsed['title'],
                    'description' => $parsed['description'],
                    'category' => $category,
                    'slug' => $slug,
                    'component' => $parsed['component'],
                    'url' => route('docs.show', ['category' => $category, 'slug' => $slug]),
                ];
            }

            if ($items !== []) {
                usort($items, static fn (array $a, array $b): int => $a['title'] <=> $b['title']);
                $grouped[$category] = $items;
            }
        }

        return array_merge($ordered, $grouped);
    }

    /**
     * Parse YAML-style frontmatter and Markdown body from a doc file.
     *
     * @return array{title: string, description: string, category: string, slug: string, component: ?string, body: string}
     */
    protected function parseMarkdownFile(string $path, string $category, string $slug): array
    {
        $raw = File::get($path);
        $meta = [
            'title' => Str::title(str_replace('-', ' ', $slug)),
            'description' => '',
            'category' => Str::title($category),
            'component' => null,
        ];
        $body = $raw;

        if (preg_match('/\A---\s*\R(.*?)\R---\s*\R?(.*)\z/s', $raw, $matches) === 1) {
            $body = $matches[2];

            foreach (preg_split('/\R/', $matches[1]) as $line) {
                if (preg_match('/^([a-zA-Z0-9_-]+):\s*(.+)$/', trim($line), $kv) === 1) {
                    $meta[$kv[1]] = trim($kv[2], " \t\"'");
                }
            }
        }

        return [
            'title' => $meta['title'],
            'description' => $meta['description'],
            'category' => $meta['category'],
            'slug' => $slug,
            'component' => $meta['component'],
            'body' => $body,
        ];
    }

    /**
     * Separate initial setup instructions from reference sections and strip duplicated preview/install blocks.
     *
     * @return array{setup: string, reference: string}
     */
    protected function splitDocSections(string $markdown, bool $hasPreview): array
    {
        if (! $hasPreview) {
            return [
                'setup' => '',
                'reference' => $markdown,
            ];
        }

        // Remove leading `# Title` + intro paragraph (already rendered in header)
        $cleaned = preg_replace('/\A\s*#\s+[^\r\n]+\R+(?:(?!^##\s).)*?(?=^##\s|\z)/ms', '', $markdown) ?? $markdown;

        // Split by level-2 headings (`## ...`)
        $chunks = preg_split('/(?=^##\s)/m', trim($cleaned), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        $setupParts = [];
        $referenceParts = [];

        foreach ($chunks as $chunk) {
            if (! preg_match('/^##\s+([^\r\n]+)/', trim($chunk), $headingMatch)) {
                continue;
            }

            $heading = mb_strtolower(trim($headingMatch[1]));

            if (str_contains($heading, 'inisialisasi')) {
                $content = preg_replace('/^##\s+[^\r\n]+\R*/', '', trim($chunk)) ?? '';
                $content = preg_replace('/\R+---\s*\z/', '', trim($content)) ?? $content;
                if ($content !== '') {
                    $setupParts[] = $content;
                }

                continue;
            }

            // Skip sections already covered by top install bar & live previews
            if (
                $heading === 'instalasi'
                || $heading === 'penggunaan dasar'
                || $heading === 'variasi'
                || $heading === 'ukuran & bentuk'
            ) {
                continue;
            }

            $referenceParts[] = trim($chunk);
        }

        $reference = implode("\n\n", $referenceParts);
        $reference = preg_replace('/\A(---\s*\R)+/', '', $reference) ?? $reference;

        return [
            'setup' => implode("\n\n", $setupParts),
            'reference' => trim($reference),
        ];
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
     * Demo endpoint for Mode 1 (Standard HTML Form) — redirects back with flash status.
     */
    public function formStandardDemo(Request $request): RedirectResponse
    {
        return back()
            ->with('docs_form_standard_status', 'Standard HTML form submitted & page reloaded at '.now()->format('H:i:s').' (HTTP '.$request->method().' via @method spoofing).')
            ->with('lazy-toast-success', 'Standard HTML form submitted & reloaded!');
    }
}
