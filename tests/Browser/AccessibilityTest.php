<?php

declare(strict_types=1);

// Bramka 06 (D127): każda strona dla klienta przechodzi axe bez żadnego naruszenia, także drobnego.
// Pomiar dopiero w stanie końcowym: w trakcie przejścia albo animacji axe liczy kolory pośrednie (#65).
// Scenariusz: .ai/qa/dostepnosc/dostepnosc-001-kazda-strona-bez-bledow-axe.md
it('żadna strona nie ma błędów dostępności', function (int $width) {
    $page = visitForAudit('/', $width);

    foreach (everyPublicPath() as $path) {
        $page->navigate($path);
        expect($page->script('document.getAnimations().length'))->toBe(0, $path);
        $page->assertNoAccessibilityIssues(level: 3);
    }
})->with([390, 1440]);

// Scenariusz: .ai/qa/dostepnosc/dostepnosc-002-formularz-z-bledami-i-menu.md
it('formularz z błędami i otwarte menu nie mają błędów dostępności', function () {
    publishedCamper(['slug' => 'baron-573']);

    visitForAudit('/zapytanie')
        ->click('[data-menu-toggle]')->assertNoAccessibilityIssues(level: 3)
        ->click('[data-menu-toggle]')
        ->click('button[type=submit]')->assertSee('Popraw zaznaczone pola (5).')
        ->assertNoAccessibilityIssues(level: 3);
});
