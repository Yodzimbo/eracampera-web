// Porównanie kamperów (D79). Wybór jest w pamięci przeglądarki, bez konta. Stronę porównania składa serwer z adresu ?modele=.
const KEY = 'eracampera-porownanie';
let memory = null; // gdy przeglądarka nie pozwala zapisywać, wybór działa do zamknięcia strony

const read = () => {
    if (memory) {
        return memory;
    }
    try {
        const saved = JSON.parse(localStorage.getItem(KEY));

        return Array.isArray(saved) ? [...new Set(saved.filter((slug) => /^[a-z0-9-]+$/.test(slug)))] : [];
    } catch {
        return [];
    }
};

const save = (slugs) => {
    try {
        localStorage.setItem(KEY, JSON.stringify(slugs));
        memory = null;
    } catch {
        memory = slugs;
    }
};

const addressOf = (url, slugs) => `${url}?modele=${slugs.join(',')}`;

// Lista i karta kampera: pola „Dodaj do porównania” i link do porównania.
const root = document.querySelector('[data-compare]');

if (root) {
    const names = JSON.parse(root.dataset.compare);
    const max = Number(root.dataset.max);
    const toggles = [...document.querySelectorAll('[data-compare-toggle]')];
    const part = (name) => root.querySelector(`[data-compare-${name}]`);
    const link = part('link');
    const url = link.href;
    // Kamper ukryty w panelu po zapamiętaniu wyboru nie liczy się do porównania.
    const chosen = () => read().filter((slug) => Object.hasOwn(names, slug)).slice(0, max);

    const sync = () => {
        const slugs = chosen();
        const full = slugs.length >= max;

        for (const toggle of toggles) {
            toggle.checked = slugs.includes(toggle.value);
            toggle.disabled = full && !toggle.checked;
        }

        part('one').hidden = slugs.length !== 1;
        part('full').hidden = !full || slugs.length === Object.keys(names).length;
        part('count').textContent = String(slugs.length);
        link.hidden = slugs.length < 2;
        link.href = addressOf(url, slugs);

        if (part('tray')) {
            part('names').textContent = slugs.map((slug) => names[slug]).join(', ');
            part('tray').hidden = slugs.length === 0;
        }
    };

    for (const toggle of toggles) {
        toggle.addEventListener('change', () => {
            const others = chosen().filter((slug) => slug !== toggle.value);
            save(toggle.checked ? [...others, toggle.value] : others);
            sync();
        });
    }

    part('clear')?.addEventListener('click', () => {
        // Przycisk znika razem z paskiem, więc fokus wraca do pola, od którego zaczął się wybór.
        const first = toggles.find((toggle) => toggle.checked);
        save([]);
        sync();
        first?.focus({ preventScroll: true });
    });

    // Element, do którego prowadzi Tab, nie chowa się pod paskiem (s06-4). Wysokość zależy od liczby modeli.
    if (part('tray')) {
        new ResizeObserver(() => {
            document.documentElement.style.scrollPaddingBottom = `${root.offsetHeight + 8}px`;
        }).observe(root);
    }

    // Także po „Wstecz” i po zmianie w drugiej karcie przeglądarki.
    addEventListener('pageshow', sync);
    addEventListener('storage', sync);
    sync();
}

// Strona porównania: dodanie, usunięcie i wyczyszczenie to linki. Samo otwarcie cudzego linku nie zmienia wyboru.
for (const change of document.querySelectorAll('[data-compare-save]')) {
    change.addEventListener('click', () => save(change.dataset.compareSave.split(',').filter(Boolean)));
}

const page = document.querySelector('[data-compare-restore]');

if (page) {
    const restore = () => {
        const slugs = read();

        if (slugs.length > 0) {
            location.replace(addressOf(page.dataset.compareRestore, slugs));
        }
    };

    // Od razu, zanim klient zobaczy „Nie wybrano”. `pageshow` jest dla powrotu przyciskiem „Wstecz”.
    restore();
    addEventListener('pageshow', (event) => event.persisted && restore());
}
