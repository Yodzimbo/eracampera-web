<?php

declare(strict_types=1);

namespace App\View;

use Illuminate\Support\HtmlString;

/**
 * HTML z edytora w panelu, bezpieczny dla strony. Edytor przyjmuje wklejone nagłówki i linki,
 * choć nie ma ich na pasku; z nich zostaje sam tekst.
 */
class EditorHtml
{
    public static function clean(?string $html): HtmlString
    {
        return new HtmlString(strip_tags((string) str($html)->sanitizeHtml(), ['p', 'br', 'strong', 'ul', 'ol', 'li']));
    }
}
