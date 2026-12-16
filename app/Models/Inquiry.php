<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\InquirySource;
use Carbon\CarbonImmutable;
use Database\Factories\InquiryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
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
 * @property string $name
 * @property ?string $email
 * @property ?string $phone
 * @property ?string $message
 * @property CarbonImmutable $consented_at
 * @property ?CarbonImmutable $confirmed_at kiedy klient zobaczył potwierdzenie; od tej chwili zapytania nie zmienia kolejna wysyłka
 * @property ?string $landing_page
 * @property array<string, string> $utm
 * @property CarbonImmutable $created_at
 */
#[Fillable([
    'external_ref', 'source', 'camper_name', 'camper_class', 'pickup_date', 'return_date', 'flexible_days', 'people',
    'name', 'email', 'phone', 'message', 'consented_at', 'confirmed_at', 'landing_page', 'utm',
])]
class Inquiry extends Model
{
    /** @use HasFactory<InquiryFactory> */
    use HasFactory;

    /**
     * Numer dla wysyłki z formularza. Gdy klient widział już potwierdzenie (np. wysyła z powielonej karty),
     * to nowe zapytanie. Następny numer wynika z poprzedniego, więc ponowiona wysyłka dostaje ten sam.
     */
    public static function openRef(string $externalRef): string
    {
        while (self::query()->where('external_ref', $externalRef)->whereNotNull('confirmed_at')->exists()) {
            $externalRef = Uuid::uuid5($externalRef, 'next')->toString();
        }

        return $externalRef;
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
            'created_at' => 'immutable_datetime',
        ];
    }
}
