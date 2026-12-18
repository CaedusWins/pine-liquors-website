import { test, expect } from '@playwright/test';
import { SITE_SCRIPT } from './helpers.js';

const gate = (page) => page.locator('#age-gate');
const yes = (page) => page.getByRole('button', { name: "Yes, I'm 21+" });

test.describe('Age gate', () => {
  test('first visit: gate shows, Yes is focused and the site behind is locked', async ({ page }) => {
    await page.goto('');
    await expect(gate(page)).toBeVisible();
    await expect(yes(page)).toBeFocused();
    expect(await page.locator('#site').evaluate((el) => el.inert)).toBe(true);
  });

  test('Yes lets the visitor in and is remembered on the next visit', async ({ page }) => {
    await page.goto('');
    await yes(page).click();
    await expect(gate(page)).toBeHidden();
    expect(await page.locator('#site').evaluate((el) => el.inert)).toBe(false);
    await expect(page.locator('#main')).toBeFocused();
    expect(await page.evaluate(() => localStorage.getItem('pl-age-ok'))).toBeTruthy();

    await page.reload();
    await expect(gate(page)).toBeHidden();
    await expect(page.getByRole('heading', { level: 1 })).toBeVisible();
  });

  test('No keeps the gate up and explains why', async ({ page }) => {
    await page.goto('');
    await page.getByRole('button', { name: 'No', exact: true }).click();
    await expect(page.getByRole('alert')).toContainText('must be 21 or older');
    await expect(gate(page)).toBeVisible();
    await expect(yes(page)).toBeHidden();
    expect(await page.evaluate(() => localStorage.getItem('pl-age-ok'))).toBeNull();
  });

  test('still works, with all content shown, if the main script fails to load', async ({ page }) => {
    await page.route(SITE_SCRIPT, (route) => route.abort());
    await page.goto('');
    await yes(page).click();
    await expect(gate(page)).toBeHidden();
    // Without the script the page falls back to its no-JS layout: nothing
    // stays hidden waiting for a reveal animation.
    await expect(page.locator('html')).not.toHaveClass(/\bjs\b/);
    const hidden = await page.locator('.reveal').evaluateAll((els) =>
      els.filter((el) => getComputedStyle(el).opacity === '0').length);
    expect(hidden).toBe(0);
  });
});
