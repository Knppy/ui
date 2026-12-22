import { defineConfig } from 'vite';

// Bundles the registry's Alpine modules for the browser tests.
export default defineConfig({
    publicDir: false,
    build: {
        outDir: 'build/browser',
        rollupOptions: {
            input: 'tests/Browser/app.js',
            output: { entryFileNames: 'app.js' },
        },
    },
});
