<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\Inquiry;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Kopia zapytania dla firmy (srv-5). Zwykły tekst, bo zawiera dowolne treści od klienta.
 */
class InquiryCopy extends Mailable
{
    /** @param ?string $correction numer nowszego zapytania, które zastępuje to */
    public function __construct(public Inquiry $inquiry, public ?string $correction = null) {}

    public function envelope(): Envelope
    {
        $kind = match (true) {
            $this->correction !== null => 'Nieaktualne',
            $this->inquiry->corrected_ref !== null => 'Poprawione',
            default => 'Nowe',
        };

        return new Envelope(
            replyTo: $this->canReply() ? [(string) $this->inquiry->email] : [],
            subject: "{$kind} zapytanie: {$this->inquiry->camperLabel()}, {$this->inquiry->term()}",
        );
    }

    public function content(): Content
    {
        return new Content(text: 'mail.inquiry-copy');
    }

    /** Nietypowego adresu serwer poczty może nie przyjąć w nagłówku. Kopia ma wtedy dojść bez niego; adres jest w treści. */
    private function canReply(): bool
    {
        return preg_match('/^[a-z\d._+-]+@[a-z\d.-]+$/iD', (string) $this->inquiry->email) === 1;
    }
}
