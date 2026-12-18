<?php

declare(strict_types=1);

return [
    // Czy wyszukiwarka może pokazywać stronę. Wyłączone dodaje do każdej odpowiedzi X-Robots-Tag: noindex,
    // a robots.txt zamyka całą stronę, żeby wersja próbna na serwerze nie trafiła do Google.
    'indexing' => (bool) env('SEARCH_INDEXING', env('APP_ENV') === 'production'),
];
