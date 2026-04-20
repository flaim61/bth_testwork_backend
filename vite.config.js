import path from 'path';
import { fileURLToPath } from 'url';
import tailwindcss from '@tailwindcss/vite';
import vue from '@vitejs/plugin-vue';
import laravel from 'laravel-vite-plugin';
import { defineConfig } from 'vite';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const frontendRoot = path.resolve(__dirname, '../bth_testwork_frontend');

export default defineConfig({
    plugins: [
        laravel({
            input: [path.join(frontendRoot, 'src/app.js'), 'resources/css/app.css'],
            refresh: [
                path.join(frontendRoot, 'src/**'),
                'routes/**',
                'resources/views/**',
            ],
        }),
        vue({
            script: {
                defineModel: true,
                propsDestructure: true,
            },
        }),
        tailwindcss(),
    ],
    resolve: {
        alias: {
            '@': path.join(frontendRoot, 'src'),
        },
    },
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
