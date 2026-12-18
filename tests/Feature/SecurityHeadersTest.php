<?php

declare(strict_types=1);

dataset('adresy', [
    'strona główna' => '/',
    'logowanie do panelu' => '/admin/login',
    'nieznany adres' => '/strona-ktorej-nie-ma',
    'robots.txt' => '/robots.txt',
]);

it('każda odpowiedź ma nagłówki bezpieczeństwa', function (string $url) {
    $this->get($url)
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()')
        ->assertHeader('Content-Security-Policy', "frame-ancestors 'self'; base-uri 'self'; object-src 'none'; form-action 'self'");
})->with('adresy');

it('Strict-Transport-Security jest tylko przy połączeniu HTTPS', function () {
    $this->get('http://localhost/')->assertHeaderMissing('Strict-Transport-Security');
    $this->get('https://localhost/')->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
});
