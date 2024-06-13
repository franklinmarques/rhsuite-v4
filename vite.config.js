import {defineConfig, loadEnv} from "vite";
import {resolve} from "path";
import inject from "@rollup/plugin-inject";

export default defineConfig(() => {
    const env = loadEnv(null, process.cwd());

    return {
        plugins: [
            inject({
                include: ['main.scss'],
                modules: {
                    $: 'jquery',
                    jQuery: 'jquery',
                    bootstrap: 'bootstrap',
                }
            })
        ],

        build: {
            emptyOutDir: false,
            outDir: "./public/",
            assetsDir: env.VITE_BUILD_DIR,
            manifest: true,
            chunkSizeWarningLimit: 10000,
            rollupOptions: {
                input: `./${env.VITE_RESOURCES_DIR}/${env.VITE_ENTRY_FILE}`,
                output: {
                    manualChunks: {},
                },
            },
        },

        server: {
            origin: env.VITE_ORIGIN,
            port: env.VITE_PORT,
            strictPort: true,
        },

        resolve: {
            alias: {
                "@": resolve(__dirname, `./${env.VITE_RESOURCES_DIR}`),
                '~bootstrap': resolve(__dirname, 'node_modules/bootstrap'),
                '~flatpickr': resolve(__dirname, 'node_modules/flatpickr'),
            },
        },
    };
});
