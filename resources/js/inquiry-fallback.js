// Gdy skrypt formularza się nie wczyta, pola zostają zablokowane. Po chwili mówimy dlaczego i podajemy telefon.
// Działający formularz sam usuwa ten komunikat.
setTimeout(() => document.querySelector('[data-form-fallback]')?.removeAttribute('hidden'), 8000);
