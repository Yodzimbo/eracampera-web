<?php

declare(strict_types=1);

use App\Enums\PageKey;
use App\Models\CompanySettings;
use App\Models\Page;
use App\Models\RentalTerms;
use App\Models\Season;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Storage;

beforeEach(fn () => Storage::fake('public'));

it('pokazuje tytuł, wstęp i ceny sezonów z panelu w tej kolejności', function () {
    Season::factory()->create(['name' => 'Sezon wysoki', 'periods' => [['from' => '07-01', 'to' => '08-31']], 'price_per_day_grosze' => 695_00, 'min_days' => 7, 'position' => 2]);
    Season::factory()->create(['name' => 'Sezon niski', 'periods' => [['from' => '11-01', 'to' => '03-31']], 'price_per_day_grosze' => 400_00, 'min_days' => 3, 'position' => 1]);

    $this->get('/')
        ->assertOk()
        ->assertSeeTextInOrder([
            'Era Campera.', 'Twój wyjazd zaczyna się tutaj.',
            'Wynajem kamperów Wrocław', 'Kampery czekają w Kamieńcu Wrocławskim', 'Wybierz daty, zostaw telefon lub e-mail.',
            'Ile kosztuje wynajem?',
            'Sezon niski', "400\u{00A0}zł", 'listopad–marzec', '3 doby',
            'Sezon wysoki', "695\u{00A0}zł", 'lipiec–sierpień', '7 dób',
            'Zobacz cennik i warunki',
        ]);
});

it('s00-6: zmiana ceny sezonu zmienia ją na stronie głównej i w cenniku', function () {
    $season = Season::factory()->create(['price_per_day_grosze' => 400_00]);
    $season->update(['price_per_day_grosze' => 425_50]);

    foreach (['/', '/cennik'] as $path) {
        $this->get($path)->assertSeeText("425,50\u{00A0}zł")->assertDontSeeText("400\u{00A0}zł");
    }
});

it('bez sezonów mówi o aktualizacji i nie odsyła do pustego cennika', function () {
    $response = $this->get('/')
        ->assertOk()
        ->assertSeeText('Cennik właśnie aktualizujemy.')->assertDontSeeText('W cenie:');

    expect(array_column(linksIn((string) $response->getContent(), 'main'), 1))->toBe([route('handbook.index')]);
});

it('s00-8: ma jeden H1 oraz własny tytuł i opis dla wyszukiwarki', function () {
    $html = (string) $this->get('/')->getContent();

    expect(substr_count($html, '<h1'))->toBe(1)
        ->and($html)->toContain('<title>Wynajem kamperów Wrocław – '.config('app.name').'</title>')
        ->and($html)->toContain('<meta name="description" content="Kampery czekają w Kamieńcu Wrocławskim, tuż pod Wrocławiem. Na weekend, wakacje albo dłuższą podróż.">');
});

it('układ strony bez opisu nie dodaje pustego znacznika opisu', function () {
    $this->blade('<x-layout title="Przykład">Treść</x-layout>')
        ->assertSee('<title>Przykład', escape: false)
        ->assertDontSee('name="description"', escape: false);
});

it('żaden link nie prowadzi do 404', function () {
    $this->seed(DatabaseSeeder::class);
    $html = (string) $this->get('/')->getContent();
    preg_match_all('/<a\s[^>]*href="([^"]*)"/', $html, $links);

    expect($links[1])->not->toBeEmpty();
    foreach ($links[1] as $link) {
        if (str_starts_with($link, '#')) {
            expect($html)->toContain('id="'.substr($link, 1).'"');
        } elseif (str_starts_with($link, 'http') || str_starts_with($link, '/')) {
            $this->get($link)->assertOk();
        }
    }
});

it('s01-1: sekcje są w stałej kolejności', function () {
    $this->seed(DatabaseSeeder::class);

    $this->get('/')->assertSeeTextInOrder([
        'Twój wyjazd zaczyna się tutaj.', 'Wynajem kamperów Wrocław', 'Wybierz daty, zostaw telefon lub e-mail.', 'Nasze kampery', 'Elnagh Baron 573', 'Elnagh Baron 65',
        'Ile kosztuje wynajem?', 'Cztery kroki i ruszasz', 'Wszystko Ci pokażemy.', 'Gotowy kamper. Gotowy Ty. Czas ruszać.', 'Wybierz daty, zostaw telefon lub e-mail.',
    ])->assertSee('<img', escape: false);
});

it('s01-2, s00-6: karty zapytania i kroki biorą czas odpowiedzi i kaucję z panelu', function () {
    Season::factory()->create();
    CompanySettings::current()->update(['response_time' => 'w ciągu 5 godzin']);
    RentalTerms::current()->update(['deposit_grosze' => 4000_00]);

    $html = (string) $this->get('/')->assertSeeTextInOrder([
        'Odpowiemy w ciągu 5 godzin z ceną.', 'Nic nie płacisz i do niczego się nie zobowiązujesz.', "Kaucja 4000\u{00A0}zł jest zwrotna.",
        'W ciągu 5 godzin otrzymujesz od nas potwierdzenie', 'Odpowiemy w ciągu 5 godzin z ceną.', 'Nic nie płacisz',
    ])->getContent();

    expect(substr_count($html, 'Nic nie płacisz i do niczego się nie zobowiązujesz.'))->toBe(2);
});

