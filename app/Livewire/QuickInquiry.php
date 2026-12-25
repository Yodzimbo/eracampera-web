<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Enums\InquirySource;
use App\Enums\LegalDocumentKey;
use App\Livewire\Forms\InquiryFields;
use App\Models\CompanySettings;
use App\View\LegalLinks;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;

/**
 * Zapytanie w dwóch krokach na stronie głównej (s01): termin, a po „Dalej” kontakt w tej samej ramce.
 * Reguły, limit i zapis są te same co w pełnym formularzu.
 */
class QuickInquiry extends InquiryForm
{
    /** Formularz jest na stronie dwa razy, więc identyfikatory pól zaczynają się od jego miejsca. */
    #[Locked]
    public string $place;

    /** Pola w jednym rzędzie na szerokim ekranie. */
    #[Locked]
    public bool $row = false;

    /** Po kliknięciu „Dalej” błędem jest też pusta data (s01-3). */
    #[Locked]
    public bool $datesAttempted = false;

    /** Daty są poprawne, więc widać pola kontaktowe. */
    #[Locked]
    public bool $asksContact = false;

    /** Data została wybrana albo poprawiona. */
    public function check(): void
    {
        if (! $this->datesAttempted) {
            $this->left = array_keys(array_filter($this->fields->only(['pickup_date', 'return_date'])));
        }

        $this->showProblems();
    }

    /** @return bool czy można zapytać o kontakt */
    public function next(): bool
    {
        $this->datesAttempted = true;
        $this->left = ['pickup_date', 'return_date'];

        return $this->asksContact = $this->showProblems() === [];
    }

    public function render(): View
    {
        $company = CompanySettings::current();
        $today = InquiryFields::today();

        return view('livewire.quick-inquiry', [
            'earliest' => ['pickup_date' => $today, 'return_date' => max($today, $this->fields->pickup_date)],
            'flexibleDaysOptions' => InquiryFields::flexibleDaysOptions(),
            'peopleOptions' => InquiryFields::peopleOptions($this->campers),
            'minimumHint' => $this->minimumHint($this->season()),
            'phone' => $company->phone,
            'privacyUrl' => LegalLinks::current()->url(LegalDocumentKey::PrivacyPolicy),
            'privacyNotice' => $company->inquiry_privacy_notice,
        ]);
    }

    protected function source(): InquirySource
    {
        return InquirySource::HomePage;
    }

    /** Ramka pyta tylko o imię, więc jego brak ma własny komunikat. */
    protected function showProblems(): array
    {
        $problems = parent::showProblems();

        if (($problems['name'] ?? null) === __('inquiry.errors')['name.required']) {
            $problems['name'] = (string) __('home.inquiry.name_required');
            $this->setErrorBag($problems);
        }

        return $problems;
    }
}
