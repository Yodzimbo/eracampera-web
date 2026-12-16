// /kampery?typ=alkowa przewija do pierwszego kampera tego typu, a nieznana wartość do całej listy (s06-3).
const type = new URLSearchParams(location.search).get('typ');
const fleet = document.getElementById('nasze-kampery');
// Po odświeżeniu i po „Wstecz” przeglądarka sama wraca w to samo miejsce.
const returning = ['reload', 'back_forward'].includes(performance.getEntriesByType('navigation')[0]?.type);

if (type !== null && fleet && !returning) {
    const card = [...fleet.querySelectorAll('[data-type]')].find((element) => element.dataset.type === type);

    (card ?? fleet).scrollIntoView({ block: 'start', inline: 'start' });
    // Następny Tab trafia do linków tego kampera.
    card?.focus({ preventScroll: true });
}