it('s00-7: bez czasu odpowiedzi, kaucji, kamperów i zdjęć nie zostają puste miejsca', function () {
    Season::factory()->create();
    $page = Page::for(PageKey::Home);
    $page->update(['content' => [...$page->content, 'steps' => [], 'first_items' => [], 'final_kicker' => null, 'intro_text' => null, 'inquiry_text' => null, 'pricing_text' => null, 'first_text' => null]]);

    $html = (string) $this->get('/')->assertOk()
        ->assertDontSeeText('Odpowiemy')->assertDontSeeText('Kaucja')->assertDontSeeText('Nasze kampery')->assertDontSeeText('Najpierw zobacz kampery')
        ->assertDontSeeText('Cztery kroki')->assertDontSeeText('Prosto. Jasno.')->assertDontSeeText('m.in., jak')->assertDontSeeText('{kaucja}')->assertDontSeeText('{czas_odpowiedzi}')->getContent();

    expect($html)->not->toContain('<figure')->not->toMatch('~<p class="mt-\d text-ink-muted">\s*</p>~');
});

describe('sekcja Instagram', function () {
    beforeEach(function () {
        $this->seed(DatabaseSeeder::class);
        $this->showInstagram = function (?string $url, ?string $title, ?string $text = null): void {
            CompanySettings::current()->update(['instagram_url' => $url]);
            $page = Page::for(PageKey::Home);
            $page->update(['content' => [...$page->content, 'instagram_title' => $title, 'instagram_text' => $text]]);
        };
    });

    it('s01-9: bez adresu profilu albo bez tytułu sekcji jej nie ma', function (?string $url, ?string $title) {
        ($this->showInstagram)($url, $title, 'Pokazujemy trasy.');

        $this->get('/')->assertOk()->assertDontSee('id="instagram-h2"', escape: false)->assertDontSeeText('Pokazujemy trasy.');
    })->with([
        'sam tytuł' => [null, 'Zajrzyj na nasz profil'],
        'sam profil' => ['https://www.instagram.com/example/', null],
        'nic' => [null, null],
    ]);

    it('s01-9, s01-1: z profilem i tytułem sekcja jest ostatnia przed stopką', function () {
        ($this->showInstagram)('https://www.instagram.com/example/', 'Zajrzyj na nasz profil');

        $this->get('/')->assertSeeInOrder(['id="final-h2"', 'quick-inquiry', 'id="instagram-h2"', 'Zajrzyj na nasz profil', '@example na Instagramie', '</main>', '<footer'], escape: false);
    });

    it('s01-10: ma tytuł, tekst ze zmiennymi i link do profilu w tej samej karcie, bez zdjęć i skryptów z Instagrama', function () {
        CompanySettings::current()->update(['response_time' => 'w ciągu 5 godzin', 'emergency_phone' => null]);
        ($this->showInstagram)('https://www.instagram.com/example/', 'Zajrzyj na nasz profil', "Pokazujemy trasy.\nOdpisujemy {czas_odpowiedzi}.\nW nocy dzwoń {telefon_awaryjny}.");

        $html = (string) $this->get('/')->assertSeeTextInOrder(['Zajrzyj na nasz profil', 'Pokazujemy trasy. Odpisujemy w ciągu 5 godzin.', '@example na Instagramie'])->getContent();

        expect($html)->toContain('<p class="text-ink-muted mt-4">Pokazujemy trasy. Odpisujemy w ciągu 5 godzin.</p>')
            ->and(linksIn($html, 'section[aria-labelledby="instagram-h2"]'))->toBe([['@example na Instagramie', 'https://www.instagram.com/example/']])
            ->and(substr_count($html, 'instagram.com'))->toBe(2)
            ->and($html)->not->toContain('target="_blank"');
    });

    it('s01-10: bez tekstu zostaje sam tytuł i link', function () {
        ($this->showInstagram)('https://www.instagram.com/example/', 'Zajrzyj na nasz profil', null);

        $html = (string) $this->get('/')->getContent();

        expect($html)->toMatch('~<h2 id="instagram-h2"[^>]*>Zajrzyj na nasz profil</h2>\s*<a href="https://www.instagram.com/example/" class="tlink mt-3">~');
    });

    it('s01-10: podpis linku bierze nazwę profilu z adresu albo mówi „Instagram”', function (string $url, string $label) {
        ($this->showInstagram)($url, 'Zajrzyj na nasz profil');

        expect(linksIn((string) $this->get('/')->getContent(), 'section[aria-labelledby="instagram-h2"]'))->toBe([[$label, $url]]);
    })->with([
        'ukośnik na końcu' => ['https://www.instagram.com/example/', '@example na Instagramie'],
        'parametr igsh' => ['https://www.instagram.com/example?igsh=abc123', '@example na Instagramie'],
        'bez www i http' => ['http://instagram.com/example.pl_2', '@example.pl_2 na Instagramie'],
        'wielkie litery w domenie, dalsza ścieżka' => ['https://WWW.Instagram.com/Example/reels/', '@Example na Instagramie'],
        'skrócony link' => ['https://instagr.am/example', 'Instagram'],
        'inna domena' => ['https://notinstagram.com/example', 'Instagram'],
        'Instagram w ścieżce innej domeny' => ['https://example.com/instagram.com/example', 'Instagram'],
        'bez ścieżki' => ['https://www.instagram.com', 'Instagram'],
        'post zamiast profilu' => ['https://www.instagram.com/p/C0abc123/', 'Instagram'],
        'strona logowania' => ['https://www.instagram.com/accounts/login/?next=%2Fexample%2F', 'Instagram'],
        'znaki spoza nazwy profilu' => ['https://www.instagram.com/przykład/', 'Instagram'],
    ]);
});
