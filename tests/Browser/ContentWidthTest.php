<?php

declare(strict_types=1);

use App\Enums\LegalDocumentKey;
use Database\Seeders\DatabaseSeeder;

it('na komputerze treść zajmuje całą szerokość strony, bez pustki po prawej', function (string $path, string $content) {
    $this->seed(DatabaseSeeder::class);
    approvedDocument(LegalDocumentKey::RentalTerms);

    $page = visit($path)->resize(1440, 900);
    $page->script('document.querySelectorAll("details").forEach((item) => { item.open = true; })');
    $gap = $page->script("(() => { const content = document.querySelector('{$content}'); return content.closest('section').getBoundingClientRect().right - content.getBoundingClientRect().right; })()");

    expect(abs($gap))->toBeLessThan(1);
})->with([
    'FAQ, odpowiedź' => ['/faq', 'details > div'],
    'Jak to działa, kroki' => ['/jak-to-dziala', '[aria-labelledby="kroki-h2"] ol'],
    'cennik, zadatek' => ['/cennik', '[aria-labelledby="zadatek-h2"] p'],
    'cennik, opłaty dodatkowe' => ['/cennik', '[aria-labelledby="oplaty-dodatkowe-h2"] dl'],
    'karta kampera, parametry' => ['/kampery/baron-573', '[aria-labelledby="parametry-h2"] table'],
    'Księga, ostrzeżenie' => ['/ksiega-pokladowa', '#toaleta .msg-warning'],
    'dokument prawny, paragraf' => ['/ogolne-warunki-najmu', '#par-1 p, #par-1 ol'],
    'Księga, podpowiedź' => ['/ksiega-pokladowa', 'main .hint'],
]);
