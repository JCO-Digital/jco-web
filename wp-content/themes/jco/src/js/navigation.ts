/*
 * Desktop navigation dropdowns.
 *
 * Items marked with [data-nav-item] contain a [data-nav-trigger] button and a
 * [data-nav-dropdown] panel. Panels open on hover (mouse) and on click /
 * keyboard, only one is open at a time and Escape closes the open one.
 */

const OPEN_CLASS = "is-open";
const CLOSE_DELAY = 150;

function initDesktopNav(nav: HTMLElement) {
  const items = Array.from(
    nav.querySelectorAll<HTMLElement>("[data-nav-item]"),
  );
  let closeTimer: number | undefined;

  const triggerOf = (item: HTMLElement) =>
    item.querySelector<HTMLButtonElement>("[data-nav-trigger]");

  const setOpen = (item: HTMLElement, open: boolean) => {
    item.classList.toggle(OPEN_CLASS, open);
    triggerOf(item)?.setAttribute("aria-expanded", String(open));
  };

  const closeAll = (except?: HTMLElement) => {
    items.forEach((item) => {
      if (item !== except) setOpen(item, false);
    });
    nav.classList.toggle("has-open", !!except);
  };

  const open = (item: HTMLElement) => {
    window.clearTimeout(closeTimer);
    closeAll(item);
    setOpen(item, true);
  };

  const scheduleClose = () => {
    window.clearTimeout(closeTimer);
    closeTimer = window.setTimeout(() => closeAll(), CLOSE_DELAY);
  };

  items.forEach((item) => {
    const trigger = triggerOf(item);
    if (!trigger) return;

    item.addEventListener("pointerenter", (event) => {
      if (event.pointerType === "mouse") open(item);
    });
    item.addEventListener("pointerleave", (event) => {
      if (event.pointerType === "mouse") scheduleClose();
    });

    trigger.addEventListener("click", (event) => {
      // With a mouse, hover has already opened the panel: a click keeps it open
      // instead of closing it. Touch and keyboard (Enter/Space) still toggle.
      const isMouse = (event as PointerEvent).pointerType === "mouse";
      if (item.classList.contains(OPEN_CLASS) && !isMouse) {
        closeAll();
      } else {
        open(item);
      }
    });

    item.addEventListener("focusout", (event) => {
      const next = event.relatedTarget as Node | null;
      if (next && !item.contains(next)) setOpen(item, false);
      if (!items.some((i) => i.classList.contains(OPEN_CLASS))) closeAll();
    });
  });

  document.addEventListener("keydown", (event) => {
    if (event.key !== "Escape") return;
    const current = items.find((item) => item.classList.contains(OPEN_CLASS));
    if (!current) return;
    closeAll();
    triggerOf(current)?.focus();
  });

  document.addEventListener("click", (event) => {
    if (!nav.contains(event.target as Node)) closeAll();
  });
}

/*
 * Mobile navigation: a menu button that opens the panel and +/- buttons that
 * expand one submenu at a time. Escape closes the panel.
 */
function initMobileNav(nav: HTMLElement) {
  const toggle = nav.querySelector<HTMLButtonElement>(
    "[data-mobile-nav-toggle]",
  );
  if (!toggle) return;

  const items = Array.from(
    nav.querySelectorAll<HTMLElement>("[data-mobile-nav-item]"),
  );

  const setItemOpen = (item: HTMLElement, open: boolean) => {
    item
      .querySelectorAll<HTMLElement>("[data-mobile-nav-trigger]")
      .forEach((trigger) =>
        trigger.setAttribute("aria-expanded", String(open)),
      );
    const sub = item.querySelector<HTMLElement>(".mobile-nav__sublinks");
    if (sub) sub.hidden = !open;
  };

  const setMenuOpen = (open: boolean) => {
    nav.classList.toggle(OPEN_CLASS, open);
    toggle.setAttribute("aria-expanded", String(open));
    if (!open) items.forEach((item) => setItemOpen(item, false));
  };

  toggle.addEventListener("click", () =>
    setMenuOpen(!nav.classList.contains(OPEN_CLASS)),
  );

  items.forEach((item) => {
    item
      .querySelectorAll<HTMLElement>("[data-mobile-nav-trigger]")
      .forEach((trigger) =>
        trigger.addEventListener("click", () => {
          const open = trigger.getAttribute("aria-expanded") !== "true";
          items.forEach((other) => setItemOpen(other, other === item && open));
        }),
      );
  });

  document.addEventListener("keydown", (event) => {
    if (event.key !== "Escape" || !nav.classList.contains(OPEN_CLASS)) return;
    setMenuOpen(false);
    toggle.focus();
  });

  // Close when the layout switches to the desktop navigation.
  const desktop = window.matchMedia("(min-width: 1280px)");
  desktop.addEventListener("change", (event) => {
    if (event.matches) setMenuOpen(false);
  });
}

/*
 * Each nav is only initialised once, as initNavigation can run several times
 * (see below). Otherwise every click toggles twice.
 */
const initOnce = (selector: string, init: (nav: HTMLElement) => void) => {
  document.querySelectorAll<HTMLElement>(selector).forEach((nav) => {
    if (nav.dataset.navReady) return;
    nav.dataset.navReady = "true";
    init(nav);
  });
};

const initNavigation = () => {
  initOnce("[data-desktop-nav]", initDesktopNav);
  initOnce("[data-mobile-nav]", initMobileNav);
};

/*
 * The script is loaded in the footer, so the navs already exist: start right
 * away. Cookiebot's automatic blocking holds back DOMContentLoaded listeners
 * until it has finished (also on domains not registered in Cookiebot), which
 * left the menus dead. The listener is only a fallback for loading in <head>.
 */
initNavigation();
window.addEventListener("DOMContentLoaded", initNavigation);
