import { expect, test } from '@playwright/test';

const chart = (page, name) => page.locator('[data-slot="chart"]').filter({ has: page.getByLabel(name, { exact: true }) });
const part = (root, name) => root.locator(`[data-slot="chart-${name}"]`);
const bars = (root) => part(root, 'surface').locator('path[style*="--color-"]');

test.describe('chart', () => {
    let errors;

    test.beforeEach(async ({ page }) => {
        errors = [];
        page.on('pageerror', (error) => errors.push(error.message));
        await page.goto('/browser/chart');
        await expect(bars(chart(page, 'Bars'))).toHaveCount(6);
    });

    test.afterEach(() => expect(errors).toEqual([]));

    test('draws the marks, formatted ticks and legend', async ({ page }) => {
        const root = chart(page, 'Bars');

        await expect(part(root, 'surface').getByText('Jan', { exact: true })).toBeVisible();
        await expect(part(root, 'legend-item')).toHaveText(['Desktop', 'Mobile']);
        await expect(bars(root).first()).toHaveCSS('fill', 'rgb(255, 0, 0)');
    });

    test('shows the tooltip of the hovered row', async ({ page }) => {
        const root = chart(page, 'Bars');
        await expect(part(root, 'tooltip')).toBeHidden();

        await part(root, 'canvas').hover({ position: { x: 200, y: 60 } });
        await expect(part(root, 'tooltip-label')).toHaveText('February');
        await expect(part(root, 'tooltip-item').first()).toContainText('1,305');
        await expect(part(root, 'cursor')).toBeVisible();

        await page.mouse.move(790, 5);
        await expect(part(root, 'tooltip')).toBeHidden();
    });

    test('is operated with the keyboard', async ({ page }) => {
        const root = chart(page, 'Bars');
        await page.getByRole('button', { name: 'Remove' }).focus();
        await page.keyboard.press('Tab');
        await expect(part(root, 'tooltip-label')).toHaveText('January');

        await page.keyboard.press('End');
        await expect(part(root, 'tooltip-label')).toHaveText('March');
        await page.keyboard.press('ArrowLeft');
        await expect(part(root, 'tooltip-label')).toHaveText('February');
        await page.keyboard.press('Escape');
        await expect(part(root, 'tooltip')).toBeHidden();
    });

    test('formats the tooltip without rendering strings as HTML', async ({ page }) => {
        const root = chart(page, 'Areas');

        await expect(part(root, 'tooltip-label')).toHaveText('Month: February');
        await expect(part(root, 'tooltip-item').first()).toHaveText('<b>desktop</b> 1305');
        await expect(part(root, 'active-dot')).toHaveCount(2);
    });

    test('shows the tooltip of the hovered slice', async ({ page }) => {
        const root = chart(page, 'Pie');
        await expect(part(root, 'legend-item')).toHaveText(['Chrome', 'Safari']);

        // The slices start at three o'clock and run counterclockwise, so Safari is at the bottom right.
        await page.waitForTimeout(700);
        await part(root, 'canvas').hover({ position: { x: 230, y: 130 } });
        await expect(part(root, 'tooltip-item')).toHaveText(/Safari\s*10/);

        // Safari has an icon in the config, which replaces the color.
        await expect(part(root, 'tooltip-item').locator('[data-slot="kbd"]')).toHaveCount(1);
        await expect(part(root, 'legend-item').locator('[data-slot="kbd"]')).toHaveCount(1);
        await expect(part(root, 'tooltip-indicator')).toHaveCount(0);
    });

    test('follows changes of the data, from Alpine and from the server', async ({ page }) => {
        await page.getByRole('button', { name: 'Filter' }).click();
        await expect(bars(chart(page, 'Bars'))).toHaveCount(4);

        const pie = chart(page, 'Pie');
        await pie.evaluate((element) => {
            const options = JSON.parse(element.dataset.options);
            options.data = options.data.slice(0, 1);
            element.dataset.options = JSON.stringify(options);
        });
        await expect(part(pie, 'legend-item')).toHaveText(['Chrome']);
        await expect(bars(pie)).toHaveCount(1);
    });

    test('uses the theme colors in dark mode', async ({ page }) => {
        const mobile = part(chart(page, 'Bars'), 'legend-item').last().locator('div');
        await expect(mobile).toHaveCSS('background-color', 'rgb(0, 0, 255)');
        await page.evaluate(() => document.documentElement.classList.add('dark'));
        await expect(mobile).toHaveCSS('background-color', 'rgb(0, 255, 0)');
    });

    test('is removed cleanly', async ({ page }) => {
        await page.getByRole('button', { name: 'Remove' }).click();
        await expect(chart(page, 'Bars')).toHaveCount(0);
        await page.setViewportSize({ width: 600, height: 500 });
        await page.waitForTimeout(200);
    });
});
