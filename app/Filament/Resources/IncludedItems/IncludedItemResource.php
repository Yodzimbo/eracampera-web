<?php

declare(strict_types=1);

namespace App\Filament\Resources\IncludedItems;

use App\Filament\Resources\IncludedItems\Pages\ManageIncludedItems;
use App\Models\IncludedItem;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class IncludedItemResource extends Resource
{
    protected static ?string $model = IncludedItem::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCheckCircle;

    protected static ?string $modelLabel = 'pozycja';

    protected static ?string $pluralModelLabel = 'w cenie najmu';

    protected static ?string $navigationLabel = 'W cenie najmu';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                TextInput::make('name')
                    ->label('Nazwa')
                    ->placeholder('Stolik i krzesła kempingowe')
                    ->helperText('Widoczna w cenniku, w części „W cenie najmu”.')
                    ->trim()
                    ->required()
                    ->maxLength(120)
                    ->unique(ignoreRecord: true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nazwa')->wrap(),
            ])
            ->defaultSort('position')
            ->reorderable('position')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageIncludedItems::route('/'),
        ];
    }
}
