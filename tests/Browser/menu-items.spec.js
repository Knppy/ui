import { expect, test } from '@playwright/test';

const item = (page, name) => page.getByRole('menuitem', { name, exact: true });
const clicks = (page) => page.evaluate(() => window.clicks);

for (const menu of ['dropdown-menu', 'context-menu', 'menubar']) {
    test.describe(menu, () => {
        const trigger = (page) => menu === 'dropdown-menu'
            ? page.getByRole('button', { name: 'Open' })
            : page.getByTestId('trigger');

        const openMenu = async (page) => {
            await trigger(page).focus();
            await page.keyboard.press(menu === 'context-menu' ? 'Shift+F10' : 'ArrowDown');
            await expect(item(page, 'Copy')).toBeFocused();
        };

        const openSub = async (page, key) => {
            await openMenu(page);
            await page.keyboard.press('End');
            await expect(item(page, 'Share')).toBeFocused();
            await page.keyboard.press(key);
            await expect(item(page, 'Email')).toBeFocused();
        };

        const expectClosed = async (page) => {
            await expect(page.getByRole('menu')).toHaveCount(0);
            await expect(trigger(page)).toBeFocused();
        };

        test.beforeEach(({ page }) => page.goto(`/browser/menuitems?menu=${menu}`));

        for (const key of ['Enter', 'Space']) {
            test(`${key} activates an item once and closes the menu`, async ({ page }) => {
                await openMenu(page);
                await page.keyboard.press(key);
                await expectClosed(page);
                expect(await clicks(page)).toEqual(['Copy']);
            });

            test(`${key} toggles a checkbox item`, async ({ page }) => {
                await openMenu(page);
                await page.keyboard.press('ArrowDown');
                await page.keyboard.press(key);
                await expectClosed(page);

                await openMenu(page);
                await expect(page.getByRole('menuitemcheckbox', { name: 'Bold' })).toBeChecked();
            });

            test(`${key} opens a submenu and selects an item in it`, async ({ page }) => {
                await openSub(page, key);
                await page.keyboard.press(key);
                await expectClosed(page);
                expect(await clicks(page)).toEqual(['Email']);

                // The submenu does not come back with its menu.
                await openMenu(page);
                await expect(item(page, 'Email')).toBeHidden();
            });
        }

        test('a radio item in a submenu is selected with the keyboard', async ({ page }) => {
            await openSub(page, 'Enter');
            await page.keyboard.press('ArrowDown');
            await page.keyboard.press('Enter');
            await expectClosed(page);

            await openSub(page, 'Enter');
            await expect(page.getByRole('menuitemradio', { name: 'Large' })).toBeChecked();
        });

        test('a submenu item is selected with the mouse', async ({ page }) => {
            await openMenu(page);
            await item(page, 'Share').click();
            await item(page, 'Email').click();
            await expectClosed(page);
            expect(await clicks(page)).toEqual(['Email']);
        });

        test('an item in a nested submenu is selected', async ({ page }) => {
            await openSub(page, 'Enter');
            await page.keyboard.press('End');
            await page.keyboard.press('Enter');
            await expect(item(page, 'Print')).toBeFocused();
            await expect(item(page, 'Copy')).toBeVisible();
            await page.keyboard.press('Enter');
            await expectClosed(page);
            expect(await clicks(page)).toEqual(['Print']);
        });

        test('holding Enter and disabled items activate nothing', async ({ page }) => {
            await openMenu(page);
            await page.evaluate(() => {
                const press = (element, repeat) => element.dispatchEvent(
                    new KeyboardEvent('keydown', { key: 'Enter', repeat, bubbles: true, cancelable: true }),
                );
                press(document.activeElement, true);
                press(document.querySelector('[role="menu"] [data-disabled]'), false);
            });
            await expect(item(page, 'Copy')).toBeVisible();
            expect(await clicks(page)).toEqual([]);
        });
    });
}
