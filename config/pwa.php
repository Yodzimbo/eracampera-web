<?php

declare(strict_types=1);

return [
    // Działanie bez sieci. Wartość false wyrejestrowuje skrypt u klientów i czyści jego pamięć przy następnej wizycie.
    // Poza produkcją wyłączone: pod 127.0.0.1 skrypt przejąłby też inne projekty na tym samym porcie.
    'service_worker' => (bool) env('SERVICE_WORKER', env('APP_ENV') === 'production'),
];
