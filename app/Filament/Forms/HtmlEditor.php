<?php

declare(strict_types=1);

namespace App\Filament\Forms;

use Filament\Forms\Components\RichEditor;

/**
 * Edytor tekstu. Pusty oddaje „<p></p>”, a puste pole ma być puste także w bazie.
 */
class HtmlEditor extends RichEditor
{
    protected function setUp(): void
    {
        parent::setUp();

        $this
            ->toolbarButtons([['bold']])
            ->dehydrateStateUsing(fn (?string $state): ?string => blank(strip_tags((string) $state)) ? null : $state);
    }
}
