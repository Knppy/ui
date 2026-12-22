import { expect, test } from '@playwright/test';

const button = (page, name) => page.getByRole('button', { name });
const item = (page, name) => page.getByRole('menuitem', { name });

const openModal = async (page, modal = 'dialog') => {
    await page.goto(`/browser/overlays?modal=${modal}`);
    await button(page, 'Open modal').click();

    const content = page.locator(`[data-slot="${modal}-content"]`);
    // The focus trap moves focus inside once it is active.
    await expect(page.locator(`[data-slot="${modal}-content"]:focus-within`)).toBeVisible();

    return content;
};

for (const modal of ['dialog', 'alert-dialog', 'sheet', 'drawer']) {
    test.describe(`inside a ${modal}`, () => {
        test('a dropdown menu is operated with the keyboard', async ({ page }) => {
            const content = await openModal(page, modal);
            await button(page, 'Actions').focus();
            await page.keyboard.press('ArrowDown');
            await expect(item(page, 'Copy')).toBeFocused();
            await page.keyboard.press('ArrowDown');
            await expect(item(page, 'Share')).toBeFocused();

            await page.keyboard.press('Escape');
            await expect(item(page, 'Copy')).toBeHidden();
            await expect(content).toBeVisible();
            await expect(button(page, 'Actions')).toBeFocused();
        });

        test('a popover input can be typed in', async ({ page }) => {
            const content = await openModal(page, modal);
            await button(page, 'Filter').click();
            const name = page.getByLabel('Name', { exact: true });
            await expect(name).toBeVisible();
            await name.click();
            await expect(name).toBeFocused();
            await page.keyboard.type('Ada');
            await expect(name).toHaveValue('Ada');

            await page.keyboard.press('Escape');
            await expect(name).toBeHidden();
            await expect(content).toBeVisible();
            await expect(button(page, 'Filter')).toBeFocused();

            await page.keyboard.press('Escape');
            await expect(content).toBeHidden();
            await expect(button(page, 'Open modal')).toBeFocused();
        });
    });
}

test('ArrowUp opens a nested menu on its last item', async ({ page }) => {
    await openModal(page);
    await button(page, 'Actions').focus();
    await page.keyboard.press('ArrowUp');
    await expect(item(page, 'Paste')).toBeFocused();
});

test('Tab reaches a nested popover, stays in it and returns to the dialog afterwards', async ({ page }) => {
    await openModal(page);
    await button(page, 'Filter').click();
    const name = page.getByLabel('Name', { exact: true });
    await expect(name).toBeVisible();

    await page.keyboard.press('Tab');
    await expect(name).toBeFocused();
    await page.keyboard.press('Tab');
    await expect(page.getByLabel('City')).toBeFocused();
    await page.keyboard.press('Tab');
    await expect(name).toBeFocused();
    await page.keyboard.press('Shift+Tab');
    await expect(page.getByLabel('City')).toBeFocused();

    await page.keyboard.press('Escape');
    await expect(button(page, 'Filter')).toBeFocused();
    await page.keyboard.press('Tab');
    await expect(button(page, 'Last')).toBeFocused();
});

test('a click in the dialog closes only the nested overlay and keeps the clicked control focused', async ({ page }) => {
    const content = await openModal(page);

    for (const [trigger, overlay] of [
        ['Filter', page.getByLabel('City')],
        ['Actions', item(page, 'Copy')],
    ]) {
        await button(page, trigger).click();
        await expect(overlay).toBeVisible();
        await button(page, 'Last').click();
        await expect(overlay).toBeHidden();
        await expect(content).toBeVisible();
        await expect(button(page, 'Last')).toBeFocused();
    }
});

test('a nested submenu is operated with the keyboard and closes with its menu', async ({ page }) => {
    const content = await openModal(page);
    const openSub = async () => {
        await button(page, 'Actions').focus();
        await page.keyboard.press('ArrowDown');
        await expect(item(page, 'Copy')).toBeFocused();
        await page.keyboard.press('ArrowDown');
        await page.keyboard.press('ArrowRight');
        await expect(item(page, 'Email')).toBeFocused();
    };

    await openSub();
    await page.keyboard.press('ArrowDown');
    await expect(item(page, 'Message')).toBeFocused();
    await page.keyboard.press('Escape');
    await expect(item(page, 'Email')).toBeHidden();
    await expect(item(page, 'Share')).toBeFocused();
    await page.keyboard.press('Escape');
    await expect(button(page, 'Actions')).toBeFocused();

    await openSub();
    await item(page, 'Message').click();
    await expect(item(page, 'Copy')).toBeHidden();
    await expect(item(page, 'Email')).toBeHidden();
    await expect(content).toBeVisible();
});

test('a nested context menu is operated with the keyboard', async ({ page }) => {
    const content = await openModal(page);
    await page.getByText('Context area').click({ button: 'right' });
    await expect(item(page, 'Rename')).toBeFocused();
    await page.keyboard.press('ArrowDown');
    await expect(item(page, 'Delete')).toBeFocused();

    await page.keyboard.press('Escape');
    await expect(item(page, 'Delete')).toBeHidden();
    await expect(content).toBeVisible();
    await expect(page.getByText('Context area')).toBeFocused();
});

test('a nested menubar moves between its menus', async ({ page }) => {
    const content = await openModal(page);
    await item(page, 'File').focus();
    await page.keyboard.press('ArrowDown');
    await expect(item(page, 'New')).toBeFocused();
    await page.keyboard.press('ArrowRight');
    await expect(item(page, 'Undo')).toBeFocused();
    await expect(item(page, 'New')).toBeHidden();
    await page.keyboard.press('ArrowLeft');
    await expect(item(page, 'New')).toBeFocused();

    await page.keyboard.press('Escape');
    await expect(item(page, 'New')).toBeHidden();
    await expect(content).toBeVisible();
    await expect(item(page, 'File')).toBeFocused();

    await page.keyboard.press('ArrowRight');
    await expect(item(page, 'Edit')).toBeFocused();
});
