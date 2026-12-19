<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Dane firmy: jeden rekord, utworzony w migracji. Puste pole znaczy „jeszcze nie podane”
 * i na stronie ma nie zostawiać śladu.
 *
 * @property int $id
 * @property ?string $legal_name
 * @property ?string $legal_form
 * @property ?string $registered_address
 * @property ?string $nip
 * @property ?string $regon
 * @property ?string $pickup_address
 * @property ?string $phone
 * @property ?string $email
 * @property ?string $emergency_phone
 * @property bool $emergency_phone_is_24h
 * @property ?string $contact_hours
 * @property ?string $pickup_hours
 * @property ?string $return_hours
 * @property ?string $response_time
 * @property ?string $directions
 * @property ?string $customer_parking
 * @property ?string $map_url
 * @property ?string $instagram_url
 * @property ?string $facebook_url
 * @property ?string $google_reviews_url
 * @property ?string $inquiry_privacy_notice HTML z edytora; przed pokazaniem na stronie wymaga oczyszczenia
 * @property ?Carbon $updated_at pusta, dopóki nikt nie zapisał rekordu
 */
#[Fillable([
    'legal_name', 'legal_form', 'registered_address', 'nip', 'regon', 'pickup_address',
    'phone', 'email', 'emergency_phone', 'emergency_phone_is_24h',
    'contact_hours', 'pickup_hours', 'return_hours', 'response_time',
    'directions', 'customer_parking', 'map_url',
    'instagram_url', 'facebook_url', 'google_reviews_url', 'inquiry_privacy_notice',
])]
class CompanySettings extends Model
{
    /** Pierwsze części adresów Instagrama, które nie są nazwą profilu, np. strona logowania skopiowana bez zalogowania. */
    private const array INSTAGRAM_PATHS = ['p', 'reel', 'reels', 'stories', 'explore', 'tv', 'accounts', '_u', 'direct'];

    public static function current(): self
    {
        return self::query()->sole();
    }

    /** Czy jest co pokazać w kolumnie „Kontakt” w stopce. */
    public function hasContact(): bool
    {
        return array_filter([
            $this->pickup_address, $this->phone, $this->email, $this->instagram_url, $this->facebook_url,
        ]) !== [];
    }

    /**
     * Nazwa profilu z adresu na Instagramie, np. „eracampera” z https://www.instagram.com/eracampera/?igsh=….
     * Null, gdy adres prowadzi poza Instagram albo nie do profilu (strona główna, post, rolka, logowanie).
     */
    public function instagramProfile(): ?string
    {
        $url = (string) $this->instagram_url;
        $host = Str::lower((string) parse_url($url, PHP_URL_HOST));

        if ($host !== 'instagram.com' && ! str_ends_with($host, '.instagram.com')) {
            return null;
        }

        $name = Str::before(ltrim((string) parse_url($url, PHP_URL_PATH), '/'), '/');

        return preg_match('/^[A-Za-z0-9._]{1,30}$/', $name) === 1 && ! in_array(Str::lower($name), self::INSTAGRAM_PATHS, true) ? $name : null;
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'emergency_phone_is_24h' => 'boolean',
        ];
    }
}
