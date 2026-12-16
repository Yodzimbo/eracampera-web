// Menu na telefonie (s17-2). Bez skryptu te same strony są w stopce.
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

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !menu.hidden) {
            show(false);
            toggle.focus();
        }
    });
}
