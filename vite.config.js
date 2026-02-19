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
        minify: "esbuild", // Changed from "terser"

        rollupOptions: {
            output: {
                manualChunks: undefined,
            },
        },

        assetsInlineLimit: 4096,
        chunkSizeWarningLimit: 1000,
    },

    server: {
        hmr: {
            host: "localhost",
        },
    },
});
