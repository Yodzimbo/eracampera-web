import './carousel';
import './camper-type';
import './compare';
import './floor-plan';
import './inquiry-fallback';
import './offline';
import './parallax';

// Pliki kroju trafiają do manifestu, żeby układ strony mógł je wstępnie pobrać (Vite::asset).
import.meta.glob('../fonts/**/*.woff2');

// Menu na telefonie (s17-2). Bez skryptu przycisk jest ukryty, a linki są w stopce.
const toggle = document.querySelector('[data-menu-toggle]');
const menu = document.getElementById('menu-mobile');

if (toggle && menu) {
    const show = (open) => {
        menu.hidden = !open;
        toggle.setAttribute('aria-expanded', String(open));
    };

    toggle.addEventListener('click', () => show(menu.hidden));

    menu.addEventListener('click', (event) => {
        if (event.target.closest('a')) {
            show(false);
        }
    });

    // Po powrocie przyciskiem „Wstecz” przeglądarka pokazuje stronę w stanie z chwili wyjścia.
    window.addEventListener('pagehide', () => show(false));

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !menu.hidden) {
            show(false);
            toggle.focus();
        }
    });
}
