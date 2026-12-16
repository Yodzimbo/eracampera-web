<?php

declare(strict_types=1);

namespace App\Filament\Resources\Campers\Tables;

use App\Models\Camper;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CampersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('main_photo.path')->label('Zdjęcie')->disk(Camper::PHOTO_DISK)->imageHeight(48),
                TextColumn::make('name')->label('Kamper'),
                TextColumn::make('body_type')->label('Typ zabudowy'),
                TextColumn::make('units_count')->label('Liczba aut'),
                TextColumn::make('status')->label('Status')->badge(),
            ])
            ->defaultSort('position')
            ->reorderable('position')
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
