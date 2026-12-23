<?php

declare(strict_types=1);

/**
 * Ustawienia Laravel Boost scalane z domyślnymi z pakietu.
 *
 * Wyłączamy to, co w AGENTS.md było martwe albo sprzeczne z projektem:
 * odwołanie do katalogu `.ai/rules` (nie używamy go) i wskazówkę o Laravel Cloud
 * (hosting nie jest wybrany). Sekcję o testach włączamy na stałe: bez tego Boost liczy
 * testy przez `artisan test --list-tests` i bez Playwrighta albo bazy ją pomija.
 * Po zmianie uruchom `php artisan boost:update`.
 */
return [

    'enforce_tests' => true,

    'rules' => [
        'enabled' => false,
        'scoped_guidelines' => false,
    ],

    'guidelines' => [
        'exclude' => ['deployments'],
    ],

];
