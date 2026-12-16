<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasPosition;
use Database\Factories\IncludedItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Pozycja z listy „W cenie najmu” w cenniku.
 *
 * @property int $id
 * @property string $name
 * @property int $position
 */
#[Fillable(['name', 'position'])]
class IncludedItem extends Model
{
    /** @use HasFactory<IncludedItemFactory> */
    use HasFactory, HasPosition;
}
