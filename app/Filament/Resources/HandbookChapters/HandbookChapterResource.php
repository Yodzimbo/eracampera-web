<?php

declare(strict_types=1);

namespace App\Filament\Resources\HandbookChapters;

use App\Enums\HandbookBlockType;
use App\Enums\PublicationStatus;
use App\Filament\Forms\VariableFields;
use App\Filament\Resources\HandbookChapters\Pages\CreateHandbookChapter;
use App\Filament\Resources\HandbookChapters\Pages\EditHandbookChapter;
use App\Filament\Resources\HandbookChapters\Pages\ListHandbookChapters;
use App\Models\HandbookChapter;
use App\Rules\KnownVariables;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class HandbookChapterResource extends Resource
{
    protected static ?string $model = HandbookChapter::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static ?string $modelLabel = 'rozdział';

    protected static ?string $pluralModelLabel = 'rozdziały';

    protected static ?string $navigationLabel = 'Księga Pokładowa';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                VariableFields::list(),
                Section::make('Rozdział')->columns(2)->components([
                    VariableFields::plain('title')->label('Tytuł')->required()->maxLength(80),
                    VariableFields::plain('short_title')->label('Nazwa w spisie')->required()->maxLength(40)
                        ->helperText('Krótka, np. „Markiza”. Adres rozdziału powstaje z niej raz i potem się nie zmienia.'),
                    Select::make('status')
                        ->label('Status')
                        ->options(PublicationStatus::class)
                        ->default(PublicationStatus::Draft)
                        ->helperText('Szkic widzisz tylko w panelu. Rozdział bez treści też nie pokaże się na stronie.')
                        ->selectablePlaceholder(false)
                        ->required(),
                ]),
                Section::make('Treść')->components([
                    Repeater::make('blocks')
                        ->label('Fragmenty')
                        ->addActionLabel('Dodaj fragment')
                        ->defaultItems(0)
                        ->maxItems(20)
                        ->schema([
                            Select::make('type')
                                ->label('Rodzaj')
                                ->options(HandbookBlockType::class)
                                ->default(HandbookBlockType::Text)
                                ->helperText('Numer telefonu awaryjnego zmienisz w „Danych firmy”.')
                                ->selectablePlaceholder(false)
                                ->required(),
                            VariableFields::plain('title')->label('Tytuł')->required()->maxLength(80)
                                ->helperText('Bez dwukropka na końcu, strona doda go sama.'),
                            Textarea::make('text')
                                ->label('Tekst')
                                ->rows(4)
                                ->trim()
                                ->required()
                                ->maxLength(1000)
                                ->rule(new KnownVariables)
                                ->helperText('Zdanie ze zmienną wpisz w osobnym wierszu. Na stronie wiersze połączą się w jeden akapit.')
                                ->columnSpanFull(),
                        ])
                        ->columns(2),
                    TagsInput::make('checklist')
                        ->label('Lista do odhaczenia')
                        ->placeholder('Dodaj')
                        ->helperText('Każdą pozycję zatwierdź klawiszem Enter. Na stronie lista jest pod fragmentami.')
                        ->trim()
                        ->reorderable()
                        ->nestedRecursiveRules(['string', 'max:200', new KnownVariables]),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Tytuł')->wrap(),
                TextColumn::make('anchor')->label('Adres')->formatStateUsing(fn (string $state): string => "#{$state}"),
                TextColumn::make('status')->label('Status')->badge(),
            ])
            ->defaultSort('position')
            ->reorderable('position')
            ->recordActions([
                EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHandbookChapters::route('/'),
            'create' => CreateHandbookChapter::route('/create'),
            'edit' => EditHandbookChapter::route('/{record}/edit'),
        ];
    }
}
