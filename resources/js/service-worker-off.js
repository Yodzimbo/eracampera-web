// Wyłącznik działania bez sieci (SERVICE_WORKER=false). Przeglądarka sprawdza skrypt przy każdym wejściu na stronę,
// także wtedy, gdy stronę podała z pamięci, więc ten skrypt dociera do każdego klienta, który ma poprzedni.
addEventListener('install', () => skipWaiting());

addEventListener('activate', (event) => {
    event.waitUntil((async () => {
        const ours = (await caches.keys()).filter((name) => name.startsWith('eracampera-'));
        await Promise.all(ours.map((name) => caches.delete(name)));
        await registration.unregister();
    })());
});
