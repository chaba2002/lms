import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        tailwindcss(),
        laravel({ input: ['resources/css/app.css', 'resources/js/app.js', 'resources/js/lesson-video.js', 'resources/js/learn.js','resources/js/payment-status.js'], refresh: true }),
    ],
});