import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import autoprefixer from "autoprefixer";

export default defineConfig({
    build: {
        outDir: "./public_html/build/",
    },
    plugins: [
        laravel({
            input: ["resources/scss/app.scss", "resources/js/app.js"],
            refresh: true,
            publicDirectory: "public_html",
        }),
    ],
    css: {
        preprocessorOptions: {
            scss: {
                api: "modern-compiler", // or "modern"
            },
        },
        postcss: {
            plugins: [
                autoprefixer(), // Use Autoprefixer in PostCSS
            ],
        },
    },
    /* resolve: {
        alias: {
            "~fontawesome": path.resolve(
                __dirname,
                "node_modules/@fortawesome/fontawesome-free"
            ),
        },
    }, */
});
