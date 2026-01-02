import { defineConfig } from 'vite';
import laravel, { refreshPaths } from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/filament/admin/theme.css',
                'vendor/osamanagi/filament-abyss-theme/resources/css/theme.css',
            ],
            refresh: [
                ...refreshPaths,
                'app/Filament/**/*.php',
                'resources/views/filament/**/*.blade.php',
                'resources/css/filament/**/*.css', // Tambahkan ini
            ],
        }),
    ],
});