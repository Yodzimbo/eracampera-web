<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Nagłówki bezpieczeństwa w każdej odpowiedzi, także w panelu, PDF i stronach błędów (#30).
 *
 * CSP nie ogranicza skryptów, bo Livewire i Alpine wymagałyby wtedy wersji bez `eval`.
 * Ramki zamyka dla cudzych stron, żeby nikt nie podstawił naszego panelu ani formularza pod swój przycisk.
 */
class SetSecurityHeaders
{
    /** @var array<string, string> */
    private const array HEADERS = [
        'X-Content-Type-Options' => 'nosniff',
        'Referrer-Policy' => 'strict-origin-when-cross-origin',
        'X-Frame-Options' => 'SAMEORIGIN',
        'Permissions-Policy' => 'camera=(), microphone=(), geolocation=()',
        'Content-Security-Policy' => "frame-ancestors 'self'; base-uri 'self'; object-src 'none'; form-action 'self'",
    ];

    /**
     * Rok, bez `preload`: wpis na liście przeglądarek trudno potem cofnąć. Bez `includeSubDomains`:
     * poddomeny na hostingu (np. poczta) mogą nie mieć HTTPS, a przeglądarka pamięta nagłówek przez rok.
     */
    private const string STRICT_TRANSPORT_SECURITY = 'max-age=31536000';

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        foreach (self::HEADERS as $name => $value) {
            $response->headers->set($name, $value);
        }

        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', self::STRICT_TRANSPORT_SECURITY);
        }

        return $response;
    }
}
