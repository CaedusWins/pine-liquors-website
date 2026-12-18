// End-to-end tests for the static site (prototype/). The same tests run
// against the WordPress theme via playwright.wordpress.config.js.
//
//   npm run test:e2e        static site (starts its own server)
//   npm run test:e2e:wp     local WordPress on :8080 (start dev/ first)
import { defineConfig, devices } from '@playwright/test';

const PORT = 8430;

export const projects = [
  { name: 'desktop-chrome', use: { ...devices['Desktop Chrome'], viewport: { width: 1280, height: 800 } } },
  { name: 'phone-android', use: { ...devices['Pixel 7'] } },
  { name: 'phone-iphone', use: { ...devices['iPhone 14'] } }, // WebKit = Safari's engine
];

export const shared = {
  testDir: 'tests/e2e',
  fullyParallel: true,
  forbidOnly: !!process.env.CI,
  retries: process.env.CI ? 1 : 0,
  reporter: process.env.CI ? [['list'], ['html', { open: 'never' }]] : 'list',
  use: { trace: 'retain-on-failure' },
  projects,
};

export default defineConfig({
  ...shared,
  metadata: { target: 'static' },
  use: { ...shared.use, baseURL: `http://127.0.0.1:${PORT}/` },
  webServer: {
    command: `node scripts/serve.js prototype ${PORT}`,
    url: `http://127.0.0.1:${PORT}/`,
    reuseExistingServer: !process.env.CI,
  },
});
