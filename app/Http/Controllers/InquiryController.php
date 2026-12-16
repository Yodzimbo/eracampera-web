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

class InquiryController extends Controller
{
    public function create(): View
    {
        return view('pages.inquiry', ['company' => CompanySettings::current()]);
    }

    /**
     * Dane klienta widzi tylko sesja, która wysłała zapytanie, i przeglądarka ich nie zapamiętuje.
     * Podpisany adres bez sesji pokazuje samo podziękowanie.
     */
    public function sent(Request $request): Response|RedirectResponse
    {
        $inquiry = Inquiry::query()->find(session(InquiryForm::SENT_INQUIRY));

        if ($inquiry === null && ! $request->hasValidRelativeSignature()) {
            return redirect()->route('inquiries.create');
        }

        session()->put(InquiryForm::CONFIRMED_REF, $inquiry?->external_ref);

        return response()
            ->view('pages.inquiry-sent', ['inquiry' => $inquiry, 'company' => CompanySettings::current()])
            ->header('Cache-Control', 'no-store, private');
    }
}
