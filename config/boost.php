<?php

declare(strict_types=1);

/**
 * Ustawienia Laravel Boost scalane z domyślnymi z pakietu.
 *
 * Wyłączamy to, co w AGENTS.md było martwe albo sprzeczne z projektem:
 * odwołanie do katalogu `.ai/rules` (nie używamy go) i wskazówkę o Laravel Cloud
 * (hosting nie jest wybrany). Po zmianie uruchom `php artisan boost:update`.
 */
return [

    'rules' => [
        'enabled' => false,
        'scoped_guidelines' => false,
    ],

    'guidelines' => [
        'exclude' => ['deployments'],
    ],

];
