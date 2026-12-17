// Działanie bez sieci (#29). Ten plik nie przechodzi przez Vite: wysyła go WebAppController pod /sw.js
// i dopisuje na początku VERSION i SETTINGS (App\View\OfflinePages).
const PAGES = `eracampera-strony-${VERSION}`; // strony, style i skrypty jednej wersji
const PHOTOS = 'eracampera-zdjecia'; // zdjęcia z panelu zostają po zmianie wersji
const MAX_PHOTOS = 80;
const SLOW_SERVER = 5000;
const FRESH_FOR = 60 * 60 * 1000;

const isKept = (path) => SETTINGS.always.includes(path) || SETTINGS.visited.includes(path)
    || (path.startsWith(SETTINGS.campers) && path !== SETTINGS.comparison);
const isAsset = (path) => path.startsWith('/build/') || path.startsWith('/images/') || /^\/livewire-[^/]+\/livewire[^/]*\.js$/.test(path);
const isPhoto = (path) => path.startsWith('/storage/');

const find = async (cache, key) => (await caches.open(cache)).match(key, { ignoreVary: true });

// Bez ciasteczek: zapamiętana strona nie ma nic z sesji klienta, a pobranie w tle nie nadpisuje tej sesji.
const download = (path) => fetch(path, { credentials: 'omit', cache: 'no-cache' });

const isPage = (response) => response.ok && !response.redirected && (response.headers.get('Content-Type') ?? '').startsWith('text/html');

// Pliki, bez których zapamiętana strona nie wygląda i nie działa. Zdjęcia tylko dla stron „zawsze”, resztę zbiera samo oglądanie.
const filesOf = (html, withPhotos) => [...html.matchAll(/(?:src|href)="([^"]+)"/g)]
    .map(([, address]) => new URL(address.replaceAll('&amp;', '&'), location.origin))
    .filter(({ origin, pathname }) => origin === location.origin && (isAsset(pathname) || (withPhotos && isPhoto(pathname))))
    .map(({ pathname, search }) => pathname + search);

const keepFiles = async (cache, files) => {
    const missing = await Promise.all([...new Set(files)].map(async (file) => (await cache.match(file, { ignoreVary: true })) ? null : file));

    // Brak jednego zdjęcia nie może zatrzymać reszty.
    await Promise.allSettled(missing.filter(Boolean).map((file) => cache.add(file)));
};

const keepPage = async (path) => {
    const response = await download(path);

    if (!isPage(response)) {
        throw new Error(`Nie można zapamiętać ${path}: ${response.status}`);
    }

    const cache = await caches.open(PAGES);
    const html = await response.clone().text();
    await cache.put(path, response);
    await keepFiles(cache, filesOf(html, SETTINGS.always.includes(path)));
};

const keepPhotos = async (files) => {
    const cache = await caches.open(PHOTOS);
    await keepFiles(cache, files);
    const all = await cache.keys();
    await Promise.all(all.slice(0, Math.max(0, all.length - MAX_PHOTOS)).map((photo) => cache.delete(photo)));
};

// Telefon awaryjny i Księga mają być aktualne, nawet jeśli klient otwiera tylko inne strony.
const refreshAlways = () => Promise.allSettled(SETTINGS.always.map(async (path) => {
    const saved = await find(PAGES, path);
    const age = Date.now() - Date.parse(saved?.headers.get('Date'));

    return age < FRESH_FOR ? undefined : keepPage(path);
}));

addEventListener('install', (event) => {
    event.waitUntil((async () => {
        const cache = await caches.open(PAGES);
        await cache.addAll(SETTINGS.assets);
        await Promise.all(SETTINGS.always.map(keepPage));

        // Strony zapamiętane w poprzedniej wersji odwołują się do starych plików, więc pobieramy je od nowa.
        const older = (await caches.keys()).filter((name) => name.startsWith('eracampera-strony-') && name !== PAGES);
        const saved = (await Promise.all(older.map(async (name) => (await caches.open(name)).keys()))).flat();
        const paths = new Set(saved.map(({ url }) => new URL(url).pathname).filter((path) => isKept(path) && !SETTINGS.always.includes(path)));
        await Promise.allSettled([...paths].map(keepPage));
        await skipWaiting();
    })());
});

addEventListener('activate', (event) => {
    event.waitUntil((async () => {
        const old = (await caches.keys()).filter((name) => name.startsWith('eracampera-') && ![PAGES, PHOTOS].includes(name));
        await Promise.all(old.map((name) => caches.delete(name)));
        await clients.claim();
    })());
});

// Przy pierwszej wizycie strona wczytała się, zanim ten skrypt zaczął działać, więc sama mówi, co klient widział.
addEventListener('message', (event) => {
    const { path, photos } = event.data;

    if (isKept(path)) {
        event.waitUntil(Promise.allSettled([keepPage(path), keepPhotos(photos.filter(isPhoto))]));
    }
});

const openPage = async (event, path) => {
    const kept = isKept(path);
    const saved = kept ? await find(PAGES, path) : undefined;

    const network = fetch(event.request).then((response) => {
        if (kept && isPage(response)) {
            // Adres z parametrami (?od=, utm) może zmieniać treść, dlatego zapamiętujemy stronę bez nich.
            const isPlain = new URL(event.request.url).search === '';
            const copy = isPlain ? response.clone() : null;
            event.waitUntil((isPlain ? caches.open(PAGES).then((cache) => cache.put(path, copy)) : keepPage(path)).catch(() => {}));
        } else if (kept && [404, 410].includes(response.status)) {
            // Kamper albo dokument zdjęty ze strony znika też z pamięci.
            event.waitUntil(caches.open(PAGES).then((cache) => cache.delete(path)));
        }
        event.waitUntil(refreshAlways());

        return response;
    });

    // Spóźniona odpowiedź nadal odświeża pamięć, a jej błąd nie trafia do konsoli.
    event.waitUntil(network.catch(() => {}));

    const answers = saved ? [network, new Promise((_, reject) => { setTimeout(reject, SLOW_SERVER); })] : [network];

    try {
        const response = await Promise.race(answers);

        return saved && response.status >= 500 ? saved : response;
    } catch {
        return saved ?? find(PAGES, SETTINGS.offline);
    }
};

const openFile = async (event, path) => {
    const saved = await caches.match(event.request, { ignoreVary: true });

    if (saved) {
        return saved;
    }

    const response = await fetch(event.request);

    if (response.status === 200) {
        const copy = response.clone();
        const { pathname, search } = new URL(event.request.url);
        event.waitUntil((isPhoto(path)
            ? caches.open(PHOTOS).then((cache) => cache.put(pathname, copy)).then(() => keepPhotos([]))
            : caches.open(PAGES).then((cache) => cache.put(pathname + search, copy))).catch(() => {}));
    }

    return response;
};

addEventListener('fetch', (event) => {
    const { request } = event;
    const { origin, pathname } = new URL(request.url);
    const isPanel = (address) => address !== '' && new URL(address).pathname.startsWith('/admin');

    // Wysyłki formularzy, inne domeny i panel idą prosto do sieci.
    if (request.method !== 'GET' || origin !== location.origin || isPanel(request.url) || isPanel(request.referrer)) {
        return;
    }

    if (request.mode === 'navigate') {
        event.respondWith(openPage(event, pathname));
    } else if (isAsset(pathname) || isPhoto(pathname)) {
        event.respondWith(openFile(event, pathname));
    }
});
