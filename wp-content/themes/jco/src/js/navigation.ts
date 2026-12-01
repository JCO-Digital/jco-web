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

    trigger.addEventListener("click", () => {
      if (item.classList.contains(OPEN_CLASS)) {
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

window.addEventListener("DOMContentLoaded", () => {
  document
    .querySelectorAll<HTMLElement>("[data-desktop-nav]")
    .forEach(initDesktopNav);
});
