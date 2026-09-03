import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import fs from 'fs';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/common.css',  
                'resources/js/app.js',
                'resources/js/pages/dashboard.ts', 
                'resources/css/items.css',
                'resources/js/pages/delete-confirm.ts',
            ],
            refresh: true,
        }),
    ],
    server: {
        // Escucha en todas las interfaces para que Apache/el navegador puedan alcanzarlo.
        host: '0.0.0.0',
        // Usa el mismo certificado que le diste a Apache/mkcert para que el
        // dev server de Vite también sea un "contexto seguro" (https).
        https: {
            key: fs.readFileSync('C:/xampp/apache/conf/ssl/lmspay.test-key.pem'),
            cert: fs.readFileSync('C:/xampp/apache/conf/ssl/lmspay.test.pem'),
        },
        // Le dice al navegador a qué host/puerto público conectar el socket
        // de Hot Module Replacement (evita el bloqueo CORS que viste en consola).
        hmr: {
            host: 'lmspay.test',
        },
    },
});