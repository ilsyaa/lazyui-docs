<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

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

        return view('docs.show', [
            'navigation' => $this->navigation(),
            'doc' => $parsed,
            'html' => Str::markdown($parsed['body'], [
                'html_input' => 'strip',
                'allow_unsafe_links' => false,
            ]),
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
}
