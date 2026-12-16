<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Testy funkcji nie wymagają zbudowanych stylów.
pest()->extend(TestCase::class)->use(RefreshDatabase::class)
    ->beforeEach(fn () => $this->withoutVite())
    ->in('Feature');

// Testy w przeglądarce sprawdzają prawdziwy wygląd, więc wymagają `npm run build`.
pest()->extend(TestCase::class)->use(RefreshDatabase::class)->in('Browser');
