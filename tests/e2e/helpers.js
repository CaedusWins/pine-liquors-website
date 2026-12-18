// Shared helpers for the end-to-end tests.
import { test } from '@playwright/test';

/** 'static' (prototype/) or 'wordpress' (the theme), from the config's metadata. */
export const target = () => test.info().config.metadata.target;

/** Mark this visitor as already 21+ so the age gate is skipped. */
export async function skipAgeGate(page) {
  await page.addInitScript(() => localStorage.setItem('pl-age-ok', String(Date.now())));
}

/** Freeze the clock at a time of day in Colorado (December = MST, UTC-7). */
export async function setDenverTime(page, hhmm) {
  const [h, m] = hhmm.split(':').map(Number);
  await page.clock.setFixedTime(new Date(Date.UTC(2026, 11, 18, h + 7, m)));
}

/** Matches the site's main script in either target (script.js / site.js). */
export const SITE_SCRIPT = /\/(script|site)\.js(\?|$)/;

/** Collect console errors and failed same-origin requests during a test. */
export function watchForErrors(page) {
  const errors = [];
  const origin = new URL(test.info().project.use.baseURL).origin;
  page.on('pageerror', (err) => errors.push(`page error: ${err.message}`));
  page.on('console', (msg) => {
    const url = msg.location().url || '';
    if (msg.type() === 'error' && (url === '' || url.startsWith(origin))) {
      errors.push(`console: ${msg.text()}`);
    }
  });
  page.on('response', (res) => {
    if (res.url().startsWith(origin) && res.status() >= 400) {
      errors.push(`HTTP ${res.status()}: ${res.url()}`);
    }
  });
  return errors;
}

/** Load every lazy image and wait until all images have finished. */
export async function loadAllImages(page) {
  await page.evaluate(async () => {
    const imgs = [...document.images];
    imgs.forEach((img) => { img.loading = 'eager'; });
    await Promise.all(imgs.map((img) => (img.complete ? null : new Promise((done) => {
      img.addEventListener('load', done, { once: true });
      img.addEventListener('error', done, { once: true });
    }))));
  });
}
