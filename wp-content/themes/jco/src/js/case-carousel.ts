/*
 * Case carousel block: arrow buttons for the scroll-snap track.
 */
function initCaseCarousel(carousel: HTMLElement) {
  const track = carousel.querySelector<HTMLElement>("[data-case-carousel-track]");
  const prev = carousel.querySelector<HTMLButtonElement>("[data-case-carousel-prev]");
  const next = carousel.querySelector<HTMLButtonElement>("[data-case-carousel-next]");
  if (!track || !prev || !next) {
    return;
  }

  // Scroll by one card (card width + gap).
  const step = () => {
    const card = track.firstElementChild as HTMLElement | null;
    const gap = parseFloat(getComputedStyle(track).columnGap) || 0;
    return card ? card.offsetWidth + gap : track.clientWidth;
  };

  const update = () => {
    const max = track.scrollWidth - track.clientWidth;
    prev.disabled = track.scrollLeft <= 1;
    next.disabled = track.scrollLeft >= max - 1;
    // Hide arrows when everything fits.
    carousel.classList.toggle("is-static", max <= 1);
  };

  prev.addEventListener("click", () => {
    track.scrollBy({ left: -step(), behavior: "smooth" });
  });
  next.addEventListener("click", () => {
    track.scrollBy({ left: step(), behavior: "smooth" });
  });
  track.addEventListener("scroll", update, { passive: true });
  window.addEventListener("resize", update);
  update();
}

document
  .querySelectorAll<HTMLElement>("[data-case-carousel]")
  .forEach(initCaseCarousel);
