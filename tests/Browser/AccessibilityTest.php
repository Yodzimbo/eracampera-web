<?php

declare(strict_types=1);

// Bramka 06 (D127): każda strona dla klienta przechodzi axe bez żadnego naruszenia, także drobnego.
it('żadna strona nie ma błędów dostępności', function (int $width) {
    $page = visit('/')->resize($width, 900);

    foreach (everyPublicPath() as $path) {
        $page->navigate($path)->assertNoAccessibilityIssues(level: 3);
    }
})->with([390, 1440]);

it('formularz z błędami i otwarte menu nie mają błędów dostępności', function () {
    publishedCamper(['slug' => 'baron-573']);

    visit('/zapytanie')->resize(390, 900)
        ->click('[data-menu-toggle]')->assertNoAccessibilityIssues(level: 3)
        ->click('[data-menu-toggle]')
        ->click('button[type=submit]')->assertSee('Popraw zaznaczone pola (5).')
        ->assertNoAccessibilityIssues(level: 3);
});
