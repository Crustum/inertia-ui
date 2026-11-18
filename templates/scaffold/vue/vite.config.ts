import inertia from '@inertiajs/vite';
import tailwindcss from '@tailwindcss/vite';
import vue from '@vitejs/plugin-vue';
import { defineConfig } from 'vite';
import path from 'node:path';

export default defineConfig(({ command }) => ({
    // Absolute chunk URLs in production so dynamic imports resolve
    // regardless of the entry script path; plain root base for dev.
    base: command === 'build' ? '/dist/' : '/',
    plugins: [
        inertia(),
        tailwindcss(),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
    ],
    resolve: {
        alias: {
            '@': path.resolve(__dirname, './resources/js'),
        },
    },
    build: {
        outDir: 'webroot/dist',
        manifest: true,
        rollupOptions: {
            input: ['resources/css/app.css', 'resources/js/app.ts'],
        },
    },
    server: {
        watch: {
            ignored: ['**/vendor/**', '**/tmp/**', '**/logs/**'],
        },
    },
}));
