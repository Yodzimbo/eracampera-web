<?php

declare(strict_types=1);

namespace App\Filament\Resources\Campers;

use App\Filament\Resources\Campers\Pages\CreateCamper;
use App\Filament\Resources\Campers\Pages\EditCamper;
use App\Filament\Resources\Campers\Pages\ListCampers;
use App\Filament\Resources\Campers\Schemas\CamperForm;
use App\Filament\Resources\Campers\Tables\CampersTable;
use App\Models\Camper;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CamperResource extends Resource
{
    protected static ?string $model = Camper::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTruck;

    protected static ?string $modelLabel = 'kamper';

    protected static ?string $pluralModelLabel = 'kampery';

    protected static ?string $navigationLabel = 'Kampery';

    protected static ?string $recordTitleAttribute = 'model_name';

    public static function form(Schema $schema): Schema
    {
        return CamperForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CampersTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCampers::route('/'),
            'create' => CreateCamper::route('/create'),
            'edit' => EditCamper::route('/{record}/edit'),
        ];
    }
}
