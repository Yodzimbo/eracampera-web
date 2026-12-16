<?php

declare(strict_types=1);

namespace App\Filament\Resources\Inquiries;

use App\Filament\Resources\Inquiries\Pages\ListInquiries;
use App\Filament\Resources\Inquiries\Pages\ViewInquiry;
use App\Models\Inquiry;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

/**
 * Podgląd zapytań, tylko do odczytu.
 */
class InquiryResource extends Resource
{
    private const string TIMEZONE = 'Europe/Warsaw';

    protected static ?string $model = Inquiry::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    protected static ?int $navigationSort = -1;

    protected static ?string $modelLabel = 'zapytanie';

    protected static ?string $pluralModelLabel = 'zapytania';

    protected static ?string $navigationLabel = 'Zapytania';

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Zapytanie')->columns(2)->components([
                    TextEntry::make('camper_name')->label('Kamper')->state(fn (Inquiry $record): string => $record->camperLabel()),
                    TextEntry::make('people')->label('Osoby'),
                    TextEntry::make('pickup_date')->label('Termin')->state(fn (Inquiry $record): string => $record->term())->columnSpanFull(),
                    // Tekst od klienta: wyświetlamy dosłownie, z podziałem na wiersze.
                    TextEntry::make('message')->label('Wiadomość')->placeholder('brak')->extraAttributes(['style' => 'white-space: pre-line'])->columnSpanFull(),
                ]),
                Section::make('Kontakt')->columns(2)->components([
                    TextEntry::make('name')->label('Imię i nazwisko')->columnSpanFull(),
                    TextEntry::make('email')->label('E-mail')->placeholder('brak')->copyable(),
                    TextEntry::make('phone')->label('Telefon')->placeholder('brak')->copyable(),
                ]),
                Section::make('Skąd przyszło')->columns(2)->components([
                    TextEntry::make('created_at')->label('Przyjęte')->dateTime('d.m.Y H:i')->timezone(self::TIMEZONE),
                    TextEntry::make('source')->label('Formularz'),
                    TextEntry::make('landing_page')->label('Pierwsza strona')->placeholder('brak'),
                    TextEntry::make('utm')->label('Kampania')->state(fn (Inquiry $record): string => $record->campaign())->placeholder('brak'),
                    TextEntry::make('external_ref')->label('Numer zgłoszenia')->copyable()->columnSpanFull(),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')->label('Przyjęte')->dateTime('d.m.Y H:i')->timezone(self::TIMEZONE),
                TextColumn::make('name')->label('Klient')->searchable()->wrap(),
                TextColumn::make('camper_name')->label('Kamper')->state(fn (Inquiry $record): string => $record->camperLabel()),
                TextColumn::make('pickup_date')->label('Termin')->state(fn (Inquiry $record): string => $record->term())->wrap(),
                TextColumn::make('people')->label('Osoby'),
            ])
            ->defaultSort('id', 'desc')
            ->recordActions([
                ViewAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListInquiries::route('/'),
            'view' => ViewInquiry::route('/{record}'),
        ];
    }
}
