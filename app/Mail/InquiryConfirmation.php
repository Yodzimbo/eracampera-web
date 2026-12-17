<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\CompanySettings;
use App\Models\Inquiry;
use App\View\Components\NextSteps;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Potwierdzenie dla klienta (s05-4). Bez imienia i wiadomości: adres w formularzu może być cudzy,
 * a dowolnym tekstem dałoby się rozsyłać reklamy z adresu firmy.
 */
class InquiryConfirmation extends Mailable
{
    public function __construct(public Inquiry $inquiry, public CompanySettings $company) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: array_filter([$this->company->email]),
            subject: (string) __('inquiry.mail.subject', ['term' => $this->inquiry->term()]),
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.inquiry-confirmation', text: 'mail.inquiry-confirmation-text', with: [
            'intro' => __($this->inquiry->corrected_ref === null ? 'inquiry.mail.intro' : 'inquiry.mail.intro_corrected'),
            'summary' => [
                (string) __('inquiry.sent.camper') => $this->inquiry->camperLabel(),
                (string) __('inquiry.sent.term') => $this->inquiry->term(),
                (string) __('inquiry.sent.people') => (string) $this->inquiry->people,
                (string) __('inquiry.sent.contact') => implode(', ', array_filter([$this->inquiry->email, $this->inquiry->phone])),
            ],
            'steps' => NextSteps::steps(),
        ]);
    }
}
