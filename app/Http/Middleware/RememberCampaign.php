<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * Zapamiętuje w sesji, skąd klient przyszedł, żeby zapytanie wysłane kilka stron dalej znało kampanię (srv-6).
 */
class RememberCampaign
{
    public const string LANDING_PAGE = 'campaign.landing_page';

    public const string UTM = 'campaign.utm';

    /** Tylko tyle przyjmuje Vanyard, każda wartość do 200 znaków. */
    private const array PARAMETERS = ['source', 'medium', 'campaign'];

    public function handle(Request $request, Closure $next): Response
    {
        $session = $request->session();

        if (! $session->has(self::LANDING_PAGE)) {
            $session->put(self::LANDING_PAGE, Str::limit($request->getPathInfo(), 255, ''));
        }

        if (! $session->has(self::UTM) && ($utm = $this->utm($request)) !== []) {
            $session->put(self::UTM, $utm);
        }

        return $next($request);
    }

    /** @return array<string, string> */
    private function utm(Request $request): array
    {
        $utm = [];
        foreach (self::PARAMETERS as $parameter) {
            $value = $request->query("utm_{$parameter}");
            // Uszkodzone znaki z adresu zatrzymałyby później zapis zapytania.
            $clean = is_string($value) ? trim((string) preg_replace('/\p{C}+/u', '', mb_scrub($value))) : '';

            if ($clean !== '') {
                $utm[$parameter] = Str::limit($clean, 200, '');
            }
        }

        return $utm;
    }
}
