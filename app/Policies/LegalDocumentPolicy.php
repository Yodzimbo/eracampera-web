<?php

declare(strict_types=1);

namespace App\Policies;

/**
 * Obsługa zmienia treść i status dokumentów. Lista jest stała, bo prowadzą do nich linki na stronie.
 */
class LegalDocumentPolicy extends FixedListPolicy {}
