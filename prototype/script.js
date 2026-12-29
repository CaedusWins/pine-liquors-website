/*
 * Pine Liquors & Spirits — site behaviour
 *
 * Single source of truth: scripts/sync_theme_assets.py copies this file to
 * theme/site.js for the WordPress theme; never edit that copy.
 *
 * The page works without this file: the age gate lives in the inline <head>
 * script, and all content is in the HTML. This adds the mobile menu, the
 * live open/closed status and the motion effects.
 */
const root = document.documentElement;

function initSite() {
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const canHover = window.matchMedia('(hover: hover)').matches;

  initHeaderScroll();
  initMobileNav();
  initStoreStatus();
  initCopyrightYear();
  initScrollReveal();
  if (!reduceMotion) initCountUp();
  if (!reduceMotion && canHover) {
    initHeroSpotlight();
    initCardTilt();
    initMagneticButtons();
  }
}

/* ---------- Header ---------- */
function initHeaderScroll() {
  const header = document.getElementById('header');
  const onScroll = () => {
    header.classList.toggle('is-scrolled', window.scrollY > 8);
  };
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });
}

function initMobileNav() {
  const toggle = document.querySelector('.nav-toggle');
  const nav = document.getElementById('site-nav');
  if (!toggle || !nav) return;

  const setOpen = (open) => {
    toggle.setAttribute('aria-expanded', String(open));
    nav.classList.toggle('is-open', open);
    root.classList.toggle('nav-open', open);
  };

  toggle.addEventListener('click', () => {
    setOpen(toggle.getAttribute('aria-expanded') !== 'true');
  });
  nav.addEventListener('click', (e) => {
    if (e.target.closest('a')) setOpen(false);
  });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && nav.classList.contains('is-open')) {
      setOpen(false);
      toggle.focus();
    }
  });
  document.addEventListener('click', (e) => {
    if (nav.classList.contains('is-open') && !e.target.closest('.header')) setOpen(false);
  });
  // Close if the viewport grows back to desktop width with the menu open.
  window.matchMedia('(min-width: 801px)').addEventListener('change', (e) => {
    if (e.matches) setOpen(false);
  });
}

/* ---------- Live open / closed status ---------- */
// Store hours come from <body data-hours-open="11:00" data-hours-close="19:30">
// (24-hour "HH:MM", same every day) so the WordPress theme can fill them
// from its settings. Status is always computed in Colorado (Mountain) time,
// regardless of the visitor's own timezone.
const toMinutes = (hhmm, fallback) => {
  const m = /^(\d{1,2}):(\d{2})$/.exec(hhmm || '');
  return m ? Number(m[1]) * 60 + Number(m[2]) : fallback;
};
const HOURS = {
  open: toMinutes(document.body.dataset.hoursOpen, 11 * 60),
  close: toMinutes(document.body.dataset.hoursClose, 19 * 60 + 30),
};

// 660 -> "11 AM", 1170 -> "7:30 PM"
function formatTime(mins) {
  const h = Math.floor(mins / 60) % 24;
  const m = mins % 60;
  const suffix = h < 12 ? 'AM' : 'PM';
  const h12 = h % 12 || 12;
  return `${h12}${m ? `:${String(m).padStart(2, '0')}` : ''}\u00a0${suffix}`;
}

// Whole-day closures from <body data-closed-dates="12-25, 2027-01-02">:
// "MM-DD" repeats every year, "YYYY-MM-DD" is that one day.
const CLOSED_DATES = new Set((document.body.dataset.closedDates || '').split(/[\s,]+/).filter(Boolean));

function isClosedDate(day) {
  const iso = day.toISOString().slice(0, 10);
  return CLOSED_DATES.has(iso) || CLOSED_DATES.has(iso.slice(5));
}

function getStoreStatus(now = new Date()) {
  const parts = new Intl.DateTimeFormat('en-US', {
    timeZone: 'America/Denver', year: 'numeric', month: 'numeric', day: 'numeric',
    hour: 'numeric', minute: 'numeric', hourCycle: 'h23',
  }).formatToParts(now);
  const get = (type) => Number(parts.find((p) => p.type === type).value);
  const mins = get('hour') * 60 + get('minute');
  // Colorado calendar day, `offset` days from today (held as a UTC date).
  const dayAt = (offset) => new Date(Date.UTC(get('year'), get('month') - 1, get('day') + offset));
  const closedToday = isClosedDate(dayAt(0));

  if (!closedToday && mins >= HOURS.open && mins < HOURS.close) {
    const soon = HOURS.close - mins <= 30;
    return {
      open: true,
      text: `${soon ? 'Closing soon' : 'Open now'} · closes ${formatTime(HOURS.close)}`,
      short: soon ? 'Closing soon' : 'Open now',
    };
  }

  const label = closedToday ? 'Closed today' : 'Closed';
  const short = closedToday ? 'Closed today' : 'Closed now';
  // Next opening: skip closed dates, looking at most a week ahead.
  let next = !closedToday && mins < HOURS.open ? 0 : 1;
  while (next < 7 && isClosedDate(dayAt(next))) next += 1;
  if (next === 7) return { open: false, text: label, short };
  const when = ['today', 'tomorrow'][next]
    || dayAt(next).toLocaleDateString('en-US', { weekday: 'long', timeZone: 'UTC' });
  return { open: false, text: `${label} · opens ${formatTime(HOURS.open)} ${when}`, short };
}

