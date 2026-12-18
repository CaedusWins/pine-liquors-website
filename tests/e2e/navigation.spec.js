import { test, expect } from '@playwright/test';
import { skipAgeGate } from './helpers.js';

test.beforeEach(async ({ page }) => {
  await skipAgeGate(page);
  await page.goto('');
});

test.describe('Desktop', () => {
  test.skip(({ isMobile }) => isMobile, 'desktop layout only');

  test('nav links and Call Now are visible; phone-only controls are not', async ({ page }) => {
    const nav = page.getByRole('navigation', { name: 'Main' });
    for (const name of ['Shop', 'Selection', 'Location', 'Reviews', 'Contact']) {
      await expect(nav.getByRole('link', { name })).toBeVisible();
    }
    await expect(page.locator('.header__call')).toHaveAttribute('href', 'tel:+13038384278');
    await expect(page.getByRole('button', { name: 'Menu' })).toBeHidden();
    await expect(page.getByRole('navigation', { name: 'Quick actions' })).toBeHidden();
  });
});

test.describe('Phone', () => {
  test.skip(({ isMobile }) => !isMobile, 'phone layout only');

  test('menu opens, closes on a link tap, and closes on Escape', async ({ page }) => {
    const toggle = page.getByRole('button', { name: 'Menu' });
    const nav = page.getByRole('navigation', { name: 'Main' });
    await expect(nav).toBeHidden();

    await toggle.click();
    await expect(toggle).toHaveAttribute('aria-expanded', 'true');
    await expect(nav).toBeVisible();
    await nav.getByRole('link', { name: 'Location' }).click();
    await expect(nav).toBeHidden();
    await expect(page).toHaveURL(/#location$/);
    await expect(page.locator('#location')).toBeInViewport();

    await toggle.click();
    await expect(nav).toBeVisible();
    await page.keyboard.press('Escape');
    await expect(nav).toBeHidden();
    await expect(toggle).toBeFocused();
  });

  test('bottom action bar offers Call, Directions and Hours', async ({ page }) => {
    const bar = page.getByRole('navigation', { name: 'Quick actions' });
    await expect(bar).toBeVisible();
    await expect(bar.getByRole('link', { name: 'Call' })).toHaveAttribute('href', 'tel:+13038384278');
    await expect(bar.getByRole('link', { name: 'Directions' })).toHaveAttribute('href', /google\.com\/maps\/dir/);
    await expect(bar.locator('[data-status-short]')).not.toBeEmpty();
  });
});
