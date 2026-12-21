<?php

declare(strict_types=1);

namespace App\Models;

use App\Data\InquiryData;
use App\Enums\InquirySource;
use App\Enums\InquiryStatus;
use Carbon\CarbonImmutable;
use Database\Factories\InquiryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Ramsey\Uuid\Uuid;

/**
 * Zapytanie klienta o wolny termin. Zawiera dane osobowe: nie wpisujemy ich do logów.
 *
 * @property int $id
 * @property string $external_ref numer zgłoszenia, ten sam przy każdej próbie wysyłki
 * @property InquirySource $source
 * @property ?string $camper_name null znaczy „Bez znaczenia”
 * @property ?string $camper_class klucz klasy w Vanyard z chwili wysłania
 * @property CarbonImmutable $pickup_date
 * @property CarbonImmutable $return_date
 * @property int $flexible_days o tyle dni klient może przesunąć termin
 * @property int $people
 * @property ?string $name null tylko po usunięciu danych osobowych
 * @property ?string $email
 * @property ?string $phone
 * @property ?string $message
 * @property CarbonImmutable $consented_at
 * @property ?CarbonImmutable $confirmed_at kiedy klient zobaczył potwierdzenie; od tej chwili zapytania nie zmienia kolejna wysyłka
 * @property ?string $landing_page
 * @property array<string, string> $utm
 * @property InquiryStatus $vanyard_status
 * @property int $vanyard_attempts
 * @property ?CarbonImmutable $vanyard_attempted_at
 * @property ?int $vanyard_code kod ostatniej odpowiedzi
 * @property ?string $vanyard_message komunikat techniczny dla obsługi
 * @property ?string $vanyard_id
 * @property ?string $vanyard_payload treść ostatniej wysyłki, z danymi osobowymi; null, dopóki żadna się nie zaczęła
 * @property bool $is_test
 * @property ?string $corrected_ref numer wysłanego już zapytania, które to poprawia
 * @property ?CarbonImmutable $mails_started_at kiedy ruszył pierwszy mail o tym zapytaniu
 * @property ?CarbonImmutable $anonymized_at kiedy usunięto dane osobowe
 * @property CarbonImmutable $created_at
 * @property CarbonImmutable $updated_at
 */
#[Fillable([
    'external_ref', 'source', 'camper_name', 'camper_class', 'pickup_date', 'return_date', 'flexible_days', 'people',
    'name', 'email', 'phone', 'message', 'consented_at', 'confirmed_at', 'landing_page', 'utm',
    'vanyard_status', 'vanyard_attempts', 'vanyard_attempted_at', 'vanyard_code', 'vanyard_message', 'vanyard_id', 'vanyard_payload',
    'is_test', 'corrected_ref', 'mails_started_at', 'anonymized_at',
])]
class Inquiry extends Model
{
    /** @use HasFactory<InquiryFactory> */
    use HasFactory;

    private const int STUCK_AFTER_DAYS = 2;

    /** Po tylu dniach od przyjęcia z zapytania znikają dane osobowe (R06, srv-10). */
    public const int PERSONAL_DATA_KEEP_DAYS = 90;

    /** Zapas na przebieg anonimizacji o 3:00: dopiero po nim brak przebiegu jest błędem. */
    public const int ANONYMIZATION_GRACE_DAYS = 1;

    /** Numer, pod którym zapisze się wysyłka z formularza. */
    public static function openRef(InquiryData $data): string
    {
        $externalRef = $data->externalRef;

        while (($inquiry = self::query()->where('external_ref', $externalRef)->first())?->isClosedFor($data)) {
            $externalRef = $inquiry->nextRef();
        }

        return $externalRef;
    }

    /**
     * Czy ta wysyłka to już następne zapytanie. Tak jest, gdy klient widział potwierdzenie (np. wysyła z powielonej karty),
     * gdy poprawił dane, które zaczęły już iść do Vanyard albo mailem, i gdy taka poprawka już istnieje.
     */
    public function isClosedFor(InquiryData $data): bool
    {
        return $this->confirmed_at !== null
            || ($this->isLocked() && (clone $this)->fill($data->details())->isDirty())
            || self::query()->where('external_ref', $this->nextRef())->exists();
    }

