<?php

declare(strict_types=1);

use Database\Seeders\DatabaseSeeder;

it('zdjęcie główne rusza się przy wejściu i zostaje w tyle przy przewijaniu', function (string $path) {
    $this->seed(DatabaseSeeder::class);

    $page = visit($path)->resize(1440, 900)->assertVisible('[data-parallax]');
    expect($page->script('getComputedStyle(document.querySelector("[data-parallax] img")).animationName'))->toBe('hero-photo');

    // Strona przewinięta o 400 px, zdjęcie o 35% mniej (bez wysokości nagłówka).
    $shift = $page->script('new Promise((done) => { scrollTo(0, 400); setTimeout(() => done(new DOMMatrix(getComputedStyle(document.querySelector("[data-parallax]")).transform).m42), 300); })');
    expect($shift)->toBeBetween(100, 140);
})->with(['/', '/kampery/baron-573']);
