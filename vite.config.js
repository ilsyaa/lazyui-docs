import tailwindcss from '@tailwindcss/vite';
import laravel from 'laravel-vite-plugin';
import { defineConfig, lazyPlugins } from 'vite-plus';

export default defineConfig({
    plugins: lazyPlugins(() => [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/lazy/app.css',
                'resources/js/lazy/app.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ]),
    build: {
        chunkSizeWarningLimit: 900,
        rolldownOptions: {
            output: {
                entryFileNames: (chunkInfo) => {
                    const id = chunkInfo.facadeModuleId || '';
                    if (id.replace(/\\/g, '/').includes('/resources/js/lazy/')) {
                        return 'assets/lazy-[hash].js';
                    }
                    return 'assets/[name]-[hash].js';
                },
                assetFileNames: (assetInfo) => {
                    const original = assetInfo.originalFileNames?.[0] || '';
                    if (original.replace(/\\/g, '/').includes('resources/css/lazy/')) {
                        return 'assets/lazy-[hash][extname]';
                    }
                    return 'assets/[name]-[hash][extname]';
                },
                codeSplitting: {
                    groups: [
                        { name: 'vendor-motion', test: /node_modules\/(motion|framer-motion|motion-dom|motion-utils)/ },
                        { name: 'vendor-filepond', test: /node_modules\/filepond/ },
                        { name: 'vendor-datatables', test: /node_modules\/datatables\.net/ },
                        { name: 'vendor-apexcharts', test: /node_modules\/(apexcharts|svg\.js)/ },
                        { name: 'vendor-tiptap', test: /node_modules\/(@tiptap|prosemirror)/ },
                        { name: 'vendor-docx', test: /node_modules\/(mammoth|docx|jszip)/ },
                        { name: 'vendor-shiki-core', test: /node_modules\/(@shikijs\/(core|engine-javascript|types)|shiki|oniguruma)/ },
                        { name: 'vendor-shiki-langs', test: /node_modules\/@shikijs\/(langs|themes)/ },
                    ],
                },
            },
        },
    },
    server: {
        cors: true,
        watch: {
            ignored: [
                '**/.agents/**',
                '**/.claude/**',
                '**/.cursor/**',
                '**/.junie/**',
                '**/storage/framework/views/**',
                '**/vendor/**',
            ],
        },
    },
});
