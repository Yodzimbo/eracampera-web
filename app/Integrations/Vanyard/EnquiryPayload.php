<?php

declare(strict_types=1);

namespace App\Integrations\Vanyard;

use App\Enums\InquirySource;
use App\Models\Inquiry;

/**
 * Treść zgłoszenia dla Vanyard.
 */
class EnquiryPayload
{
    /** Vanyard liczy znaki jak JavaScript (UTF-16) i dłuższą wiadomość obcina od końca. */
    private const int MESSAGE_LIMIT = 5000;

    public static function json(Inquiry $inquiry, bool $isTest): string
    {
        return json_encode([
            'external_ref' => $inquiry->external_ref,
            'test' => $isTest,
            'received_at' => $inquiry->created_at->toIso8601ZuluString(),
            'contact' => array_filter(['name' => $inquiry->name, 'email' => $inquiry->email, 'phone' => $inquiry->phone]),
            'dates' => [
                'start' => $inquiry->pickup_date->toDateString(),
                'end' => $inquiry->return_date->toDateString(),
                'flexible' => $inquiry->flexible_days > 0,
            ],
            'criterion' => $inquiry->camper_class === null ? ['type' => 'any'] : ['type' => 'class', 'class_key' => $inquiry->camper_class],
            'party_size' => $inquiry->people,
            ...array_filter(['message' => self::message($inquiry), 'utm' => $inquiry->utm]),
            'extra' => array_filter([
                'form_id' => $inquiry->source === InquirySource::CamperPage ? 'karta-kampera' : 'zapytanie',
                'landing_page' => $inquiry->landing_page,
            ]),
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    }

    /** Wiadomość klienta, a po niej to, czego kontrakt nie ma w osobnych polach. Liczba dni zawsze na końcu (srv-8). */
    private static function message(Inquiry $inquiry): string
    {
        $notes = implode("\n", array_filter([
            $inquiry->corrected_ref === null ? null : __('inquiry.vanyard.correction', ['ref' => $inquiry->corrected_ref]),
            $inquiry->flexible_days === 0 ? null : __('inquiry.vanyard.flexible', ['days' => trans_choice('units.calendar_days', $inquiry->flexible_days)]),
        ]));

        $message = mb_convert_encoding((string) $inquiry->message, 'UTF-16LE', 'UTF-8');
        // Miejsce na dopiski i pusty wiersz przed nimi. W UTF-16LE znak ma dwa bajty.
        $space = self::MESSAGE_LIMIT - ($notes === '' ? 0 : mb_strlen($notes) + 2);

        if (strlen($message) > $space * 2) {
            $message = mb_strcut($message, 0, ($space - 1) * 2, 'UTF-16LE').mb_convert_encoding('…', 'UTF-16LE', 'UTF-8');
        }

        return implode("\n\n", array_filter([mb_convert_encoding($message, 'UTF-8', 'UTF-16LE'), $notes]));
    }
}
