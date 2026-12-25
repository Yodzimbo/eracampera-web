<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Livewire\Forms\InquiryFields;
use App\Models\Camper;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Validator;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * Szybki formularz na stronie głównej (s01). Sprawdza daty, a klient przechodzi z nimi do /zapytanie. Niczego nie zapisuje.
 */
class QuickInquiry extends Component
{
    /** Formularz jest na stronie dwa razy, więc identyfikatory pól zaczynają się od jego miejsca. */
    #[Locked]
    public string $place;

    /** Pola w jednym rzędzie na szerokim ekranie. */
    #[Locked]
    public bool $row = false;

    public string $pickup_date = '';

    public string $return_date = '';

    /** Po kliknięciu przycisku błędem jest też pusta data (s01-3). */
    #[Locked]
    public bool $attempted = false;

    /** Data została wybrana albo poprawiona. */
    public function check(): void
    {
        $this->showProblems();
    }

    /** @return bool czy można przejść do zapytania */
    public function submit(): bool
    {
        $this->attempted = true;

        return $this->showProblems() === [];
    }

    public function render(): View
    {
        $today = InquiryFields::today();

        return view('livewire.quick-inquiry', [
            'earliest' => ['pickup_date' => $today, 'return_date' => max($today, $this->pickup_date)],
            'flexibleDaysOptions' => InquiryFields::flexibleDaysOptions(),
            'peopleOptions' => InquiryFields::peopleOptions(Camper::query()->published()->get()),
        ]);
    }

    /** @return array<string, list<string>> */
    private function showProblems(): array
    {
        $dates = $this->only(['pickup_date', 'return_date']);
        $problems = Validator::make($dates, InquiryFields::dateRules($this->pickup_date), __('inquiry.errors'))->errors()->toArray();

        if (! $this->attempted) {
            $problems = array_filter($problems, fn (string $field): bool => $dates[$field] !== '', ARRAY_FILTER_USE_KEY);
        }

        $this->setErrorBag($problems);

        return $problems;
    }
}
