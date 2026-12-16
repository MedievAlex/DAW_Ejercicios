import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/scss/app.scss', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
    css: {
        preprocessorOptions: {
            scss: {
                // Bootstrap 5.3 aún usa @import y Sass avisa de que está obsoleto.                 
                // No es un error: estas líneas ocultan esos avisos.                 
                silenceDeprecations: [
                    'import', 'mixed-decls', 'color-functions', 'global-builtin',
                ],
            },
        },
    },
}); 
