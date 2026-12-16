<?php

declare(strict_types=1);

use App\Models\Season;

it('pokazuje tytuł, wstęp i ceny sezonów z panelu w tej kolejności', function () {
    Season::factory()->create(['name' => 'Sezon wysoki', 'periods' => [['from' => '07-01', 'to' => '08-31']], 'price_per_day_grosze' => 695_00, 'min_days' => 7, 'position' => 2]);
    Season::factory()->create(['name' => 'Sezon niski', 'periods' => [['from' => '11-01', 'to' => '03-31']], 'price_per_day_grosze' => 400_00, 'min_days' => 3, 'position' => 1]);

    $this->get('/')
        ->assertOk()
        ->assertSeeTextInOrder([
            'Era Campera.', 'Twój wyjazd zaczyna się tutaj.',
            'Wynajem kamperów Wrocław', 'Kampery czekają w Kamieńcu Wrocławskim',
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
        ->assertSeeText('Cennik właśnie aktualizujemy.');

    expect(linksIn((string) $response->getContent(), 'main'))->toBeEmpty();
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
    Season::factory()->create();
    preg_match_all('/<a\s[^>]*href="([^"]*)"/', (string) $this->get('/')->getContent(), $links);

    expect($links[1])->not->toBeEmpty();
    foreach ($links[1] as $link) {
        $this->get($link)->assertOk();
    }
});
