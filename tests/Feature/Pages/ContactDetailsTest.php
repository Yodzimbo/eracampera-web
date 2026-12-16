<?php

declare(strict_types=1);

use App\Models\CompanySettings;

dataset('strony z kontaktem', ['/', '/cennik', '/strona-ktorej-nie-ma']);

it('s17-1, s17-2, s17-4: telefon jest w nagłówku, na końcu menu i w stopce', function (string $path) {
    CompanySettings::current()->update(['phone' => '600 100 200']);
    $html = (string) $this->get($path)->getContent();
    $phone = ['600 100 200', 'tel:+48600100200'];

    expect(linksIn($html, 'header > div:first-child'))->toContain($phone)
        ->and(array_last(linksIn($html, '#menu-mobile')))->toBe($phone)
        ->and(linksIn($html, 'footer address'))->toBe([$phone]);
})->with('strony z kontaktem');

it('s17-4: stopka ma adres, e-mail, profile i dane rejestrowe', function (string $path) {
    CompanySettings::current()->update([
        'pickup_address' => 'ul. Przykładowa 2', 'email' => 'kontakt@example.com',
        'instagram_url' => 'https://example.com/ig', 'facebook_url' => 'https://example.com/fb',
        'legal_name' => 'Firma <Przykładowa>', 'nip' => '123-456-78-90', 'regon' => '123456789',
    ]);

    $html = (string) $this->get($path)
        ->assertSeeTextInOrder([
            'Warunki', 'Kontakt', 'ul. Przykładowa 2',
            '© '.now()->year.' EraCampera · Firma <Przykładowa> · NIP'."\u{00A0}".'123-456-78-90 · REGON'."\u{00A0}".'123456789',
        ])
        ->getContent();

    expect(linksIn($html, 'footer address'))->toBe([
        ['kontakt@example.com', 'mailto:kontakt@example.com'],
        ['Instagram', 'https://example.com/ig'],
        ['Facebook', 'https://example.com/fb'],
    ]);
})->with('strony z kontaktem');

it('s00-7: puste pole nie zostawia śladu', function (string $path) {
    $html = (string) $this->get($path)->assertDontSee('tel:')->assertDontSee('mailto:')->assertDontSee('<address', escape: false)
        ->assertDontSeeText('NIP')->assertDontSeeText('REGON')->getContent();

    expect($html)->not->toMatch('/__[A-Z]/')->not->toContain('·');
})->with('strony z kontaktem');
