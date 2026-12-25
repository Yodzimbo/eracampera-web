<?php

declare(strict_types=1);

use App\View\Navigation;
use Illuminate\Routing\RouteCollection;
use Illuminate\Support\Facades\Route;

dataset('strony', ['/', '/kampery', '/cennik', '/jak-to-dziala', '/zasady-najmu', '/faq', '/ksiega-pokladowa', '/o-nas', '/kontakt', '/strona-ktorej-nie-ma']);

it('s17-1, s17-2, s17-4: każda strona ma tylko pozycje, które dokądś prowadzą', function (string $path) {
    $html = (string) $this->get($path)->getContent();

    expect(linksIn($html, 'header'))->toBe([
        ['Era Campera', route('home')],
        ['Kampery', route('campers.index')],
        ['Cennik', route('pricing')],
        ['Jak to działa', route('how-it-works')],
        ['FAQ', route('faq')],
        ['O nas', route('about')],
        ['Kontakt', route('contact')],
        ['Sprawdź wolny termin', route('inquiries.create')],
        ['Kampery', route('campers.index')],
        ['Cennik', route('pricing')],
        ['Jak to działa', route('how-it-works')],
        ['FAQ', route('faq')],
        ['O nas', route('about')],
        ['Kontakt', route('contact')],
        ['Księga Pokładowa', route('handbook.index')],
    ])->and(linksIn($html, 'footer'))->toBe([
        ['Nasza flota', route('campers.index')],
        ['Cennik', route('pricing')],
        ['Wyposażenie', route('pricing').'#dodatki'],
        ['Sprawdź wolny termin', route('inquiries.create')],
        ['Jak to działa', route('how-it-works')],
        ['Zasady najmu', route('rental-rules')],
        ['FAQ', route('faq')],
        ['Księga Pokładowa', route('handbook.index')],
        ['O nas', route('about')],
    ]);
})->with('strony');

it('żaden link w nagłówku, menu i stopce nie prowadzi do 404', function (string $path) {
    $html = (string) $this->get($path)->getContent();

    foreach ([...linksIn($html, 'header'), ...linksIn($html, 'footer')] as [, $url]) {
        $this->get($url)->assertOk();
    }
})->with('strony');

it('s17-1, s17-2: pozycje są w kolejności z prototypu, a Księga tylko w menu na telefonie', function () {
    $html = (string) $this->get('/')->getContent();
    $labels = ['Kampery', 'Cennik', 'Jak to działa', 'FAQ', 'O nas', 'Kontakt'];

    expect(array_column(linksIn($html, 'header nav[aria-label="Główne"]'), 0))->toBe($labels)
        ->and(array_column(linksIn($html, '#menu-mobile'), 0))->toBe([...$labels, 'Księga Pokładowa']);
});

it('s17-4: kolumny stopki mają pozycje w kolejności z mapy witryny, a pusta kolumna jest ukryta', function () {
    $html = (string) $this->get('/')->assertSeeTextInOrder(['Przed podróżą', 'Warunki'])->getContent();

    expect(array_column(linksIn($html, 'footer [aria-labelledby="stopka-campers"]'), 0))
        ->toBe(['Nasza flota', 'Cennik', 'Wyposażenie', 'Sprawdź wolny termin'])
        ->and(array_column(linksIn($html, 'footer [aria-labelledby="stopka-before_trip"]'), 0))
        ->toBe(['Jak to działa', 'Zasady najmu', 'FAQ', 'Księga Pokładowa', 'O nas']);

    Route::setRoutes(new RouteCollection);
    foreach (['home' => '/', 'inquiries.create' => '/zapytanie', 'campers.index' => '/kampery'] as $name => $path) {
        Route::get($path, fn (): string => 'ok')->name($name);
    }
    Route::getRoutes()->refreshNameLookups();

    expect(array_keys(app(Navigation::class)->footer()))->toBe(['campers']);
});

it('s17-5: bez zatwierdzonych dokumentów stopka mówi, że się pojawią', function (string $path) {
    $this->get($path)->assertSeeTextInOrder([
        'Ty wybierasz kierunek.', 'My przygotowujemy resztę.',
        'Wynajem kamperów', 'Kamieniec Wrocławski',
        'Warunki', 'Dokumenty pojawią się po zatwierdzeniu.',
        '© '.now()->year,
    ]);
})->with('strony');
