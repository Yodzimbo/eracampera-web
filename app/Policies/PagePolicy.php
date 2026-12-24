<?php

declare(strict_types=1);

namespace App\Policies;

/**
 * Obsługa zmienia treść stron. Samych stron nikt nie dodaje ani nie usuwa: układ każdej jest w kodzie.
 */
class PagePolicy extends FixedListPolicy {}
