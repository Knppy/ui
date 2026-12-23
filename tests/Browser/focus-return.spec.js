import { expect, test } from '@playwright/test';

const button = (page, name) => page.getByRole('button', { name });

const openFrom = async (page, modal, open) => {
    await open();
    // The focus trap moves focus inside once it is active.
    await expect(page.locator(`[data-slot="${modal}-content"]:focus-within`)).toBeVisible();
};

for (const modal of ['dialog', 'alert-dialog', 'sheet', 'drawer']) {
    test.describe(`a ${modal} opened through its state`, () => {
        test('returns focus to the control that opened it after Escape', async ({ page }) => {
            await page.goto(`/browser/programmatic?modal=${modal}`);
            const opener = button(page, 'Open from outside');
            await openFrom(page, modal, () => opener.press('Enter'));

            await page.keyboard.press('Escape');

            await expect(button(page, 'Save')).toBeHidden();
            await expect(opener).toBeFocused();
        });

        test('returns focus when its state is set to false', async ({ page }) => {
            await page.goto(`/browser/programmatic?modal=${modal}`);
            const opener = button(page, 'Open from outside');
            await openFrom(page, modal, () => opener.press('Enter'));

            await button(page, 'Save').press('Enter');

            await expect(button(page, 'Save')).toBeHidden();
            await expect(opener).toBeFocused();
        });

        test('prefers the control that opened it over its own trigger', async ({ page }) => {
            await page.goto(`/browser/programmatic?modal=${modal}&trigger=1`);
            const opener = button(page, 'Open from outside');
            await openFrom(page, modal, () => opener.press('Enter'));

            await page.keyboard.press('Escape');

            await expect(opener).toBeFocused();
        });

        // Safari does not focus a button that is clicked.
        test('returns focus to its trigger when the click did not focus anything', async ({ page }) => {
            await page.goto(`/browser/programmatic?modal=${modal}&trigger=1`);
            const trigger = button(page, 'Open modal');
            await openFrom(page, modal, () => trigger.evaluate((element) => element.click()));

            await page.keyboard.press('Escape');

            await expect(trigger).toBeFocused();
        });
    });
}
