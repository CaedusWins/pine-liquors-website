// Same end-to-end tests, run against the WordPress theme in the local Docker
// site (see dev/docker-compose.yml). Start it first:
//   cd dev && docker compose up -d && docker compose run --rm wpcli sh /setup.sh
import { defineConfig } from '@playwright/test';
import { shared } from './playwright.config.js';

export default defineConfig({
  ...shared,
  metadata: { target: 'wordpress' },
  use: { ...shared.use, baseURL: process.env.WP_URL || 'http://localhost:8080/' },
});
