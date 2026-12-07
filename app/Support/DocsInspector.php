<?php

namespace App\Support;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use LazyUI\Commands\ComponentCommand;
use ReflectionProperty;

class DocsInspector
{
    /**
     * Map docs slug to the `php artisan lazy:component` name.
     */
    public static function installComponent(string $slug): string
    {
        return match ($slug) {
            'container', 'nav' => 'layout',
            default => $slug,
        };
    }

    /**
     * Load structured PHP API spec for a component slug.
     *
     * @return array{
     *     file_notes: array<string, string>,
     *     presets: list<string>,
     *     composer: array<string, string>,
     *     props: array<string, list<array{name: string, type: string, default: string, description: string}>>,
     *     slots: list<array{name: string, description: string}>,
     *     events: list<array{name: string, detail: string, description: string}>,
     *     js_api: array{
     *         title?: string,
     *         description?: string,
     *         methods?: list<array{name: string, signature: string, description: string}>,
     *         example?: string,
     *     },
     *     notes: list<array{title: string, body: string}>,
     * }
     */
    public static function spec(string $slug): array
    {
        $path = resource_path("docs/specs/{$slug}.php");
        $raw = File::isFile($path) ? require $path : [];

        return [
            'file_notes' => is_array($raw['file_notes'] ?? null) ? $raw['file_notes'] : [],
            'presets' => is_array($raw['presets'] ?? null) ? $raw['presets'] : [],
            'composer' => is_array($raw['composer'] ?? null) ? $raw['composer'] : [],
            'props' => is_array($raw['props'] ?? null) ? $raw['props'] : [],
            'slots' => is_array($raw['slots'] ?? null) ? $raw['slots'] : [],
            'events' => is_array($raw['events'] ?? null) ? $raw['events'] : [],
            'js_api' => is_array($raw['js_api'] ?? null) ? $raw['js_api'] : [],
            'notes' => is_array($raw['notes'] ?? null) ? $raw['notes'] : [],
        ];
    }

    /**
     * Auto-discover published files (Blade, JS, CSS, PHP Support) for a component from packages/lazyui/.
     *
     * @param  array<string, string>  $fileNotes
     * @return list<array{type: string, path: string, description: string}>
     */
    public static function publishedFiles(string $slug, array $fileNotes = []): array
    {
        $installName = self::installComponent($slug);
        $files = [];

        $viewsDir = base_path("packages/lazyui/resources/views/components/{$installName}");
        if (File::isDirectory($viewsDir)) {
            $bladeFiles = collect(File::allFiles($viewsDir))
                ->map(fn ($file): string => str_replace('\\', '/', $file->getRelativePathname()))
                ->filter(function (string $relative) use ($slug): bool {
                    if ($slug === 'container') {
                        return $relative === 'container.blade.php';
                    }
                    if ($slug === 'nav') {
                        return str_starts_with($relative, 'nav/');
                    }

                    return true;
                })
                ->sortBy(fn (string $relative): string => ($relative === 'index.blade.php' ? '0_' : '1_').$relative)
                ->values();

            foreach ($bladeFiles as $relative) {
                $targetPath = "resources/views/lazy-components/{$installName}/{$relative}";
                $files[] = [
                    'type' => 'Blade',
                    'path' => $targetPath,
                    'description' => $fileNotes[$targetPath] ?? self::defaultBladeDescription($installName, $relative),
                ];
            }
        }

        $jsSource = base_path("packages/lazyui/resources/js/components/{$installName}.js");
        if (File::isFile($jsSource)) {
            $targetPath = "resources/js/lazy/components/{$installName}.js";
            $files[] = [
                'type' => 'JS',
                'path' => $targetPath,
                'description' => $fileNotes[$targetPath] ?? 'Client-side interactive behavior and delegated LazyUI.on event handlers (auto-imported via app.js).',
            ];
        }

        $cssSource = base_path("packages/lazyui/resources/css/components/{$installName}.css");
        if (File::isFile($cssSource)) {
            $targetPath = "resources/css/lazy/components/{$installName}.css";
            $files[] = [
                'type' => 'CSS',
                'path' => $targetPath,
                'description' => $fileNotes[$targetPath] ?? 'Component styles and adaptive theme tokens (auto-imported into components.css).',
            ];
        }

        $supportClasses = [
            'tiptap' => [
                'path' => 'LazyUI\\Support\\Tiptap',
                'description' => 'PHP helper for tool allowlists, default presets, and server-side HTML sanitization.',
            ],
            'tiptap-document' => [
                'path' => 'LazyUI\\Support\\TiptapDocument',
                'description' => 'PHP helper defining A4/Letter page formats, font groups, text color swatches, and HTML sanitizer.',
            ],
        ];

        if (isset($supportClasses[$slug])) {
            $support = $supportClasses[$slug];
            $files[] = [
                'type' => 'PHP',
                'path' => $support['path'],
                'description' => $fileNotes[$support['path']] ?? $support['description'],
            ];
        }

        return $files;
    }

    /**
     * Read external npm dependencies declared in ComponentCommand::$componentDependencies.
     *
     * @return array<string, string>
     */
    public static function npmDependencies(string $slug): array
    {
        $installName = self::installComponent($slug);
        $command = new ComponentCommand;

        $prop = new ReflectionProperty($command, 'componentDependencies');
        $map = $prop->getValue($command);

        return is_array($map[$installName] ?? null) ? $map[$installName] : [];
    }

    protected static function defaultBladeDescription(string $installName, string $relative): string
    {
        $base = Str::beforeLast($relative, '.blade.php');

        if ($base === 'index') {
            return "Main <x-lazy::{$installName}> component template.";
        }

        $tag = str_replace('/', '.', $base);
        if (Str::endsWith($tag, '.index')) {
            $tag = Str::beforeLast($tag, '.index');
        }

        return "Sub-component template for <x-lazy::{$installName}.{$tag}>.";
    }
}
