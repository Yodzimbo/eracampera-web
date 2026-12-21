<?php

declare(strict_types=1);

namespace App\Integrations\Vanyard;

use App\Enums\InquiryStatus;
use Illuminate\Container\Attributes\Config;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use SensitiveParameter;

/**
 * Wysyła podpisane zgłoszenie (Standard Webhooks) i tłumaczy odpowiedź na stan zapytania.
 */
class HttpVanyardClient implements VanyardClient
{
    private const int MAX_RETRY_AFTER = 86_400;

    public function __construct(
        #[Config('services.vanyard.endpoint')] private readonly ?string $endpoint,
        #[Config('services.vanyard.secret')] #[SensitiveParameter] private readonly ?string $secret,
    ) {}

    public function send(string $body): VanyardResult
    {
        $key = base64_decode(Str::chopStart((string) $this->secret, 'whsec_'), strict: true);

        if (blank($this->endpoint) || $key === false || $key === '') {
            return new VanyardResult(InquiryStatus::Failed, message: 'Brak adresu albo poprawnego klucza Vanyard w konfiguracji serwera.');
        }

        // Także przy VANYARD_TEST: dane klienta i podpis nie idą otwartym tekstem (T-11).
        if (! self::isSecureEndpoint((string) $this->endpoint)) {
            return new VanyardResult(InquiryStatus::Failed, message: 'Adres Vanyard w konfiguracji serwera nie zaczyna się od https://, więc zapytanie nie wyszło.');
        }

        $id = 'msg_'.Str::uuid();
        $timestamp = now()->getTimestamp();

        try {
            $response = Http::withBody($body)
                ->acceptJson()
                ->withHeaders([
                    'Vanyard-Version' => '1',
                    'webhook-id' => $id,
                    'webhook-timestamp' => (string) $timestamp,
                    'webhook-signature' => 'v1,'.base64_encode(hash_hmac('sha256', "{$id}.{$timestamp}.{$body}", $key, binary: true)),
                ])
                ->connectTimeout(5)
                ->timeout(10)
                // Dane klienta nie mogą pójść pod inny adres niż ten z konfiguracji.
                ->withoutRedirecting()
                ->post($this->endpoint);
        } catch (ConnectionException $exception) {
            return new VanyardResult(InquiryStatus::Retrying, message: $this->clean($exception->getMessage()));
        } catch (RequestException $exception) {
            // Połączenie zerwane w trakcie odpowiedzi z błędem: kod już znamy.
            $response = $exception->response;
        }

        return $this->result($response);
    }

    /** Adres bezpieczny to tylko https:// (wielkość liter w schemacie bez znaczenia). Tej samej reguły używa site:check. */
    public static function isSecureEndpoint(string $endpoint): bool
    {
        return stripos($endpoint, 'https://') === 0;
    }

    private function result(Response $response): VanyardResult
    {
        $code = $response->status();

        if ($code === 200 || $code === 201) {
            $id = $response->json('id');

            // Strona zastępcza serwera też potrafi odpowiedzieć 200, a zapytania w Vanyard wtedy nie ma.
            return is_string($id) && $id !== ''
                ? new VanyardResult($code === 201 ? InquiryStatus::Sent : InquiryStatus::Duplicate, $code, id: Str::limit($id, 100, ''))
                : new VanyardResult(InquiryStatus::Failed, $code, 'Odpowiedź bez identyfikatora zgłoszenia.');
        }

        $message = implode(': ', array_filter([$response->json('error.code'), $response->json('error.message')], is_string(...)));

        return new VanyardResult(
            $code === 429 || $code >= 500 ? InquiryStatus::Retrying : InquiryStatus::Failed,
            $code,
            $message === '' ? null : $this->clean($message),
            retryAfter: max(0, min((int) $response->header('retry-after'), self::MAX_RETRY_AFTER)),
        );
    }

    private function clean(string $message): string
    {
        return Str::limit((string) preg_replace('/\p{C}+/u', ' ', mb_scrub($message)), 490);
    }
}