function initStoreStatus() {
  const update = () => {
    const status = getStoreStatus();
    document.querySelectorAll('[data-status]').forEach((el) => {
      el.classList.toggle('is-closed', !status.open);
    });
    document.querySelectorAll('[data-status-text]').forEach((el) => { el.textContent = status.text; });
    document.querySelectorAll('[data-status-short]').forEach((el) => { el.textContent = status.short; });
  };
  update();
  setInterval(update, 60 * 1000);
  // Phones pause background tabs; refresh as soon as the page is seen again.
  document.addEventListener('visibilitychange', () => {
    if (document.visibilityState === 'visible') update();
  });
}

// Static site only; the WordPress theme prints the year itself.
function initCopyrightYear() {
  const year = new Date().toLocaleDateString('en-US', { year: 'numeric', timeZone: 'America/Denver' });
  document.querySelectorAll('[data-year]').forEach((el) => { el.textContent = year; });
}

/* ---------- Motion ---------- */
function initScrollReveal() {
  const revealTargets = document.querySelectorAll('.reveal');
  if (!('IntersectionObserver' in window)) {
    revealTargets.forEach((el) => el.classList.add('is-visible'));
    return;
  }
  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.15, rootMargin: '0px 0px -40px 0px' }
  );
  revealTargets.forEach((el) => observer.observe(el));
}

// The real figure is in the HTML (so it's right without JS, for screen
// readers and for reduced-motion users); this only animates it up from 0.
function initCountUp() {
  const targets = document.querySelectorAll('[data-count-to]');
  if (!targets.length || !('IntersectionObserver' in window)) return;

  const animate = (el) => {
    const target = parseFloat(el.dataset.countTo);
    const duration = 900;
    const start = performance.now();
    const tick = (now) => {
      const progress = Math.min((now - start) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      el.textContent = (target * eased).toFixed(1);
      if (progress < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
  };

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          animate(entry.target);
          observer.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.4 }
  );
  targets.forEach((el) => {
    el.textContent = '0.0';
    observer.observe(el);
  });
}

function initHeroSpotlight() {
  const hero = document.querySelector('.hero');
  const spotlight = document.querySelector('.hero__spotlight');
  if (!hero || !spotlight) return;
  hero.addEventListener('mousemove', (e) => {
    const rect = hero.getBoundingClientRect();
    const x = ((e.clientX - rect.left) / rect.width) * 100;
    const y = ((e.clientY - rect.top) / rect.height) * 100;
    spotlight.style.setProperty('--sx', `${x}%`);
    spotlight.style.setProperty('--sy', `${y}%`);
  });
}

function initCardTilt() {
  document.querySelectorAll('.card').forEach((card) => {
    card.addEventListener('mousemove', (e) => {
      const rect = card.getBoundingClientRect();
      const px = (e.clientX - rect.left) / rect.width - 0.5;
      const py = (e.clientY - rect.top) / rect.height - 0.5;
      card.style.setProperty('--ry', `${px * 8}deg`);
      card.style.setProperty('--rx', `${py * -8}deg`);
    });
    card.addEventListener('mouseleave', () => {
      card.style.setProperty('--rx', '0deg');
      card.style.setProperty('--ry', '0deg');
    });
  });
}

function initMagneticButtons() {
  document.querySelectorAll('.btn').forEach((btn) => {
    btn.addEventListener('mousemove', (e) => {
      const rect = btn.getBoundingClientRect();
      const x = e.clientX - rect.left - rect.width / 2;
      const y = e.clientY - rect.top - rect.height / 2;
      btn.style.transform = `translate(${x * 0.2}px, ${y * 0.3 - 2}px)`;
    });
    btn.addEventListener('mouseleave', () => {
      btn.style.transform = '';
    });
  });
}

/* ---------- Start-up ----------
   Kept at the end of the file so every const/function above is defined
   before initSite() can run. The age gate itself is handled by the inline
   <head> script (so it works even if this file fails to load); it fires
   "pl:age-ok" when the visitor confirms. */
window.plSiteLoaded = true;
if (root.classList.contains('age-pending')) {
  document.addEventListener('pl:age-ok', initSite, { once: true });
} else {
  initSite();
}
