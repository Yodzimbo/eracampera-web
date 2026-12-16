<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PublicationStatus;
use App\Models\Concerns\HasPosition;
use Database\Factories\AddonFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Płatny dodatek do najmu, np. pościel albo rowery. Pusta cena znaczy „jeszcze nie ustalona”.
 *
 * @property int $id
 * @property string $name
 * @property ?string $description
 * @property ?int $price_grosze
 * @property ?string $unit np. „za komplet”
 * @property PublicationStatus $status
 * @property int $position
 */
#[Fillable(['name', 'description', 'price_grosze', 'unit', 'status', 'position'])]
class Addon extends Model
{
    /** @use HasFactory<AddonFactory> */
    use HasFactory, HasPosition;

    /**
     * @param  Builder<Addon>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('status', PublicationStatus::Published);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price_grosze' => 'integer',
            'status' => PublicationStatus::class,
        ];
    }
}
