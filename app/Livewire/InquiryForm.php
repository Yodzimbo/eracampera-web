<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Actions\SubmitInquiry;
use App\Data\InquiryData;
use App\Enums\InquirySource;
use App\Enums\LegalDocumentKey;
use App\Http\Middleware\RememberCampaign;
use App\Livewire\Forms\InquiryFields;
use App\Models\Camper;
use App\Models\CompanySettings;
use App\Models\Inquiry;
use App\Models\Season;
use App\View\LegalLinks;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Symfony\Component\HttpKernel\Exception\ServiceUnavailableHttpException;
use Throwable;

/**
 * Formularz zapytania o wolny termin, na stronie zapytania (s04) i na karcie kampera (s03). Pola i reguły są w InquiryFields.
 *
 * @property-read Collection<int, Camper> $campers
 */
class InquiryForm extends Component
{
    /** Identyfikator wysłanego zapytania w sesji. Czyta go strona potwierdzenia. */
    public const string SENT_INQUIRY = 'sent_inquiry_id';

    private const int MAX_ATTEMPTS = 5;

    private const int ATTEMPTS_WINDOW = 600;

    public InquiryFields $fields;

    /** Nazwa kampera, z którego karty pyta klient. Null na stronie zapytania, gdzie kamper wybiera się z listy. */
    #[Locked]
    public ?string $camperName = null;

    /** Nadany raz na otwarty formularz, więc dwa kliknięcia tworzą jedno zapytanie. */
    #[Locked]
    public string $externalRef;

    /** Zaszyfrowany numer zgłoszenia. Przeglądarka trzyma go razem z wpisanymi danymi i oddaje przy wysłaniu. */
    #[Locked]
    public string $token;

    /** @var list<string> pola, z których klient już wyszedł */
    #[Locked]
    public array $left = [];

    /** Po pierwszej próbie wysłania pokazujemy wszystkie błędy. */
    #[Locked]
    public bool $attempted = false;

    /** Pole ukryte przed ludźmi. Wypełniają je automaty. */
    public string $website = '';

    #[Locked]
    public bool $blocked = false;

    /** Błąd pola, z którego klient właśnie wyszedł, dla czytnika ekranu. */
    #[Locked]
    public string $announcement = '';

    #[Locked]
    public bool $needsAdvice = false;

    #[Locked]
    public bool $startsAtName = false;

    public function mount(?Camper $camper = null): void
    {
        $this->externalRef = (string) Str::uuid();
        $this->token = Crypt::encryptString($this->externalRef);

        if ($camper !== null) {
            $this->camperName = $camper->name;
            $this->fields->camper = $camper->slug;

            return;
        }

        $this->needsAdvice = request()->query('pomoc') === '1';

        $this->prefill('camper', 'kamper', fn (string $slug): bool => $this->campers->contains('slug', $slug));
        $this->prefill('pickup_date', 'od', fn (string $date): bool => $this->passesDateRules('pickup_date', $date));
        $this->prefill('return_date', 'do', fn (string $date): bool => $this->passesDateRules('return_date', $date));
        $this->prefill('people', 'osoby', fn (string $people): bool => in_array($people, array_map(strval(...), InquiryFields::peopleOptions($this->campers)), true));

        $this->startsAtName = $this->fields->pickup_date !== '' && $this->fields->return_date !== '';
    }

    /** Klient wyszedł z pola albo je poprawił. */
    public function leave(string $field): void
    {
        $this->left = array_values(array_unique([...$this->left, $field]));
        $problems = $this->showProblems();

        $contact = in_array($field, ['email', 'phone'], true) ? $problems['contact'] ?? '' : '';
        $this->announcement = $problems[$field] ?? $contact;
    }

    /** Wybór z listy działa od razu. */
    public function updatedFields(): void
    {
        $this->announcement = '';
        $this->showProblems();
    }

    /**
     * @param  string  $token  numer zgłoszenia z przeglądarki: po odświeżeniu strony to dalej to samo zapytanie
     * @return bool czy zapytanie jest zapisane; przeglądarka blokuje wtedy przycisk aż do zmiany strony
     */
    public function submit(SubmitInquiry $submitInquiry, string $token = ''): bool
    {
        $this->attempted = true;
        $this->blocked = false;

        if ($this->showProblems() !== []) {
            return false;
        }

        $limiterKey = 'inquiry:'.sha1((string) request()->ip());

        $data = $this->fields->toData(
            $this->refFrom($token),
            $this->camperName === null ? InquirySource::InquiryPage : InquirySource::CamperPage,
            $this->camper(),
            session(RememberCampaign::LANDING_PAGE),
            session(RememberCampaign::UTM, []),
        );

        if ($this->website !== '' || (RateLimiter::hit($limiterKey, self::ATTEMPTS_WINDOW) > self::MAX_ATTEMPTS && ! $this->isSaved($data))) {
            $this->blocked = true;

            return false;
        }

        try {
            $inquiry = $submitInquiry->handle($data);
        } catch (Throwable $exception) {
            RateLimiter::decrement($limiterKey, self::ATTEMPTS_WINDOW);

            // Sama treść błędu bazy zawiera dane klienta, dlatego do logu trafia tylko jego rodzaj.
            Log::error('Nie udało się zapisać zapytania.', ['exception' => $exception::class, 'code' => $exception->getCode()]);

            throw new ServiceUnavailableHttpException;
        }

        // Limit liczy tylko nowe zapytania: po awarii i przy ponowieniu próba się nie liczy.
        if (! $inquiry->wasRecentlyCreated) {
            RateLimiter::decrement($limiterKey, self::ATTEMPTS_WINDOW);
        }

        $this->externalRef = $inquiry->external_ref;
        session()->put(self::SENT_INQUIRY, $inquiry->id);

        // Podpis pozwala podziękować także wtedy, gdy przeglądarka nie trzyma sesji. Danych klienta w adresie nie ma.
        $this->redirect(URL::temporarySignedRoute('inquiries.sent', now()->addMinutes(10), ['zgloszenie' => Crypt::encryptString($this->externalRef)], absolute: false));

        return true;
    }

