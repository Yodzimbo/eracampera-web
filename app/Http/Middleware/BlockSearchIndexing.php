<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Wersja próbna nie może trafić do wyszukiwarki, nawet gdy ktoś poda do niej link (#30).
 * Nagłówek działa też na PDF i obrazy, w których nie ma miejsca na meta robots.
 */
class BlockSearchIndexing
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! config('seo.indexing')) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        return $response;
    }
}
