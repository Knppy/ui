import { defineConfig } from '@playwright/test';

export default defineConfig({
    testDir: 'tests/Browser',
    forbidOnly: !!process.env.CI,
    timeout: 15_000,
    use: { baseURL: 'http://127.0.0.1:8765' },
    webServer: {
        command: 'npm run build:browser && php vendor/bin/testbench serve --port=8765',
        url: 'http://127.0.0.1:8765/browser/dialog',
        timeout: 30_000,
        reuseExistingServer: !process.env.CI,
    },
});
