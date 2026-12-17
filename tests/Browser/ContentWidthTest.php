<?php

declare(strict_types=1);

use Database\Seeders\DatabaseSeeder;

it('na komputerze treść zajmuje całą szerokość strony, bez pustki po prawej', function (string $path, string $content) {
    $this->seed(DatabaseSeeder::class);

    $page = visit($path)->resize(1440, 900);
    $page->script('document.querySelectorAll("details").forEach((item) => { item.open = true; })');
    $right = fn (string $selector): int => (int) round($page->script("document.querySelector('{$selector}').getBoundingClientRect().right"));

    expect($right($content))->toBe($right('main section'));
})->with([
    'FAQ, odpowiedź' => ['/faq', 'details > div'],
    'Jak to działa, kroki' => ['/jak-to-dziala', '[aria-labelledby="kroki-h2"] ol'],
    'cennik, zadatek' => ['/cennik', '[aria-labelledby="zadatek-h2"] p'],
    'cennik, opłaty dodatkowe' => ['/cennik', '[aria-labelledby="oplaty-dodatkowe-h2"] dl'],
    'Księga, ostrzeżenie' => ['/ksiega-pokladowa', '#toaleta .msg-warning'],
    'Księga, podpowiedź' => ['/ksiega-pokladowa', 'main .hint'],
]);
