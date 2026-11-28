import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';

/* LED Mofan — shared UI runtime (header, menus, search, drawer, reveal). */

window.Alpine = Alpine;
Alpine.plugin(collapse);

const root = document.documentElement;

Alpine.store('ui', {
  drawer: false,
  search: false,
  openSearch() {
    this.search = true;
    window.setTimeout(() => document.getElementById('ui-search-input')?.focus(), 60);
  },
});

// Handle image fallbacks without inline event attributes so CSP and audits stay clean.
document.addEventListener('error', (event) => {
  const image = event.target;
  if (!(image instanceof HTMLImageElement)) return;

  const fallback = image.dataset.fallbackSrc;
  if (fallback && image.src !== fallback) {
    delete image.dataset.fallbackSrc;
    image.src = fallback;
    return;
  }

  if (image.dataset.errorAction === 'hide-show-next') {
    image.hidden = true;
    if (image.nextElementSibling) image.nextElementSibling.style.display = 'block';
  }
}, true);

// Shared, accessible behavior for every desktop dropdown and mega menu.
Alpine.data('ledmofanNavMenu', (menuId, closeDelay = 180) => ({
  menuId,
  open: false,
  closeTimer: null,
  otherMenuHandler: null,

  init() {
    this.otherMenuHandler = (event) => {
      if (event.detail?.id !== this.menuId) this.closeMenu(false);
    };
    window.addEventListener('ledmofan:menu-open', this.otherMenuHandler);
  },

  destroy() {
    window.removeEventListener('ledmofan:menu-open', this.otherMenuHandler);
    window.clearTimeout(this.closeTimer);
  },

  openMenu() {
    window.clearTimeout(this.closeTimer);
    if (!this.open) {
      window.dispatchEvent(new CustomEvent('ledmofan:menu-open', { detail: { id: this.menuId } }));
      this.open = true;
    }
    this.$nextTick(() => this.loadMenuImages());
  },

  toggleMenu() {
    if (this.open) this.closeMenu(false);
    else this.openMenu();
  },

  scheduleClose() {
    window.clearTimeout(this.closeTimer);
    this.closeTimer = window.setTimeout(() => this.closeMenu(false), closeDelay);
  },

  closeMenu(returnFocus = false) {
    window.clearTimeout(this.closeTimer);
    this.open = false;
    if (returnFocus) this.$nextTick(() => this.$refs.trigger?.focus());
  },

  handleFocusOut(event) {
    if (!this.$root.contains(event.relatedTarget)) this.scheduleClose();
  },

  focusFirst() {
    this.openMenu();
    this.$nextTick(() => {
      window.requestAnimationFrame(() => {
        window.setTimeout(() => {
          this.menuItems()[0]?.focus({ preventScroll: true });
        }, 210);
      });
    });
  },

  focusItem(direction) {
    const items = this.menuItems();
    if (!items.length) return;
    const current = items.indexOf(document.activeElement);
    const next = current < 0 ? 0 : (current + direction + items.length) % items.length;
    items[next].focus();
  },

  focusBoundary(position) {
    const items = this.menuItems();
    if (!items.length) return;
    items[position === 'end' ? items.length - 1 : 0].focus();
  },

  menuItems() {
    return Array.from(this.$root.querySelectorAll('[role="menuitem"]'));
  },

  loadMenuImages() {
    this.$root.querySelectorAll('img[data-menu-src]').forEach((image) => {
      const source = image.dataset.menuSrc;
      if (!source) return;

      image.addEventListener('load', () => image.classList.add('is-loaded'), { once: true });
      image.addEventListener('error', () => {
        const fallback = image.dataset.fallback;
        if (fallback && image.src !== fallback) image.src = fallback;
      }, { once: true });

      image.src = source;
      delete image.dataset.menuSrc;
    });
  },
}));


document.addEventListener('alpine:initialized', () => {
  // Lock page scroll while an overlay is open.
  Alpine.effect(() => {
    const store = Alpine.store('ui');
    root.style.overflow = store.drawer || store.search ? 'hidden' : '';
  });
});

/* Header: glass on scroll, hide while reading down, return on scroll up. */
function initHeader() {
  const header = document.querySelector('[data-ui-header]');
  if (!header) return;
  let lastY = window.scrollY;
  let ticking = false;

  const update = () => {
    const y = window.scrollY;
    header.classList.toggle('is-scrolled', y > 8);
    const menuOpen = header.querySelector('.ui-nav-item.is-open');
    const goingDown = y > lastY + 4;
    const goingUp = y < lastY - 4;
    if (goingDown && y > 480 && !menuOpen) header.classList.add('is-hidden');
    else if (goingUp || y < 480) header.classList.remove('is-hidden');
    lastY = y;
    ticking = false;
  };

  window.addEventListener('scroll', () => {
    if (!ticking) {
      ticking = true;
      window.requestAnimationFrame(update);
    }
  }, { passive: true });
  update();
}

/* Reveal: [data-reveal] fades/slides in once; [data-reveal-group] staggers its children. */
function initReveal() {
  document.querySelectorAll('[data-reveal-group]').forEach((group) => {
    Array.from(group.children).forEach((child, index) => {
      if (!child.hasAttribute('data-reveal')) child.setAttribute('data-reveal', group.dataset.revealGroup || '');
      child.style.setProperty('--i', String(Math.min(index, 8)));
    });
  });

  const items = document.querySelectorAll('[data-reveal]');
  if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    items.forEach((el) => el.classList.add('is-in'));
    return;
  }

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return;
      // Cards inside a horizontal scroller appear together with the first one.
      const scroller = entry.target.closest('.ui-scroller');
      const targets = scroller ? scroller.querySelectorAll('[data-reveal]') : [entry.target];
      targets.forEach((el) => { el.classList.add('is-in'); observer.unobserve(el); });
    });
  }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

  items.forEach((el) => {
    // Anything already on screen is shown without waiting for a frame.
    const rect = el.getBoundingClientRect();
    if (rect.top < window.innerHeight && rect.bottom > 0) {
      window.requestAnimationFrame(() => el.classList.add('is-in'));
    } else {
      observer.observe(el);
    }
  });
}

export function startUI() {
  const run = () => {
    initHeader();
    initReveal();
  };
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', run, { once: true });
  else run();
  Alpine.start();
}