    /** @return Collection<int, Camper> */
    #[Computed]
    public function campers(): Collection
    {
        return Camper::query()->published()->ordered()->get();
    }

    public function render(): View
    {
        $company = CompanySettings::current();
        $season = $this->season();
        $tooSmall = $this->tooSmallCamper();
        $roomier = $tooSmall === null ? null : $this->campers->firstWhere('seats', '>=', (int) $this->fields->people);

        // Obok formularza na karcie stoją ceny. Sezon klienta dostaje tam oznaczenie „Twój termin” (s03-2).
        if ($this->camperName !== null) {
            $this->dispatch('season-chosen', season: $season?->id);
        }

        return view('livewire.inquiry-form', [
            'peopleOptions' => InquiryFields::peopleOptions($this->campers),
            'phone' => $company->phone,
            'responseTime' => $company->response_time,
            'privacyUrl' => LegalLinks::current()->url(LegalDocumentKey::PrivacyPolicy),
            'privacyNotice' => $company->inquiry_privacy_notice,
            'minimumHint' => $this->minimumHint($season),
            'seatsHint' => $tooSmall === null ? null : implode(', ', array_map($this->seats(...), array_filter([$tooSmall, $roomier]))).'.',
            'roomierCamper' => $roomier,
        ]);
    }

    /**
     * Przed pierwszą próbą wysłania widać tylko błędy pól, z których klient już wyszedł (D81).
     *
     * @return array<string, string>
     */
    private function showProblems(): array
    {
        $problems = $this->fields->problems($this->campers);

        if (! $this->attempted) {
            $problems = array_filter($problems, $this->isVisible(...), ARRAY_FILTER_USE_KEY);
        }

        $this->setErrorBag($problems);

        return $problems;
    }

    private function isVisible(string $field): bool
    {
        return match ($field) {
            'contact' => array_diff(['email', 'phone'], $this->left) === [],
            'return_date' => in_array($field, $this->left, true) || ($this->fields->return_date !== '' && in_array('pickup_date', $this->left, true)),
            default => in_array($field, $this->left, true),
        };
    }

    private function refFrom(string $token): string
    {
        try {
            $externalRef = Crypt::decryptString($token);
        } catch (DecryptException) {
            return $this->externalRef;
        }

        // Tym samym kluczem zaszyfrowane są ciasteczka, więc sam odczyt nie dowodzi, że to numer zgłoszenia.
        return Str::isUuid($externalRef) ? $externalRef : $this->externalRef;
    }

    /** Odpowiedź na poprzednią próbę mogła nie dotrzeć do klienta. */
    private function isSaved(InquiryData $data): bool
    {
        return Inquiry::query()->where('external_ref', Inquiry::openRef($data))->exists();
    }

    private function camper(): ?Camper
    {
        return $this->fields->selectedCamper($this->campers);
    }

    /** Wybrany kamper, gdy osób jest więcej niż miejsc (L07). */
    private function tooSmallCamper(): ?Camper
    {
        $camper = $this->camper();

        return $camper !== null && $camper->seats < (int) $this->fields->people ? $camper : null;
    }

    private function seats(Camper $camper): string
    {
        return trans_choice('inquiry.seats', (int) $camper->seats, ['camper' => $camper->model_name]);
    }

    /** Sezon dnia odbioru. Null, gdy data jest pusta, minęła albo nie należy do żadnego sezonu. */
    private function season(): ?Season
    {
        $pickup = $this->fields->pickup_date;

        return $this->isDate($pickup) && $pickup >= InquiryFields::today() ? Season::forDate(CarbonImmutable::parse($pickup)) : null;
    }

    /** Termin krótszy niż minimum sezonu nie blokuje wysłania (L08). */
    private function minimumHint(?Season $season): ?string
    {
        ['pickup_date' => $pickup, 'return_date' => $return] = $this->fields->all();

        if ($season === null || ! $this->isDate($return) || $return <= $pickup) {
            return null;
        }

        $days = (int) CarbonImmutable::parse($pickup)->diffInDays(CarbonImmutable::parse($return));

        return $days >= $season->min_days ? null : __('inquiry.minimum_hint', [
            'season' => $season->name,
            'minimum' => trans_choice('units.days', $season->min_days),
            'days' => trans_choice('units.days', $days),
        ]);
    }

    /** @param  callable(string): bool  $isValid */
    private function prefill(string $field, string $parameter, callable $isValid): void
    {
        $value = request()->query($parameter);

        if (is_string($value) && $isValid($value)) {
            $this->fields->{$field} = $value;
        }
    }

    /**
     * Data z adresu przechodzi te same reguły co w formularzu (#83). Zwrot bez wpisanego odbioru porównujemy z dzisiejszym dniem,
     * bo odbiór nie może być wcześniej.
     */
    private function passesDateRules(string $field, string $date): bool
    {
        $pickup = $field === 'pickup_date' ? $date : ($this->fields->pickup_date !== '' ? $this->fields->pickup_date : InquiryFields::today());

        return ! Validator::make(['pickup_date' => $pickup, 'return_date' => $date], InquiryFields::dateRules($pickup))->errors()->has($field);
    }

    private function isDate(string $value): bool
    {
        return Validator::make(['date' => $value], ['date' => 'required|date_format:Y-m-d'])->passes();
    }
}
