<?php

declare(strict_types=1);

namespace App\Filament\Resources\FaqItems;

use App\Enums\FaqGroup;
use App\Enums\FaqLink;
use App\Enums\PublicationStatus;
use App\Filament\Forms\VariableFields;
use App\Filament\Resources\FaqItems\Pages\ManageFaqItems;
use App\Models\FaqItem;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FaqItemResource extends Resource
{
    protected static ?string $model = FaqItem::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedQuestionMarkCircle;

    protected static ?string $modelLabel = 'pytanie';

    protected static ?string $pluralModelLabel = 'pytania';

    protected static ?string $navigationLabel = 'FAQ';

    protected static ?string $recordTitleAttribute = 'question';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                VariableFields::plain('question')->label('Pytanie')->required()->maxLength(160)->columnSpanFull(),
                VariableFields::editor('answer')
                    ->label('Odpowiedź')
                    ->toolbarButtons([['bold', 'bulletList', 'orderedList']])
                    ->helperText('Akapit ze zmienną bez wartości nie pokaże się na stronie. Gdy nie zostanie żaden, zniknie całe pytanie.')
                    ->required()
                    ->columnSpanFull(),
                Select::make('group')
                    ->label('Grupa')
                    ->options(FaqGroup::class)
                    ->default(fn (ManageFaqItems $livewire): ?string => $livewire->activeTab)
                    ->selectablePlaceholder(false)
                    ->required(),
                Select::make('link')
                    ->label('Link pod odpowiedzią')
                    ->options(FaqLink::class)
                    ->placeholder('Bez linku'),
                Select::make('status')
                    ->label('Status')
                    ->options(PublicationStatus::class)
                    ->default(PublicationStatus::Draft)
                    ->helperText('Szkic widzisz tylko w panelu.')
                    ->selectablePlaceholder(false)
                    ->required(),
                VariableFields::list()->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('question')->label('Pytanie')->wrap()->searchable(),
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
            'index' => ManageFaqItems::route('/'),
        ];
    }
}
