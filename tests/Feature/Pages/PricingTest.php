<?php

declare(strict_types=1);

use App\Models\Season;

it('s09-1: pokazuje cenę, terminy i minimum każdego sezonu w kolejności z panelu', function () {
    Season::factory()->create(['name' => 'Sezon wysoki', 'dates_label' => 'lipiec–sierpień', 'price_per_day_grosze' => 695_00, 'min_days' => 7, 'position' => 2]);
    Season::factory()->create(['name' => 'Sezon niski', 'dates_label' => 'listopad–marzec', 'price_per_day_grosze' => 400_00, 'min_days' => 3, 'position' => 1]);

    $this->get('/cennik')
        ->assertOk()
        ->assertSeeTextInOrder([
            'Sezon niski', "400\u{00A0}zł", 'za dobę', 'listopad–marzec', '3 doby',
            'Sezon wysoki', "695\u{00A0}zł", 'za dobę', 'lipiec–sierpień', '7 dób',
            'Ceny są takie same dla wszystkich kamperów.',
        ]);
});

it('mówi o aktualizacji, gdy nie ma żadnego sezonu', function () {
    $this->get('/cennik')
        ->assertOk()
        ->assertSeeText('Cennik właśnie aktualizujemy.')
        ->assertDontSeeText('Terminy');
});

it('otwiera stronę główną', function () {
    $this->get('/')->assertOk();
});
