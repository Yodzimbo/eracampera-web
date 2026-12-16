<?php

declare(strict_types=1);

it('s15-1, s15-2: nieznany adres ma status 404 i wskazuje dalszą drogę', function () {
    $this->get('/strona-ktorej-nie-ma')
        ->assertNotFound()
        ->assertSee('<title>Nie ma takiej strony – '.config('app.name').'</title>', escape: false)
        ->assertSeeTextInOrder([
            'Nie ma takiej strony',
            'Pod adresem /strona-ktorej-nie-ma nic nie ma. Adres mógł się zmienić albo ma literówkę.',
            'Wróć na stronę główną',
        ]);
});

it('w treści ma jeden link, na stronę główną', function () {
    $html = (string) $this->get('/strona-ktorej-nie-ma')->getContent();

    expect(linksIn($html, 'main'))->toBe([['Wróć na stronę główną', route('home')]]);
});

it('pokazuje wpisany adres jako zwykły tekst', function (string $path, string $expected) {
    $this->get($path)
        ->assertNotFound()
        ->assertSee($expected, escape: false);
})->with([
    'znaczniki HTML' => ['/%3Cscript%3Ealert(1)%3C%2Fscript%3E', '/&lt;script&gt;alert(1)&lt;/script&gt;'],
    'polskie litery' => ['/kampery/%C5%82%C3%B3d%C5%BA', '/kampery/łódź'],
]);
