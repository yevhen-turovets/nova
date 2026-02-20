import { defineConfig } from "vite";
import { fileURLToPath, URL } from "url";
import react from "@vitejs/plugin-react";

export default defineConfig({
    // base: "./",
    plugins: [react()],
    resolve: {
        alias: {
            "@": fileURLToPath(new URL("./src", import.meta.url)),
            "@assets": fileURLToPath(new URL("./src/assets", import.meta.url)),
            "@components": fileURLToPath(
                new URL("./src/components", import.meta.url)
            ),
            "@store": fileURLToPath(new URL("./src/store", import.meta.url)),
            "@pages": fileURLToPath(new URL("./src/pages", import.meta.url)),
            "@hooks": fileURLToPath(new URL("./src/hooks", import.meta.url)),
        },
    },
    define: {
        "process.env": process.env,
    },
    // build: {
    //     rollupOptions: {
    //         input: "./src/main.tsx",
    //         output: {
    //             dir: "./distModal",
    //             entryFileNames: "demo-checkout-app.js",
    //             format: "esm",
    //         },
    //     },
    // },
    css: {
        modules: {
            scopeBehaviour: "local",
        },
    },
});