    /** Czy dane wyszły już do Vanyard albo mailem, albo zostały usunięte. Takiego zapytania nie zmieniamy. */
    public function isLocked(): bool
    {
        return $this->vanyard_payload !== null || $this->mails_started_at !== null || $this->anonymized_at !== null;
    }

    /** Następny numer wynika z poprzedniego, więc ponowiona wysyłka dostaje ten sam. */
    public function nextRef(): string
    {
        return Uuid::uuid5($this->external_ref, 'next')->toString();
    }

    /**
     * Zapytania, którymi musi się zająć obsługa: z błędem albo bez żadnej zmiany od dwóch dób. Najdłuższa przerwa między
     * próbami to doba, więc coś tu utknęło. Gdy stała cała kolejka, dawne zadanie jeszcze czeka, ale drugie nie szkodzi:
     * zadanie pomija dostarczone zapytanie, a numer zgłoszenia jest ten sam. Po usunięciu danych nie ma już czego wysłać. Ten sam warunek ma needsResend().
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function undelivered(Builder $query): void
    {
        $query->whereNull('anonymized_at')->where(fn (Builder $query) => $query
            ->where('vanyard_status', InquiryStatus::Failed)
            ->orWhere(fn (Builder $query) => $query
                ->whereIn('vanyard_status', [InquiryStatus::Pending, InquiryStatus::Retrying])
                ->where('updated_at', '<', now()->subDays(self::STUCK_AFTER_DAYS))));
    }

    /**
     * Zapytania, z których dane osobowe powinny już zniknąć, a nadal są (T-10): znak, że harmonogram nie działa.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function overdueForAnonymization(Builder $query): void
    {
        $query->whereNull('anonymized_at')
            ->where('created_at', '<=', now()->subDays(self::PERSONAL_DATA_KEEP_DAYS + self::ANONYMIZATION_GRACE_DAYS));
    }

    public function needsResend(): bool
    {
        return $this->anonymized_at === null && ($this->vanyard_status === InquiryStatus::Failed
            || (! $this->vanyard_status->isDelivered() && $this->updated_at->lt(now()->subDays(self::STUCK_AFTER_DAYS))));
    }

    public function days(): int
    {
        return (int) $this->pickup_date->diffInDays($this->return_date);
    }

    /** „10.07.2027 – 17.07.2027 · 7 dób · termin elastyczny ±3 dni” */
    public function term(): string
    {
        return implode(' · ', array_filter([
            "{$this->pickup_date->format('d.m.Y')} – {$this->return_date->format('d.m.Y')}",
            trans_choice('units.days', $this->days()),
            $this->flexible_days === 0 ? null : __('inquiry.flexible_term', ['days' => trans_choice('units.calendar_days', $this->flexible_days)]),
        ]));
    }

    /** „google / cpc / lato-2027” */
    public function campaign(): string
    {
        return implode(' / ', array_filter([$this->utm['source'] ?? null, $this->utm['medium'] ?? null, $this->utm['campaign'] ?? null]));
    }

    public function camperLabel(): string
    {
        return $this->camper_name ?? __('inquiry.any_camper');
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'source' => InquirySource::class,
            'pickup_date' => 'immutable_date',
            'return_date' => 'immutable_date',
            'flexible_days' => 'integer',
            'people' => 'integer',
            'consented_at' => 'immutable_datetime',
            'confirmed_at' => 'immutable_datetime',
            'utm' => 'array',
            'vanyard_status' => InquiryStatus::class,
            'vanyard_attempts' => 'integer',
            'vanyard_attempted_at' => 'immutable_datetime',
            'vanyard_code' => 'integer',
            'is_test' => 'boolean',
            'mails_started_at' => 'immutable_datetime',
            'anonymized_at' => 'immutable_datetime',
            'created_at' => 'immutable_datetime',
            'updated_at' => 'immutable_datetime',
        ];
    }
}
