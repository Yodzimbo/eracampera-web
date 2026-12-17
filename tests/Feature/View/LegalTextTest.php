<?php

declare(strict_types=1);

use App\View\LegalText;

it('dzieli treść na wstęp i paragrafy, a listy zachowują numer początkowy', function () {
    $text = LegalText::fromMarkdown("Wstęp **ważny**.\n\n## § 1. Kaucja\n\n4. Czwarty\n5. Piąty\n\n### Podtytuł\n\n- punkt\n\n## Załącznik\n\nTreść ąę.");

    expect((string) $text->intro)->toContain('<strong>ważny</strong>')
        ->and(array_map(fn (array $section): array => [$section['anchor'], $section['number'], $section['title']], $text->sections))->toBe([
            ['par-1', "§\u{00A0}1", 'Kaucja'],
            ['czesc-2', null, 'Załącznik'],
        ])
        ->and((string) $text->sections[0]['html'])->toContain('<ol start="4">')->toContain('<h3>Podtytuł</h3>')->toContain('<li>punkt</li>')
        ->and((string) $text->sections[1]['html'])->toContain('<p>Treść ąę.</p>');
});

it('adresy paragrafów nie powtarzają się, także gdy załącznik liczy od nowa', function () {
    $text = LegalText::fromMarkdown("## § 1. A\n\n## §2 B\n\n## § 2a. C\n\n## **§ 1. D**\n\n## Załącznik");

    expect(array_column($text->sections, 'anchor'))->toBe(['par-1', 'par-2', 'par-2a', 'czesc-4', 'czesc-5'])
        ->and(array_column($text->sections, 'title'))->toBe(['A', 'B', 'C', 'D', 'Załącznik']);
});

it('pusta treść nie ma wstępu ani paragrafów', function (?string $markdown) {
    expect(LegalText::fromMarkdown($markdown))->intro->toBeNull()->sections->toBe([]);
})->with([null, '', "\n"]);

it('nie wpuszcza na stronę HTML, obrazków ani groźnych linków', function () {
    $text = LegalText::fromMarkdown("<script>alert(1)</script>\n\n![podgląd](https://example.com/a.png)\n\n[zły](javascript:alert(1)) [dobry](https://example.com)\n\n## § 1. <img src=x onerror=alert(1)> Tytuł\n\n<iframe src=\"https://example.com\"></iframe>");

    expect($text->intro.$text->sections[0]['html'].$text->sections[0]['title'])
        ->not->toContain('<script')->not->toContain('<img')->not->toContain('javascript:')->not->toContain('<iframe')->not->toContain('onerror')
        ->toContain('href="https://example.com"');
});

it('rozpoznaje ślady projektu', function (string $markdown, ?string $part) {
    expect(LegalText::unfinishedPart($markdown))->toBe($part);
})->with([
    'pole do uzupełnienia' => ['NIP __FIRMA_NIP__.', '__FIRMA_NIP__'],
    'zmienna z innych tekstów' => ['Kaucja {kaucja}.', '{kaucja}'],
    'notatka' => ["Tekst.\n\n**Notatka dla prawnika:** sprawdzić", 'Notatka dla prawnika'],
    'wariant' => ['**Wariant A (zespół):**', 'Wariant A'],
    'pole małymi literami' => ['NIP __firma_nip__.', '__firma_nip__'],
    'zmienna ze spacjami' => ['Kaucja { kaucja }.', '{ kaucja }'],
    'pole w nawiasie' => ['Adres: [DO UZUPEŁNIENIA].', 'DO UZUPEŁNIENIA'],
    'dopisek w środku' => ['Status: PROJEKT', 'PROJEKT'],
    'dopisek' => ["PROJEKT - wymaga weryfikacji\n\nTekst", 'PROJEKT'],
    'gotowy tekst' => ["__Ważne:__ projekt umowy i wariant wyposażenia.\n\n## § 1. Kaucja", null],
]);

it('rozpoznaje zapis, który na stronie wyglądałby inaczej', function (string $markdown, ?string $part) {
    expect(LegalText::unsupportedPart($markdown))->toBe($part);
})->with([
    'nawias ostry' => ['Adres: <adres firmy>.', '<adres firmy>'],
    'blok HTML' => ["<div class=\"a\">\nKlauzula\n</div>", '<div class="a">'],
    'komentarz' => ["Tekst\n\n<!-- ukryty", '<!--'],
    'skreślenie' => ['~~Zadatek~~ kaucja', '~~'],
    'obrazek' => ['![Skan](https://example.com/a.png)', '!['],
    'podkreślony nagłówek' => ["Tekst.\n\nOstatni akapit\n---\n\nDalej", 'Ostatni akapit ---'],
    'gotowy tekst' => ["Opłata < 100 zł, a kara > 50 zł.\n\n---\n\n<https://example.com> i <kontakt@example.com>\n\n- punkt\n- drugi\n\n| A | B |\n|---|---|\n| 1 | 2 |", null],
]);
