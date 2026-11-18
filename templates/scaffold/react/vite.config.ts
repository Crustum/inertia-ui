import inertia from '@inertiajs/vite';
import tailwindcss from '@tailwindcss/vite';
import react from '@vitejs/plugin-react';
import { defineConfig } from 'vite';
import path from 'node:path';

export default defineConfig(({ command }) => ({
    // Absolute chunk URLs in production so dynamic imports resolve
    // regardless of the entry script path; plain root base for dev.
    base: command === 'build' ? '/dist/' : '/',
    plugins: [
        inertia(),
        tailwindcss(),
        react(),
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
            input: ['resources/css/app.css', 'resources/js/app.tsx'],
        },
    },
    server: {
        watch: {
            ignored: ['**/vendor/**', '**/tmp/**', '**/logs/**'],
        },
    },
}));
