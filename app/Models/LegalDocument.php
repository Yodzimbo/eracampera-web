<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\LegalDocumentKey;
use App\Enums\LegalDocumentStatus;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Dokument prawny. Rekordy tworzy migracja, treść wkleja obsługa. Klient widzi tylko zatwierdzony.
 *
 * @property int $id
 * @property LegalDocumentKey $key
 * @property string $title
 * @property ?string $content Markdown; paragraf zaczyna się od „## § 1. Tytuł”
 * @property ?string $file_path PDF na dysku FILE_DISK, tylko we wzorze umowy
 * @property LegalDocumentStatus $status
 * @property ?CarbonImmutable $effective_from
 * @property ?CarbonImmutable $reviewed_at dzień, w którym prawnik zatwierdził treść
 */
#[Fillable(['title', 'content', 'file_path', 'status', 'effective_from', 'reviewed_at'])]
class LegalDocument extends Model
{
    /** Dysk prywatny: projekt umowy nie może mieć publicznego adresu. */
    public const string FILE_DISK = 'local';

    public const string FILE_DIRECTORY = 'legal';

    public static function for(LegalDocumentKey $key): self
    {
        return self::query()->where('key', $key)->sole();
    }

    /**
     * @param  Builder<LegalDocument>  $query
     */
    public function scopeApproved(Builder $query): void
    {
        $query->where('status', LegalDocumentStatus::Approved);
    }

    public function isApproved(): bool
    {
        return $this->status === LegalDocumentStatus::Approved;
    }

    protected static function booted(): void
    {
        // Stary plik znika dopiero po zatwierdzeniu zmiany w bazie: inaczej po wycofaniu rekord wskazywałby na nic.
        static::updated(function (LegalDocument $document): void {
            $previous = $document->getRawOriginal('file_path');

            if ($previous !== null && $document->wasChanged('file_path')) {
                DB::afterCommit(fn () => Storage::disk(self::FILE_DISK)->delete($previous));
            }
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'key' => LegalDocumentKey::class,
            'status' => LegalDocumentStatus::class,
            'effective_from' => 'immutable_date',
            'reviewed_at' => 'immutable_date',
        ];
    }
}
