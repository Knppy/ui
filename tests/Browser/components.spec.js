import { expect, test } from '@playwright/test';

test.describe('dialog', () => {
    test.beforeEach(({ page }) => page.goto('/browser/dialog'));

    test('Escape closes one nested dialog at a time and restores focus', async ({ page }) => {
        const outer = page.getByRole('dialog', { name: 'Outer' });
        const inner = page.getByRole('dialog', { name: 'Inner' });

        await page.getByRole('button', { name: 'Open outer' }).click();
        await expect(page.getByRole('button', { name: 'Open inner' })).toBeFocused();
        await page.getByRole('button', { name: 'Open inner' }).click();
        await expect(inner.getByRole('button', { name: 'Close inner' })).toBeFocused();
        await expect(outer).toBeHidden(); // From assistive technology only.

        await page.keyboard.press('Escape');
        await expect(inner).toBeHidden();
        await expect(outer).toBeVisible();
        await expect(page.getByRole('button', { name: 'Open inner' })).toBeFocused();

        await page.keyboard.press('Escape');
        await expect(outer).toBeHidden();
        await expect(page.getByRole('button', { name: 'Open outer' })).toBeFocused();
        await expect(page.locator('body > [aria-hidden]')).toHaveCount(0);
    });

    test('Escape in an open select keeps the surrounding dialog open', async ({ page }) => {
        await page.getByRole('button', { name: 'Open outer' }).click();
        await page.getByRole('combobox', { name: 'Fruit' }).click();
        await expect(page.getByRole('option', { name: 'Apple' })).toBeVisible();

        await page.keyboard.press('Escape');
        await expect(page.getByRole('option', { name: 'Apple' })).toBeHidden();
        await expect(page.getByRole('dialog', { name: 'Outer' })).toBeVisible();
    });

    test('Escape does not close a drawer that is not dismissible', async ({ page }) => {
        await page.getByRole('button', { name: 'Open drawer' }).click();
        const drawer = page.getByRole('dialog', { name: 'Fixed drawer' });
        await expect(drawer).toBeVisible();

        await page.keyboard.press('Escape');
        await expect(drawer).toBeVisible();
    });
});

test('select is operated with the keyboard and submits its value', async ({ page }) => {
    await page.goto('/browser/select');
    const trigger = page.getByRole('combobox', { name: 'Fruit' });
    await expect(trigger).toContainText('Banana');

    await trigger.focus();
    await page.keyboard.press('Enter');
    await expect(page.getByRole('option', { name: 'Cherry' })).toBeVisible();
    await page.keyboard.press('ArrowDown');
    await page.keyboard.press('Enter');

    await expect(page.getByRole('option', { name: 'Cherry' })).toBeHidden();
    await expect(trigger).toContainText('Cherry');
    await expect(page.locator('input[name="fruit"]')).toHaveValue('cherry');
});

test('combobox filters its options and submits the chosen one', async ({ page }) => {
    await page.goto('/browser/combobox');
    const input = page.getByPlaceholder('Framework');
    await input.fill('sym');

    await expect(page.getByRole('option', { name: 'Symfony' })).toBeVisible();
    await expect(page.getByRole('option', { name: 'Laravel' })).toBeHidden();
    await page.keyboard.press('Enter');

    await expect(input).toHaveValue('Symfony');
    await expect(page.locator('input[name="framework"]')).toHaveValue('symfony');
});

test('dropdown menu moves focus with the arrow keys and restores it on Escape', async ({ page }) => {
    await page.goto('/browser/menu');
    const trigger = page.getByRole('button', { name: 'Actions' });
    await trigger.focus();
    await page.keyboard.press('ArrowDown');
    await expect(page.getByRole('menuitem', { name: 'Copy' })).toBeFocused();
    await page.keyboard.press('ArrowDown');
    await expect(page.getByRole('menuitem', { name: 'Paste' })).toBeFocused();

    await page.keyboard.press('Escape');
    await expect(page.getByRole('menu')).toBeHidden();
    await expect(trigger).toBeFocused();
});

test('theme remembers the chosen mode', async ({ page }) => {
    await page.goto('/browser/theme');
    const html = page.locator('html');
    await expect(html).not.toHaveClass(/dark/);

    await page.getByRole('button', { name: 'Toggle theme' }).click();
    await expect(html).toHaveClass(/dark/);

    await page.reload();
    await expect(html).toHaveClass(/dark/);
});
