import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            // Vérifiez bien si votre fichier ne s'appelle pas 'resources/css/style.css' 
            // ou s'il n'est pas dans 'resources/scss/app.scss'
            input: [
                'resources/css/app.css', 
                'resources/js/app.js'
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    // Configuration optimisée pour Windows (réseau local et ngrok)
    server: {
        host: '127.0.0.1',
        watch: {
            usePolling: true, // Recommandé sous Windows pour détecter les changements de fichiers
            ignored: ['**/storage/framework/views/**'],
        },
    },
    resolve: {
        alias: {
            '@': '/resources/js',
        },
    },
});