// Działanie bez sieci (#29): rejestracja skryptu z service-worker.js i przycisk na stronie „Jesteś offline”.
const address = document.documentElement.dataset.serviceWorker;

const turnOn = async () => {
    const controlled = navigator.serviceWorker.controller !== null;
    await navigator.serviceWorker.register(address, { updateViaCache: 'none' });

    if (!controlled) {
        const { active } = await navigator.serviceWorker.ready;
        const photos = [...document.images].filter((image) => image.complete && image.naturalWidth > 0).map((image) => new URL(image.currentSrc).pathname);
        active.postMessage({ path: location.pathname, photos });
    }
};

// Wyłącznik (SERVICE_WORKER=false): sprząta po skrypcie z wcześniejszej wizyty. Pamięć usuwa zawsze,
// bo zapis w tle trwający w chwili wyłączenia mógł ją założyć od nowa już po wyrejestrowaniu.
const turnOff = async () => {
    const registration = await navigator.serviceWorker.getRegistration();

    if (new URL(registration?.active?.scriptURL ?? location.href).pathname === '/sw.js') {
        await registration.unregister();
    }

    const ours = (await caches.keys()).filter((name) => name.startsWith('eracampera-'));
    await Promise.all(ours.map((name) => caches.delete(name)));
};

// Po wczytaniu strony, żeby pobieranie w tle nie opóźniało tego, co klient ogląda. Bez HTTPS przeglądarka tego nie ma.
if ('serviceWorker' in navigator) {
    addEventListener('load', () => (address ? turnOn() : turnOff()).catch(() => {}));
}

// Strona „Jesteś offline” zostaje pod adresem, na który klient chciał wejść, więc wystarczy wczytać ją od nowa (s16-2).
const retry = document.querySelector('[data-retry]');

if (retry) {
    const own = retry.dataset.retry;
    const message = document.querySelector('[data-still-offline]');
    const inquiry = document.querySelector('[data-offline-inquiry]');
    // Pod adresem potwierdzenia zapytanie już jest wysłane, więc nie namawiamy do drugiego.
    inquiry.hidden = location.pathname !== inquiry.dataset.offlineInquiry;

    retry.addEventListener('click', async () => {
        message.hidden = true;

        try {
            // Skrypt działania bez sieci nie odpowiada na HEAD, więc to prawdziwa próba połączenia.
            await fetch(own, { method: 'HEAD', cache: 'no-store' });
        } catch {
            message.hidden = false;

            return;
        }

        location.pathname === own ? location.assign('/') : location.reload();
    });
}
