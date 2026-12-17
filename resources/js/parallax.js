// Zdjęcie główne przewija się wolniej niż strona i lekko się powiększa, jak w makiecie. Bez skryptu stoi w miejscu.
const layer = document.querySelector('[data-parallax]');

if (layer && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
    let waiting = false;

    const move = () => {
        waiting = false;
        const { top, bottom, height } = layer.parentElement.getBoundingClientRect();

        if (bottom < 0) {
            return;
        }

        const scrolled = Math.max(0, -top);
        layer.style.transform = `translate3d(0, ${(scrolled * 0.35).toFixed(1)}px, 0) scale(${(1 + Math.min(1, scrolled / height) * 0.06).toFixed(4)})`;
    };

    const request = () => {
        if (!waiting) {
            waiting = true;
            requestAnimationFrame(move);
        }
    };

    addEventListener('scroll', request, { passive: true });
    addEventListener('resize', request);
    move();
}
