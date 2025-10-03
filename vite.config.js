import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/landing.css',
                'resources/css/food-delivery.css',
                'resources/css/water-delivery.css',
                'resources/css/flower-delivery.css',
                'resources/css/coffee-delivery.css',
                'resources/css/grocery-store.css',
                'resources/css/shoe-store.css',
                'resources/css/onetaplite.css',
                'resources/css/taptoearn.css',
                'resources/js/app.js',
                'resources/js/connect.js',
                'resources/js/onetaplite.js',
                'resources/js/taptoearn.js',
                'resources/js/main.js',
            ],
            refresh: true,
        }),
    ],
});
