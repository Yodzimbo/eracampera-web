<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Livewire\InquiryForm;
use App\Models\CompanySettings;
use App\Models\Inquiry;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Crypt;

class InquiryController extends Controller
{
    public function create(): View
    {
        return view('pages.inquiry', ['company' => CompanySettings::current()]);
    }

    /**
     * Dane klienta widzi tylko sesja, która wysłała zapytanie, i tylko pod adresem z ważnym podpisem (10 minut),
     * a przeglądarka ich nie zapamiętuje. Podpisany adres bez sesji pokazuje samo podziękowanie (#89).
     */
    public function sent(Request $request): Response|RedirectResponse
    {
        if (! $request->hasValidRelativeSignature()) {
            return redirect()->route('inquiries.create');
        }

        $inquiry = Inquiry::query()->find(session(InquiryForm::SENT_INQUIRY));

        // Zapytanie, które klient widzi jako wysłane, jest zamknięte dla kolejnych wysyłek.
        // Podpis obejmuje „zgloszenie”, więc to zawsze napis: rzutowanie jest tylko dla analizy typów.
        $externalRef = $inquiry->external_ref ?? Crypt::decryptString((string) $request->query('zgloszenie')); // @pest-mutate-ignore: RemoveStringCast
        Inquiry::query()->where('external_ref', $externalRef)->whereNull('confirmed_at')->update(['confirmed_at' => now()]);

        return response()
            ->view('pages.inquiry-sent', ['inquiry' => $inquiry, 'company' => CompanySettings::current()])
            ->header('Cache-Control', 'no-store, private');
    }
}
