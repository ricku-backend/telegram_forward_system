import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";

export default defineConfig({
    plugins: [
        laravel({
            input: ["resources/css/app.css", "resources/js/app.js"],
            refresh: true,
        }),
    ],

    build: {
        // Optimize for production
        cssCodeSplit: false, // Single CSS file - faster load
        minify: "terser",

        rollupOptions: {
            output: {
                // Smaller chunk sizes
                manualChunks: undefined,
            },
        },

        // Asset optimization
        assetsInlineLimit: 4096, // Inline small assets
        chunkSizeWarningLimit: 1000,

        // Better caching
        cssMinify: true,
    },

    // Server config for local development
    server: {
        hmr: {
            host: "localhost",
        },
    },
});
