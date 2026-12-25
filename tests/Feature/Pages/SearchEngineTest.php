<?php

declare(strict_types=1);

use App\Enums\LegalDocumentKey;
use App\View\SitemapPages;
use Database\Seeders\DatabaseSeeder;
use Dom\HTMLDocument;

it('mapa witryny ma strony dla klientów, opublikowane kampery i tylko zatwierdzone dokumenty', function () {
    publishedCamper(['slug' => 'baron-573', 'position' => 2]);
    publishedCamper(['slug' => 'baron-65', 'position' => 1]);
    publishedCamper(['slug' => 'szkic', 'status' => 'draft']);
    approvedDocument(LegalDocumentKey::PrivacyPolicy);
    approvedDocument(LegalDocumentKey::RentalTerms);
    approvedDocument(LegalDocumentKey::RentalAgreement);

    $xml = (string) $this->get('/sitemap.xml')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=utf-8')
        ->getContent();

    $urls = array_map(fn (SimpleXMLElement $url): string => (string) $url->loc, iterator_to_array(simplexml_load_string($xml)->url, preserve_keys: false));

    expect($urls)->toBe([
        route('home'), route('campers.index'), route('pricing'), route('how-it-works'), route('rental-rules'), route('faq'),
        route('handbook.index'), route('about'), route('contact'), route('inquiries.create'),
        route('campers.show', 'baron-65'), route('campers.show', 'baron-573'),
        route('legal.rental-terms'), route('legal.privacy-policy'),
    ]);
});

it('robots.txt pokazuje wyszukiwarce mapę witryny i zamyka panel', function () {
    $this->get('/robots.txt')
        ->assertOk()
        ->assertHeader('Content-Type', 'text/plain; charset=utf-8')
        ->assertContent("User-agent: *\nDisallow: /admin\n\nSitemap: ".route('sitemap')."\n");
});

it('wersja próbna jest zamknięta dla wyszukiwarki w robots.txt i w nagłówku każdej odpowiedzi', function () {
    config(['seo.indexing' => false]);

    $this->get('/robots.txt')->assertContent("User-agent: *\nDisallow: /\n")->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    $this->get('/')->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    $this->get('/admin/login')->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow');
});

it('strona dla wyszukiwarki nie ma nagłówka noindex', function () {
    $this->get('/')->assertOk()->assertHeaderMissing('X-Robots-Tag');
});

it('adres kanoniczny jest bez parametrów, a strony z noindex go nie mają', function () {
    publishedCamper(['slug' => 'baron-573']);

    $this->get('/kampery?typ=alkowa')->assertSee('<link rel="canonical" href="'.route('campers.index').'">', escape: false);
    $this->get('/zapytanie?kamper=baron-573')->assertSee('<link rel="canonical" href="'.route('inquiries.create').'">', escape: false);

    foreach (['/kampery/porownaj', '/offline'] as $path) {
        $this->get($path)->assertSee('<meta name="robots" content="noindex">', escape: false)->assertDontSee('rel="canonical"', escape: false);
    }

    $this->get('/strona-ktorej-nie-ma')->assertNotFound()->assertSee('<meta name="robots" content="noindex">', escape: false)
        ->assertDontSee('rel="canonical"', escape: false);
});

it('s00-8: każda strona z mapy witryny ma jeden H1 i własny tytuł oraz opis', function () {
    $this->seed(DatabaseSeeder::class);
    foreach (LegalDocumentKey::cases() as $key) {
        approvedDocument($key);
    }

    $titles = [];

    foreach (SitemapPages::urls() as $url) {
        $html = (string) $this->get($url)->assertOk()->getContent();
        $page = HTMLDocument::createFromString($html, LIBXML_NOERROR);
        $description = $page->querySelector('meta[name="description"]')?->getAttribute('content');

        expect($page->querySelectorAll('h1'))->toHaveCount(1, "{$url}: jeden H1")
            ->and($description)->not->toBeEmpty("{$url}: opis");

        $titles[$url] = (string) $page->querySelector('title')?->textContent;
    }

    expect($titles)->toHaveCount(count(array_unique($titles)));
});
