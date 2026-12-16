<?php

declare(strict_types=1);

namespace App\Filament\Resources\Addons;

use App\Enums\PublicationStatus;
use App\Filament\Forms\MoneyInput;
use App\Filament\Resources\Addons\Pages\ManageAddons;
use App\Models\Addon;
use App\View\Components\Price;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AddonResource extends Resource
{
    protected static ?string $model = Addon::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPlusCircle;

    protected static ?string $modelLabel = 'dodatek';

    protected static ?string $pluralModelLabel = 'dodatki';

    protected static ?string $navigationLabel = 'Dodatki płatne';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nazwa')
                    ->placeholder('Pościel i ręczniki')
                    ->helperText('Widoczna w cenniku i na karcie kampera.')
                    ->trim()
                    ->required()
                    ->maxLength(120)
                    ->unique(ignoreRecord: true)
                    ->columnSpanFull(),
                TextInput::make('description')->label('Opis')->required()->maxLength(255)->columnSpanFull(),
                MoneyInput::make('price_grosze')->label('Cena')->minValue(1)->helperText('Brutto. Pustej ceny klient nie zobaczy.'),
                TextInput::make('unit')->label('Jednostka')->placeholder('za komplet')->maxLength(60),
                Select::make('status')
                    ->label('Status')
                    ->options(PublicationStatus::class)
                    ->default(PublicationStatus::Draft)
                    ->helperText('Szkic widzisz tylko w panelu.')
                    ->selectablePlaceholder(false)
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nazwa')->wrap(),
                TextColumn::make('price_grosze')
                    ->label('Cena')
                    ->formatStateUsing(fn (int $state): string => Price::format($state))
                    ->placeholder('nie ustalona'),
                TextColumn::make('unit')->label('Jednostka'),
                TextColumn::make('status')->label('Status')->badge(),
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
            'index' => ManageAddons::route('/'),
        ];
    }
}
