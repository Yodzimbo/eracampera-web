// Pasek przewijany w bok (D48): strzałki i klawisze ← →, a gdy jest [data-current], także licznik „1 z 2”.
// Bez skryptu strzałki i licznik są ukryte, a pasek przewija się palcem.
for (const carousel of document.querySelectorAll('[data-carousel]')) {
    const track = carousel.querySelector('[data-track]');
    const previous = carousel.querySelector('[data-previous]');
    const next = carousel.querySelector('[data-next]');
    const current = carousel.querySelector('[data-current]');

    if (!track || !previous || !next) {
        continue;
    }

    const items = [...track.children];
    const position = (item) => item.offsetLeft - items[0].offsetLeft;
    const distance = (item) => Math.abs(position(item) - track.scrollLeft);
    const atEnd = () => track.scrollLeft + track.clientWidth >= track.scrollWidth - 2;
    // Ostatni element nie zawsze dochodzi do lewej krawędzi, dlatego na końcu paska to on jest bieżący.
    const index = () => (atEnd() ? items.length - 1 : items.reduce((best, item, i) => (distance(item) < distance(items[best]) ? i : best), 0));

    const go = (step) => {
        const target = items[Math.min(items.length - 1, Math.max(0, index() + step))];
        const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
        track.scrollTo({ left: position(target), behavior: calm ? 'auto' : 'smooth' });
    };

    // Wyłączony przycisk traci fokus, dlatego przejmuje go druga strzałka.
    const disable = (button, disabled, other) => {
        const focused = document.activeElement === button;
        button.disabled = disabled;
        if (disabled && focused) {
            other.disabled = false;
            other.focus({ preventScroll: true });
        }
    };

    const sync = () => {
        const scrolls = track.scrollWidth > track.clientWidth + 2;
        disable(previous, track.scrollLeft <= 2, next);
        disable(next, atEnd(), previous);
        const label = String(index() + 1);
        // Czytnik ekranu ogłasza licznik, więc zmieniamy go tylko, gdy jest inny.
        if (current && current.textContent !== label) {
            current.textContent = label;
        }
        // Kafle kamperów są na komputerze siatką i nie ma czego przewijać klawiaturą.
        if (scrolls) {
            track.tabIndex = 0;
        } else {
            track.removeAttribute('tabindex');
        }
    };

    previous.addEventListener('click', () => go(-1));
    next.addEventListener('click', () => go(1));
    track.addEventListener('scroll', () => requestAnimationFrame(sync), { passive: true });
    track.addEventListener('keydown', (event) => {
        // Ze strzałką przeglądarka ma własne skróty, np. Alt+← to „Wstecz”.
        if (event.altKey || event.ctrlKey || event.metaKey || event.shiftKey) {
            return;
        }
        const step = { ArrowLeft: -1, ArrowRight: 1 }[event.key];
        if (step && track.hasAttribute('tabindex')) {
            event.preventDefault();
            go(step);
        }
    });
    addEventListener('resize', sync);
    sync();
}
