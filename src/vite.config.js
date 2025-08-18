import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/js/custom/ui-handlers.js',
                'resources/js/custom/create-handlers.js'
            ],
            refresh: true,
        }),
    ],
});
