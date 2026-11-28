---
name: lazyui-development
description: "Developer guidelines for building and maintaining the LazyUI Laravel package in packages/lazyui/. Activate whenever creating or modifying LazyUI components, layout presets, CSS tokens, JS modules, Artisan commands, or component docs."
---

# LazyUI Package Development

Internal guidelines for developers building and maintaining the **`ilsyaa/lazyui`** package in `packages/lazyui/`.

---

## 1. Source of Truth & Publish Workflow

* **Always edit source files inside `packages/lazyui/`** — never edit published copies in `resources/css/lazy/`, `resources/js/lazy/`, `resources/views/lazy-components/`, or `public/assets/lazy/` directly.
* After modifying package source files:
  1. Run `php artisan lazy:install` to publish CSS, JS (`app.js`, `core.js`, component scripts), `theme.js`, and core components.
  2. When updating a layout preset, publish via `php artisan lazy:layout <path> --preset=<preset>`.
  3. Run `npm run build` (or keep `npm run dev` running) to verify the isolated Vite bundle (`resources/css/lazy/app.css` and `resources/js/lazy/app.js`).
  4. When modifying PHP files in `packages/lazyui/src/`, run `vendor/bin/pint --dirty --format agent`.

---

## 2. LazyUI Color System & CSS Architecture

* **Semantic Tokens (`packages/lazyui/resources/css/theme.css`):**
  * Always use LazyUI's semantic color tokens in Blade templates and CSS:
    * Surfaces: `bg-sidebar`, `bg-canvas`, `bg-card`, `bg-elevated`
    * Borders: `border-subtle`, `border-strong`
    * Text: `text-primary`, `text-secondary`, `text-muted`
    * Accent: `bg-accent`, `text-accent-content`, `text-accent-foreground`
    * Status: `text-success` / `bg-success`, `text-warning` / `bg-warning`, `text-danger` / `bg-danger`, `text-info` / `bg-info`
    * Charts: `chart-1` through `chart-5`
  * **Never** hardcode raw Tailwind gray/color utilities (`zinc-*`, `gray-*`, hex values) in LazyUI components or layouts.
* **Adaptive Surface Style (`html[theme-style="shadow|border|flat"]`):**
  * Apply `.lazy-surface` to cards, panels, and overlays, and `.lazy-control` to secondary buttons and form controls so they adapt automatically to `shadow`, `border`, and `flat` modes.
* **Theme Mode (`html[theme-mode="light|dark"]`):**
  * Managed by `packages/lazyui/public/assets-lazy/theme.js` (`window.LazySettings`). Color values use CSS `light-dark()` backed by `color-scheme`.
* **CSS File Separation:**
  * `theme.css` — color tokens, `@theme inline`, and `theme-style` variables.
  * `layout.css` — layout-only styles (`.lazy-surface`, `.lazy-control`, `.lazy-nav-collapse`, `.lazy-prose`).
  * `components/{name}.css` — component-specific CSS, published via `ComponentCommand::publishCss()` and auto-imported in `components.css`.
  * `app.css` — clean entry point importing font, Tailwind, `theme.css`, `layout.css`, `components.css`, `@source`, and `@custom-variant dark`.

---

## 3. JavaScript Architecture (Vanilla JS + `wire:navigate` Safe)

* **Zero external JS dependencies:** Write all component and layout scripts in modern Vanilla JS so LazyUI remains portable across Laravel, Livewire, AdonisJS, and static HTML.
* **Central Event Dispatcher (`packages/lazyui/resources/js/core.js`):**
  * Do **not** attach new `document.addEventListener('click', ...)` or `keydown` listeners inside individual components.
  * Register delegated handlers through **`LazyUI.on(eventType, selector, handler)`** so the document keeps only one listener per event type.
  * Exception: non-bubbling native events (e.g., `<dialog>` `cancel` event) may use `{ capture: true }` directly.
* **Base Component (`LazyBaseComponent`):**
  * Stateful components (such as `sheet`, and future `modal`, `dropdown`, `toast`, `tabs`) must extend `LazyBaseComponent` from `core.js`, which uses an internal `WeakMap` (`getInstance`, `getOrCreateInstance`, `emit`, `dispose`) to prevent memory leaks when DOM nodes are removed.
* **DOM as Single Source of Truth:**
  * Never cache DOM elements at module top-level (`const el = document.getElementById(...)`). Always resolve elements dynamically inside handlers so components keep working after Livewire morphs and `wire:navigate` swaps.
* **`wire:navigate` Cleanup:**
  * Register overlay/menu teardown callbacks with **`LazyUI.onNavigate(() => ...)`** (hooked into `livewire:navigating`).
* **Animation (`motion`):** Use `animate` / `spring` from `core/animate.js` (powered by `motion`) for lively spring physics and automatic `prefers-reduced-motion` handling.
* **JS Directory Structure:**
  * `packages/lazyui/resources/js/core/` — modular core (`animate.js`, `event-handler.js`, `base-component.js`, `navigate.js`, `scroll-lock.js`, `index.js`).
  * `packages/lazyui/resources/js/app.js` — imports `./core/index.js` + `import.meta.glob('./layouts/*.js')` + `import.meta.glob('./components/*.js')`.
  * `packages/lazyui/resources/js/layouts/{preset}.js` — preset-specific JS (published by preset name, not layout path, to avoid duplicate scripts).
  * `packages/lazyui/resources/js/components/{name}.js` — component-specific JS.

---

## 4. Blade Components & Layout Presets

* **Component Location & Tag Syntax:**
  * Author components in `packages/lazyui/resources/views/components/{name}/`.
  * Published to `resources/views/lazy-components/{name}/` and invoked via standard Blade anonymous namespace syntax: **`<x-lazy::{name}>`**.
* **Layout-Specific Components:**
  * Group under `components/layout/` (e.g., `<x-lazy::layout.nav>`, `<x-lazy::layout.nav.group>`, `<x-lazy::layout.nav.item>`).
* **CLI Registration:**
  * Register every new component in `ComponentCommand::$availableComponents`.
* **Icons:**
  * Use the **Solar (Linear)** icon set (`stroke-width="1.5"`). Constrain icon slot wrappers with `inline-flex size-4 shrink-0 items-center justify-center [&>svg]:size-full`.
* **Multi-Layout Presets:**
  * Place each preset in `packages/lazyui/resources/views/layouts/{preset}/`. `LayoutCommand` (`php artisan lazy:layout`) auto-discovers all preset directories.

---

## 5. Component Documentation

* Every component must have a Markdown doc file at `packages/lazyui/docs/components/{category}/{name}.md` (e.g., `overlay/sheet.md`, `layout/nav.md`) with YAML frontmatter:
  ```yaml
  ---
  title: Component Name
  description: Short component description.
  category: Overlay
  component: <x-lazy::name>
  ---
  ```
* The `/docs` app (`DocsController`) automatically discovers and renders these files.
