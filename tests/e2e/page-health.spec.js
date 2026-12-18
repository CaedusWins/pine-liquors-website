import { test, expect } from '@playwright/test';
import AxeBuilder from '@axe-core/playwright';
import { skipAgeGate, watchForErrors, loadAllImages, target } from './helpers.js';

test.describe('Homepage health', () => {
  test('no errors, no broken images, nothing wider than the screen', async ({ page }) => {
    const errors = watchForErrors(page);
    await skipAgeGate(page);
    await page.goto('');
    await loadAllImages(page);

    const broken = await page.evaluate(() =>
      [...document.images].filter((img) => !img.naturalWidth).map((img) => img.currentSrc || img.src));
    expect(broken, 'images that failed to load').toEqual([]);

    const overflow = await page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth);
    expect(overflow, 'horizontal overflow in px').toBeLessThanOrEqual(0);

    expect(errors).toEqual([]);
  });

  test('search and sharing basics are in place', async ({ page }) => {
    await skipAgeGate(page);
    await page.goto('');
    await expect(page).toHaveTitle('Pine Liquors & Spirits — Liquor Store in Pine, Colorado');
    await expect(page.locator('html')).toHaveAttribute('lang', /^en/);
    await expect(page.getByRole('heading', { level: 1 })).toHaveCount(1);

    const description = await page.locator('meta[name="description"]').getAttribute('content');
    expect(description.length).toBeGreaterThan(50);
    expect(description.length, 'Google shows about 160 characters').toBeLessThanOrEqual(160);
    await expect(page.locator('meta[property="og:image"]')).toHaveAttribute('content', /^https?:\/\/.+\.jpg$/);

    const blocks = await page.locator('script[type="application/ld+json"]').allTextContents();
    const store = blocks.map((b) => JSON.parse(b)).find((d) => d['@type'] === 'LiquorStore');
    expect(store, 'LiquorStore structured data').toBeTruthy();
    expect(store.telephone.replace(/\D/g, ''), 'phone in any valid format').toBe('13038384278');
    expect(store.address.postalCode).toBe('80470');
    expect(store.openingHoursSpecification[0]).toMatchObject({ opens: '11:00', closes: '19:30' });
  });

  test('passes automated accessibility checks (WCAG 2.1 AA)', async ({ page }) => {
    // Reduced motion shows every section at once (no fade-ins half-way
    // through), so colour contrast is measured on the final design.
    await page.emulateMedia({ reducedMotion: 'reduce' });
    await skipAgeGate(page);
    await page.goto('');
    await loadAllImages(page);
    const results = await new AxeBuilder({ page })
      .withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa'])
      .exclude('.location__map-frame') // Google's map embed, not our markup
      .analyze();
    const summary = results.violations.map((v) => `${v.id}: ${v.help} (${v.nodes.length}× e.g. ${v.nodes[0].target})`);
    expect(summary).toEqual([]);
  });

  test('the age gate itself passes accessibility checks', async ({ page }) => {
    await page.goto('');
    const results = await new AxeBuilder({ page })
      .withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa'])
      .include('#age-gate')
      .analyze();
    expect(results.violations.map((v) => v.id)).toEqual([]);
  });
});

test.describe('Other pages', () => {
  test('missing pages get the branded "not found" page', async ({ page }) => {
    const res = await page.goto('no-such-page/');
    expect(res.status()).toBe(404);
    await expect(page.getByRole('heading', { level: 1 })).toContainText('This page wandered off');
    await expect(page.getByRole('link', { name: /homepage/i })).toBeVisible();
  });

  test('inner pages use the site header, with menu links back to the homepage', async ({ page }) => {
    test.skip(target() !== 'wordpress', 'inner pages exist only in WordPress');
    await skipAgeGate(page);
    const res = await page.goto('about/');
    // The local test site always has this page; a live site may not.
    test.skip(res.status() === 404, 'no /about/ page on this site');
    await expect(page.getByRole('heading', { level: 1 })).toHaveText('About the store');
    // On phones the menu is collapsed, so look inside it directly.
    const shop = page.locator('#site-nav').getByRole('link', { name: 'Shop', includeHidden: true });
    await expect(shop).toHaveAttribute('href', /\/#shop$/);
  });
});
