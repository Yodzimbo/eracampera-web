<?php

declare(strict_types=1);

use App\Models\User;
use Filament\Facades\Filament;

use function Pest\Laravel\actingAs;

/**
 * Treść SVG z adresu awatara, który panel wstawia do `<img>`.
 */
function avatarSvg(User $user): string
{
    $url = Filament::getUserAvatarUrl($user);

    expect($url)->toStartWith('data:image/svg+xml;base64,');

    return base64_decode(substr($url, strlen('data:image/svg+xml;base64,')), true);
}

it('panel rysuje awatar obsługi sam, bez ui-avatars.com i innych usług (#113)', function () {
    $user = User::factory()->staff()->create(['name' => 'Obsługa Testowa']);

    $html = actingAs($user)->get('/admin')->assertOk()->getContent();

    expect($html)->not->toContain('ui-avatars.com')
        ->and(Filament::getUserAvatarUrl($user))->toStartWith('data:image/svg+xml;base64,')
        ->and($html)->toContain(e(Filament::getUserAvatarUrl($user)));
});

it('awatar pokazuje inicjały konta', function (string $name, string $initials) {
    $svg = avatarSvg(User::factory()->make(['name' => $name]));

    expect($svg)->toContain(">{$initials}</text>");
})->with([
    'imię i nazwisko' => ['Obsługa Testowa', 'OT'],
    'jedno słowo' => ['Ola', 'O'],
    'znaki przed literą' => ['[SYSTEM] Łukasz', 'SŁ'],
    'małe litery i spacje na brzegach' => ['  ewa  ', 'E'],
    'trzy słowa' => ['Anna Maria Nowak', 'AM'],
    'cyfra zero' => ['007 Agent', '0A'],
]);

it('awatar nie wpuszcza znaczników z nazwy konta do SVG', function () {
    $svg = avatarSvg(User::factory()->make(['name' => '<b>Ala</b> &amp; "x"']));

    $document = new DOMDocument;
    expect($document->loadXML($svg))->toBeTrue()
        ->and($document->getElementsByTagName('b')->length)->toBe(0)
        ->and($document->getElementsByTagName('text')->item(0)->textContent)->toBe('BA');
});

it('awatar bez nazwy konta to poprawny obrazek bez tekstu', function () {
    $svg = avatarSvg(User::factory()->make(['name' => '!!!']));

    $document = new DOMDocument;
    expect($document->loadXML($svg))->toBeTrue()
        ->and($document->getElementsByTagName('text')->item(0)->textContent)->toBe('');
});
