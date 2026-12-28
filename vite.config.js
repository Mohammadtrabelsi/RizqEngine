import { defineConfig, loadEnv } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig(({ mode }) => {
    const env = loadEnv(mode, process.cwd(), '');

    return {
        plugins: [
            tailwindcss(),
            laravel([
                'resources/css/app.css',
                'resources/css/errors.css',
                'resources/js/app.js',
                'resources/js/chart-config.js',
                'resources/js/filepond.js',
                'resources/js/login.js',
                'resources/js/money-mask.js',
                'resources/js/product-dropzone.js',
            ]),
        ],
        // The JS entries import no npm packages (vendor libs come from CDNs),
        // so skip the dependency scan entirely. If you start importing a
        // package from node_modules, list it in `include` below.
        optimizeDeps: {
            noDiscovery: true,
            include: [],
        },
        // No PostCSS plugins are used (Tailwind runs through its Vite plugin).
        // The inline config stops Vite searching parent folders for a PostCSS
        // config, which can hang the dev server on the first CSS request.
        css: {
            postcss: {
                plugins: [],
            },
        },
        server: {
            // PHP dependencies and runtime files never affect the front-end build.
            // Watching them (~14,000 files) slows the dev server down.
            watch: {
                ignored: ['**/vendor/**', '**/storage/**'],
            },
            cors: {
                // Allow the configured app URL (when set) plus common local
                // dev origins: Herd/Valet ".test" domains, localhost, and the
                // IPv4/IPv6 loopback addresses Vite may serve assets from.
                origin: [
                    env.APP_URL,
                    /^https?:\/\/(?:.+\.)?test(?::\d+)?$/,
                    /^https?:\/\/(?:.+\.)?localhost(?::\d+)?$/,
                    /^https?:\/\/127\.0\.0\.1(?::\d+)?$/,
                    /^https?:\/\/\[::1\](?::\d+)?$/,
                ].filter(Boolean),
            },
        },
    };
});
