<?php

declare(strict_types=1);

namespace App\Filament\Resources\Seasons\Tables;

use App\Models\Season;
use App\View\Components\Price;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SeasonsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nazwa'),
                TextColumn::make('periods')->label('Terminy')->state(fn (Season $record): string => $record->dates())->wrap(),
                TextColumn::make('price_per_day_grosze')
                    ->label('Cena za dobę')
                    ->formatStateUsing(fn (int $state): string => Price::format($state)),
                TextColumn::make('min_days')->label('Minimum dób'),
            ])
            ->defaultSort('position')
            ->reorderable('position')
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
