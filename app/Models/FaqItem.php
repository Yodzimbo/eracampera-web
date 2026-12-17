<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\FaqGroup;
use App\Enums\FaqLink;
use App\Enums\PublicationStatus;
use App\Models\Concerns\HasPosition;
use Database\Factories\FaqItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Pytanie z odpowiedzią. Kolejność liczy się w obrębie grupy.
 *
 * @property int $id
 * @property FaqGroup $group
 * @property string $question
 * @property string $answer HTML z edytora, ze zmiennymi z ContentVariables
 * @property ?FaqLink $link
 * @property PublicationStatus $status
 * @property int $position
 */
#[Fillable(['group', 'question', 'answer', 'link', 'status', 'position'])]
class FaqItem extends Model
{
    /** @use HasFactory<FaqItemFactory> */
    use HasFactory, HasPosition;

    /**
     * @param  Builder<FaqItem>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('status', PublicationStatus::Published);
    }

    protected static function booted(): void
    {
        // Pozycja ze starej grupy nic nie znaczy w nowej, więc pytanie idzie tam na koniec.
        static::updating(function (FaqItem $item): void {
            if ($item->isDirty('group')) {
                $item->position = (int) self::query()->max('position') + 1;
            }
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'group' => FaqGroup::class,
            'link' => FaqLink::class,
            'status' => PublicationStatus::class,
        ];
    }
}
