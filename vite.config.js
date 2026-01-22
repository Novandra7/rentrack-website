// vite.config.js
import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import path from "path";
import fg from "fast-glob";
import { viteStaticCopy } from "vite-plugin-static-copy";

export default defineConfig({
    plugins: [
        laravel({
            input: [
                ...fg.sync("resources/js/*.js", {
                    ignore: [
                        "resources/js/bootstrap.js",
                        "resources/js/echo.js",
                        "resources/js/ziggy.js",
                    ],
                }),
                ...fg.sync("resources/assets/package_manager/*.{js, css}"),
            ],

            refresh: [
                "app/**/*.php",
                "routes/**/*.php",
                "resources/views/**/*.blade.php",
            ],
        }),
        viteStaticCopy({
            targets: [
                {
                    src: "resources/assets/plugins/devexpress/fonts",
                    dest: "fonts",
                },
                {
                    src: "resources/assets/plugins/devexpress/icons",
                    dest: "css/icons",
                },
                {
                    src: "resources/assets/plugins/devexpress/icons-fluent",
                    dest: "css/icons-fluent",
                },
            ],
        }),
    ],
    resolve: {
        alias: {
            "@assets": path.resolve(__dirname, "resources/assets"),
            "@js": path.resolve(__dirname, "resources/js"),
            "ziggy-js": path.resolve(__dirname, "vendor/tightenco/ziggy"),
        },
    },
    // server: {
    //     watch: {
    //         usePolling: true,
    //         interval: 500,
    //     },
    //     hmr: true,
    // },
});
