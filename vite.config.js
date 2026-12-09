import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js', 'resources/js/gibberlink.js', 'resources/js/qr-reader.js', 'resources/css/hero-story.css', 'resources/js/hero-story.js'],
            refresh: true,
        }),
    ],
});
