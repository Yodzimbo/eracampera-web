<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use App\Data\InquiryData;
use App\Enums\InquirySource;
use App\Models\Camper;
use Carbon\CarbonImmutable;
use Closure;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Form;

/**
 * Pola i reguły zapytania, wspólne dla wszystkich formularzy na stronie. Wartości są takie, jak wpisał je klient.
 */
class InquiryFields extends Form
{
    /** Adres kampera albo pusty tekst, gdy klientowi jest wszystko jedno. */
    public string $camper;

    public string $pickup_date;

    public string $return_date;

    public string $flexible_days;

    public string $people;

    public string $name;

    public string $email;

    public string $phone;

    public string $message;

    public bool $consent;

    /**
     * Wartości początkowe pól. Stoją tutaj, a nie przy deklaracjach, bo linii deklaracji test mutacyjny nie łączy z żadnym
     * testem (#98, #148). Wywołuje je `InquiryForm::mount()`.
     */
    public function setInitialValues(): void
    {
        $this->camper = '';
        $this->pickup_date = '';
        $this->return_date = '';
        $this->flexible_days = '0';
        $this->people = '2';
        $this->name = '';
        $this->email = '';
        $this->phone = '';
        $this->message = '';
        $this->consent = false;
    }

    /**
     * Dni, o które klient może przesunąć termin.
     *
     * @return list<int>
     */
    public static function flexibleDays(): array
    {
        return [0, 1, 3, 7];
    }

    /** @return array<int, string> liczba dni => opis na liście, np. „±3 dni” */
    public static function flexibleDaysOptions(): array
    {
        $options = [];

        foreach (self::flexibleDays() as $days) {
            $options[$days] = $days === 0 ? (string) __('inquiry.not_flexible') : '±'.trans_choice('units.calendar_days', $days);
        }

        return $options;
    }

    /** Termin liczymy w czasie polskim, także gdy serwer ma już inny dzień. */
    public static function today(): string
    {
        return CarbonImmutable::now('Europe/Warsaw')->toDateString();
    }

    /**
     * Reguły dat. Użyje ich też szybki formularz na stronie głównej (#11).
     *
     * @return array<string, list<string>>
     */
    public static function dateRules(string $pickupDate): array
    {
        return [
            'pickup_date' => ['bail', 'required', 'date_format:Y-m-d', 'after_or_equal:'.self::today()],
            'return_date' => ['bail', 'required', 'date_format:Y-m-d', ...($pickupDate === '' ? [] : ['after:pickup_date'])],
        ];
    }

    /**
     * Wszystkie błędy, w kolejności pól. Brak e-maila i telefonu to jeden błąd „contact”.
     *
     * Bez `bail` i `nullable`: z każdego pola bierzemy tylko pierwszy komunikat, a pustego tekstu reguły inne niż
     * `required` i `accepted` nie sprawdzają, więc pusty wybór kampera też przechodzi.
     *
     * @param  Collection<int, Camper>  $campers
     * @return array<string, string> pole => komunikat
     */
    public function problems(Collection $campers): array
    {
        $values = $this->cleaned();
        $values['contact'] = $values['email'] !== '' ? $values['email'] : $values['phone'];

        $messages = Validator::make($values, [
            'camper' => [Rule::in($campers->pluck('slug'))],
            ...self::dateRules($values['pickup_date']),
            'flexible_days' => ['required', Rule::in(self::flexibleDays())],
            'people' => ['required', Rule::in(self::peopleOptions($campers))],
            'name' => ['required', 'regex:/\p{L}.*\p{L}/u', 'max:200'],
            'contact' => ['required'],
            'email' => ['max:255', 'email', 'regex:/^[^\s@"()<>\[\]]+@[^\s@"()<>\[\]]+\.[^\s@"()<>\[\]]{2,}$/'],
            'phone' => ['max:40', $this->phoneRule(...)],
            'message' => ['max:5000'],
            'consent' => ['accepted'],
        ], __('inquiry.errors'))->errors();

        return array_map(fn (array $fieldMessages): string => $fieldMessages[0], $messages->toArray());
    }

    /**
     * @param  Collection<int, Camper>  $campers
     * @return list<int> od 1 do liczby miejsc w największym kamperze
     */
    public static function peopleOptions(Collection $campers): array
    {
        return range(1, max(2, $campers->max('seats')));
    }

    /** @param  Collection<int, Camper>  $campers */
    public function selectedCamper(Collection $campers): ?Camper
    {
        return $campers->firstWhere('slug', $this->cleaned()['camper']);
    }

    /**
     * @param  array<string, string>  $utm
     */
    public function toData(string $externalRef, InquirySource $source, ?Camper $camper, ?string $landingPage, array $utm): InquiryData
    {
        $values = $this->cleaned();

        return new InquiryData(
            externalRef: $externalRef,
            source: $source,
            camper: $camper,
            pickupDate: $values['pickup_date'],
            returnDate: $values['return_date'],
            flexibleDays: (int) $values['flexible_days'],
            people: (int) $values['people'],
            name: $values['name'],
            email: $values['email'] ?: null,
            phone: $values['phone'] ?: null,
            message: $values['message'] ?: null,
            landingPage: $landingPage,
            utm: $utm,
        );
    }

    /**
     * Wartości bez odstępów na końcach i bez znaków sterujących, których baza nie przyjmie.
     *
     * @return array<string, mixed>
     */
    private function cleaned(): array
    {
        $values = array_map(fn (mixed $value): mixed => is_string($value)
            ? Str::trim(preg_replace('/[\x00-\x08\x0B-\x1F\x7F]/', '', $value))
            : $value, $this->all());

        // Numer i adres wklejone ze strony mają czasem niewidoczne znaki, twarde spacje i półpauzy.
        $values['email'] = preg_replace('/\p{Cf}/u', '', $values['email']);
        $values['phone'] = preg_replace(['/\p{Cf}/u', '/\p{Z}/u', '/\p{Pd}/u'], ['', ' ', '-'], $values['phone']);

        return $values;
    }

    /** 9 cyfr, także z +48, albo numer zagraniczny z „+” lub „00” (D81). */
    private function phoneRule(string $attribute, string $value, Closure $fail): void
    {
        $digits = preg_replace('/[\s().\/-]/', '', $value);
        $polish = preg_match('/^(\+48|0048|48)?\d{9}$/', $digits) === 1;
        $foreign = preg_match('/^(\+|00)(?!48)[1-9]\d{7,14}$/', $digits) === 1;

        if (! $polish && ! $foreign) {
            $fail(__('inquiry.errors.phone'));
        }
    }
}
