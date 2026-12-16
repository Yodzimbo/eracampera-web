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

it('ma jeden link i nie prowadzi on do kolejnego 404', function () {
    $html = (string) $this->get('/strona-ktorej-nie-ma')->getContent();
    preg_match_all('/<a\s[^>]*href="([^"]*)"/', $html, $links);

    expect($links[1])->toBe([route('home')]);
    $this->get($links[1][0])->assertOk();
});

it('pokazuje wpisany adres jako zwykły tekst', function (string $path, string $expected) {
    $this->get($path)
        ->assertNotFound()
        ->assertSee($expected, escape: false);
})->with([
    'znaczniki HTML' => ['/%3Cscript%3Ealert(1)%3C%2Fscript%3E', '/&lt;script&gt;alert(1)&lt;/script&gt;'],
    'polskie litery' => ['/kampery/%C5%82%C3%B3d%C5%BA', '/kampery/łódź'],
]);
