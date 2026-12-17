<?php

declare(strict_types=1);

namespace App\Filament\Forms;

use App\Rules\KnownVariables;
use App\View\ContentVariables;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;

/**
 * Pola treści, w której liczby są zmiennymi, oraz lista tych zmiennych.
 */
class VariableFields
{
    public static function list(): Section
    {
        return Section::make('Zmienne')
            ->description('Zamiast liczby wpisz w polu z tekstem zmienną. Wartości zmienisz w cenniku, „Warunkach najmu” i „Danych firmy”. Zdanie ze zmienną bez wartości nie pokaże się na stronie.')
            ->collapsed()
            ->components([
                TextEntry::make('variables')
                    ->hiddenLabel()
                    ->state(fn (): array => collect(ContentVariables::current()->values)
                        ->map(fn (?string $value, string $name): string => "{{$name}} – ".($value ?? 'brak wartości'))
                        ->values()->all())
                    ->listWithLineBreaks(),
            ]);
    }

    /** Krótkie pole bez zmiennych: tytuł nie może zniknąć tylko dlatego, że brakuje wartości. */
    public static function plain(string $name): TextInput
    {
        return TextInput::make($name)
            ->trim()
            ->rule('not_regex:/[{}]/')
            ->validationMessages(['not_regex' => 'W tym polu zmienne nie działają. Wpisz zwykły tekst.']);
    }

    public static function editor(string $name): HtmlEditor
    {
        return HtmlEditor::make($name)
            ->helperText('Akapit ze zmienną bez wartości nie pokaże się na stronie.')
            ->maxLength(5000)
            ->rule(new KnownVariables);
    }
}
