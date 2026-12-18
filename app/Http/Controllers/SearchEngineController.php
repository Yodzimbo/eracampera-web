<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\View\SitemapPages;
use Illuminate\Http\Response;

/**
 * Pliki dla wyszukiwarki. Składa je serwer, bo zależą od danych w panelu i od SEARCH_INDEXING.
 */
class SearchEngineController extends Controller
{
    public function sitemap(): Response
    {
        return response()->view('seo.sitemap', ['urls' => SitemapPages::urls()], headers: ['Content-Type' => 'application/xml; charset=utf-8']);
    }

    public function robots(): Response
    {
        $lines = config('seo.indexing')
            ? ['User-agent: *', 'Disallow: /admin', '', 'Sitemap: '.route('sitemap')]
            : ['User-agent: *', 'Disallow: /'];

        return response(implode("\n", $lines)."\n", headers: ['Content-Type' => 'text/plain; charset=utf-8']);
    }
}
