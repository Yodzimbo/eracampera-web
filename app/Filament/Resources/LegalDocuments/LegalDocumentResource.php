<?php

declare(strict_types=1);

namespace App\Filament\Resources\LegalDocuments;

use App\Filament\Resources\LegalDocuments\Pages\EditLegalDocument;
use App\Filament\Resources\LegalDocuments\Pages\ListLegalDocuments;
use App\Filament\Resources\LegalDocuments\Schemas\LegalDocumentForm;
use App\Models\LegalDocument;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

/**
 * Dokumenty prawne ze statusem. Klient widzi tylko zatwierdzone.
 */
class LegalDocumentResource extends Resource
{
    protected static ?string $model = LegalDocument::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedScale;

    protected static ?string $modelLabel = 'dokument';

    protected static ?string $pluralModelLabel = 'dokumenty prawne';

    protected static ?string $navigationLabel = 'Dokumenty prawne';

    public static function form(Schema $schema): Schema
    {
        return LegalDocumentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('key')->label('Dokument'),
                TextColumn::make('status')->label('Status')->badge(),
                TextColumn::make('effective_from')->label('Obowiązuje od')->date('d.m.Y')->placeholder('brak'),
                TextColumn::make('reviewed_at')->label('Sprawdzony przez prawnika')->date('d.m.Y')->placeholder('brak'),
            ])
            ->defaultSort('id')
            ->paginated(false)
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLegalDocuments::route('/'),
            'edit' => EditLegalDocument::route('/{record}/edit'),
        ];
    }
}
