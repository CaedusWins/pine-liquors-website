import { test, expect } from '@playwright/test';
import { skipAgeGate, setClosedDates, setDenverTime } from './helpers.js';

// Hours are 11:00–19:30 every day (the defaults in both targets). The status
// is computed in Colorado time whatever the visitor's own timezone.
const cases = [
  { time: '10:00', text: 'Closed · opens 11 AM today', short: 'Closed now', open: false },
  { time: '11:00', text: 'Open now · closes 7:30 PM', short: 'Open now', open: true },
  { time: '19:10', text: 'Closing soon · closes 7:30 PM', short: 'Closing soon', open: true },
  { time: '19:30', text: 'Closed · opens 11 AM tomorrow', short: 'Closed now', open: false },
];

test.describe('Live open/closed status', () => {
  for (const c of cases) {
    test(`at ${c.time} Denver time it reads "${c.text}"`, async ({ page }) => {
      await skipAgeGate(page);
      await setDenverTime(page, c.time);
      await page.goto('');

      // \u00a0 (no-break space) keeps "7:30 PM" together on one line.
      const norm = (s) => s.replace(/\u00a0/g, ' ');
      await expect(page.locator('[data-status-text]').first()).toHaveText(new RegExp(`^${c.text.split(' · ')[0]} ·`));
      const texts = await page.locator('[data-status-text]').allTextContents();
      expect(texts.length).toBeGreaterThan(0);
      for (const t of texts) expect(norm(t)).toBe(c.text);
      for (const t of await page.locator('[data-status-short]').allTextContents()) expect(norm(t)).toBe(c.short);

      const closedMarks = await page.locator('[data-status].is-closed').count();
      expect(closedMarks > 0).toBe(!c.open);
    });
  }

  // December 2026: the 24th is a Thursday, the 25th a Friday.
  const closures = [
    { name: 'closed all day on a yearly date', dates: '12-25', day: 25, time: '12:00', text: 'Closed today · opens 11 AM tomorrow' },
    { name: 'the evening before skips the closed day', dates: '12-25', day: 24, time: '20:00', text: 'Closed · opens 11 AM Saturday' },
    { name: 'two closed days in a row', dates: '12-25, 2026-12-26', day: 25, time: '09:00', text: 'Closed today · opens 11 AM Sunday' },
    { name: 'a date in another year does not count', dates: '2027-12-25', day: 25, time: '12:00', text: 'Open now · closes 7:30 PM' },
    { name: 'a normal day is unaffected', dates: '12-25', day: 24, time: '12:00', text: 'Open now · closes 7:30 PM' },
  ];
  for (const c of closures) {
    test(`holiday closures: ${c.name}`, async ({ page }) => {
      await skipAgeGate(page);
      await setClosedDates(page, c.dates);
      await setDenverTime(page, c.time, c.day);
      await page.goto('');
      await expect(page.locator('[data-status-text]').first()).toHaveText(c.text);
      const closedMarks = await page.locator('[data-status].is-closed').count();
      expect(closedMarks > 0).toBe(c.text.startsWith('Closed'));
    });
  }

  // Day 32 of December is January 1.
  for (const [name, day] of [['Christmas Day', 25], ['New Year\'s Day', 32]]) {
    test(`the store is closed on ${name} as shipped`, async ({ page }) => {
      await skipAgeGate(page);
      await setDenverTime(page, '12:00', day);
      await page.goto('');
      await expect(page.locator('[data-status-text]').first()).toHaveText('Closed today · opens 11 AM tomorrow');
    });
  }

  test('the visitor\'s own timezone does not matter', async ({ browser }) => {
    const context = await browser.newContext({ timezoneId: 'Asia/Tokyo' });
    const page = await context.newPage();
    await skipAgeGate(page);
    await setDenverTime(page, '12:00');
    await page.goto(test.info().project.use.baseURL);
    await expect(page.locator('[data-status-text]').first()).toHaveText(/^Open now/);
    await context.close();
  });
});
