import { fileURLToPath } from "node:url";
import { defineConfig } from "vite";

const path = (p) => fileURLToPath(new URL(p, import.meta.url));

export default defineConfig(({ mode }) => {
    const isProd = mode === "production";

    return {
        base: "./", // relative url() paths in the CSS
        publicDir: false,
        build: {
            outDir: "assets",
            emptyOutDir: true, // keep other files in ./assets
            assetsInlineLimit: 0, // always copy images, never inline as base64
            sourcemap: !isProd,
            minify: isProd ? "terser" : false,
            cssMinify: isProd,
            terserOptions: {
                compress: { pure_funcs: ["console.log"] }, // keeps console.warn/error
                format: { comments: false },
            },
            rolldownOptions: {
                input: {
                    theme: path("./.dev/js/theme.js"),
                    "theme-style": path("./.dev/scss/theme.scss"),
                },
                output: {
                    entryFileNames: "js/[name].js",
                    chunkFileNames: "js/[name]-[hash].js",
                    assetFileNames: ({ names }) => {
                        const name = names[0] ?? "";
                        if (name.endsWith(".css")) return "css/theme[extname]";
                        if (/\.(png|jpe?g|gif|svg|webp|avif)$/i.test(name))
                            return "images/[name][extname]";
                        return "fonts/[name][extname]";
                    },
                },
            },
        },
    };
});
