<?php

declare(strict_types=1);

namespace App\Filament\Resources\Inquiries;

use App\Actions\ResendInquiry;
use App\Enums\InquiryStatus;
use App\Filament\Resources\Inquiries\Pages\ListInquiries;
use App\Filament\Resources\Inquiries\Pages\ViewInquiry;
use App\Models\Inquiry;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

/**
 * Podgląd zapytań, tylko do odczytu, ze stanem wysyłki do Vanyard.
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
                    TextEntry::make('anonymized_at')->label('Dane osobowe')->state(fn (Inquiry $record): string => "Usunięte {$record->anonymized_at?->timezone(self::TIMEZONE)->format('d.m.Y')}, 90 dni po przyjęciu zapytania.")
                        ->columnSpanFull()->visible(fn (Inquiry $record): bool => $record->anonymized_at !== null),
                    TextEntry::make('name')->label('Imię i nazwisko')->placeholder('brak')->columnSpanFull(),
                    TextEntry::make('email')->label('E-mail')->placeholder('brak')->copyable(),
                    TextEntry::make('phone')->label('Telefon')->placeholder('brak')->copyable(),
                ]),
                Section::make('Skąd przyszło')->columns(2)->components([
                    TextEntry::make('created_at')->label('Przyjęte')->dateTime('d.m.Y H:i')->timezone(self::TIMEZONE),
                    TextEntry::make('source')->label('Formularz'),
                    TextEntry::make('landing_page')->label('Pierwsza strona')->placeholder('brak'),
                    TextEntry::make('utm')->label('Kampania')->state(fn (Inquiry $record): string => $record->campaign())->placeholder('brak'),
                    TextEntry::make('external_ref')->label('Numer zgłoszenia')->copyable()->columnSpanFull(),
                    TextEntry::make('corrected_ref')->label('Poprawia zapytanie')->copyable()->columnSpanFull()->visible(fn (Inquiry $record): bool => $record->corrected_ref !== null),
                ]),
                Section::make('Wysyłka do Vanyard')->columns(2)->components([
                    TextEntry::make('vanyard_status')->label('Stan')->badge(),
                    TextEntry::make('is_test')->label('Rodzaj')->placeholder('brak')
                        ->state(fn (Inquiry $record): ?string => $record->vanyard_attempted_at === null ? null : ($record->is_test ? 'Test' : 'Prawdziwe')),
                    TextEntry::make('vanyard_attempts')->label('Próby'),
                    TextEntry::make('vanyard_attempted_at')->label('Ostatnia próba')->dateTime('d.m.Y H:i')->timezone(self::TIMEZONE)->placeholder('brak'),
                    TextEntry::make('vanyard_code')->label('Ostatni kod')->placeholder('brak'),
                    TextEntry::make('vanyard_id')->label('Identyfikator w Vanyard')->placeholder('brak')->copyable(),
                    TextEntry::make('vanyard_message')->label('Komunikat techniczny')->placeholder('brak')->columnSpanFull(),
                    TextEntry::make('vanyard_payload')->label('Treść wysyłki')->placeholder('brak')->extraAttributes(['style' => 'overflow-wrap: anywhere'])->columnSpanFull(),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')->label('Przyjęte')->dateTime('d.m.Y H:i')->timezone(self::TIMEZONE),
                TextColumn::make('name')->label('Klient')->placeholder('Dane usunięte')->searchable()->wrap(),
                TextColumn::make('camper_name')->label('Kamper')->state(fn (Inquiry $record): string => $record->camperLabel()),
                TextColumn::make('pickup_date')->label('Termin')->state(fn (Inquiry $record): string => $record->term())->wrap(),
                TextColumn::make('people')->label('Osoby'),
                TextColumn::make('vanyard_status')->label('Wysyłka')->badge(),
            ])
            ->filters([
                SelectFilter::make('vanyard_status')->label('Wysyłka')->options(InquiryStatus::class),
                // Te same zapytania, które liczy menu.
                Filter::make('undelivered')->label('Do wysłania ponownie')->query(fn (Builder $query): Builder => $query->whereIn('id', Inquiry::query()->undelivered()->select('id'))),
            ])
            ->defaultSort('id', 'desc')
            ->recordActions([
                ViewAction::make(),
                self::resendAction(),
            ]);
    }

    public static function resendAction(): Action
    {
        return Action::make('resend')
            ->label('Wyślij ponownie')
            ->icon(Heroicon::OutlinedArrowPath)
            ->authorize('resend')
            ->action(function (Inquiry $record, ResendInquiry $resendInquiry): void {
                $queued = $resendInquiry->handle($record);
                $record->refresh();

                ($queued
                    ? Notification::make()->success()->title('Zapytanie czeka na wysłanie. Odśwież stronę za chwilę, żeby zobaczyć wynik.')
                    : Notification::make()->info()->title('Stan zapytania właśnie się zmienił. Nie trzeba go wysyłać.')
                )->send();
            });
    }

    /** Zapytania, które nie dotarły do Vanyard i czekają na obsługę. */
    public static function getNavigationBadge(): ?string
    {
        $failed = Inquiry::query()->undelivered()->count();

        return $failed === 0 ? null : (string) $failed;
    }

    public static function getNavigationBadgeColor(): string
    {
        return 'danger';
    }

    public static function getNavigationBadgeTooltip(): string
    {
        return 'Nie dotarły do Vanyard';
    }

    public static function getPages(): array
    {
        return [
            'index' => ListInquiries::route('/'),
            'view' => ViewInquiry::route('/{record}'),
        ];
    }
}
