// Powiększanie rzutu wnętrza (D77, s02-4). Escape zamyka <dialog> sam.
const dialog = document.querySelector('[data-floor-plan-dialog]');

if (dialog) {
    const LEVELS = [1, 1.5, 2, 3];
    const PADDING = 32;
    const area = dialog.querySelector('[data-area]');
    const image = dialog.querySelector('[data-image]');
    const zoomIn = dialog.querySelector('[data-zoom-in]');
    const zoomOut = dialog.querySelector('[data-zoom-out]');
    const last = LEVELS.length - 1;
    let level = 0;
    let ratio = 1;
    let opener = null;

    // Wyłączony przycisk traci fokus, a z nim przestałyby działać klawisze + i −.
    const disable = (button, disabled) => {
        if (disabled && document.activeElement === button) {
            area.focus({ preventScroll: true });
        }
        button.disabled = disabled;
    };

    // Zmiana powiększenia zostawia w środku okna to samo miejsce rzutu.
    const resize = () => {
        const x = (area.scrollLeft + area.clientWidth / 2) / area.scrollWidth;
        const y = (area.scrollTop + area.clientHeight / 2) / area.scrollHeight;
        const fitted = Math.min(area.clientWidth - PADDING, (area.clientHeight - PADDING) * ratio);

        image.style.width = `${Math.round(fitted * LEVELS[level])}px`;
        image.classList.toggle('cursor-zoom-in', level < last);
        image.classList.toggle('cursor-zoom-out', level === last);
        disable(zoomIn, level === last);
        disable(zoomOut, level === 0);
        area.scrollTo(x * area.scrollWidth - area.clientWidth / 2, y * area.scrollHeight - area.clientHeight / 2);
    };

    const zoom = (next) => {
        level = Math.min(last, Math.max(0, next));
        resize();
    };

    document.addEventListener('click', (event) => {
        const button = event.target.closest('[data-floor-plan]');

        if (!button) {
            return;
        }

        const plan = button.querySelector('img');
        opener = button;
        image.src = plan.src;
        image.alt = plan.alt;
        // Atrybuty, a nie plan.width: ta własność oddaje rozmiar na ekranie.
        ratio = plan.getAttribute('width') / plan.getAttribute('height');
        dialog.querySelector('[data-title]').textContent = button.dataset.floorPlan;
        dialog.showModal();

        // Na telefonie w pionie dopasowany rzut byłby tak mały jak na stronie: zaczynamy od 2×, od przodu kampera.
        const portrait = area.clientWidth < area.clientHeight;
        zoom(portrait ? 2 : 0);
        if (portrait) {
            area.scrollLeft = 0;
        }
        dialog.querySelector('[data-close]').focus();
    });

    zoomIn.addEventListener('click', () => zoom(level + 1));
    zoomOut.addEventListener('click', () => zoom(level - 1));
    image.addEventListener('click', () => zoom(level === last ? 0 : level + 1));
    dialog.querySelector('[data-close]').addEventListener('click', () => dialog.close());

    dialog.addEventListener('click', (event) => {
        // Kliknięcie w tło wokół ramki.
        if (event.target === dialog) {
            dialog.close();
        }
    });

    dialog.addEventListener('keydown', (event) => {
        if (event.ctrlKey || event.metaKey) {
            return;
        }
        const step = { '+': 1, '=': 1, '-': -1 }[event.key];
        if (step) {
            event.preventDefault();
            zoom(level + step);
        }
    });

    dialog.addEventListener('close', () => opener?.focus({ preventScroll: true }));
    addEventListener('resize', () => dialog.open && resize());
}
