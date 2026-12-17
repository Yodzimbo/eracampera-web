<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\HandbookBlockType;
use App\Enums\PublicationStatus;
use App\Models\Concerns\HasPosition;
use App\View\ContentVariables;
use Database\Factories\HandbookChapterFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

/**
 * Rozdział Księgi Pokładowej.
 *
 * @property int $id
 * @property string $anchor adres rozdziału, np. /ksiega-pokladowa#awaria; nadany raz, nie zmienia się z tytułem
 * @property string $title
 * @property string $short_title nazwa w spisie rozdziałów
 * @property list<array{type: string, title: string, text: string}> $blocks teksty ze zmiennymi z ContentVariables
 * @property list<string> $checklist
 * @property PublicationStatus $status
 * @property int $position
 */
#[Fillable(['anchor', 'title', 'short_title', 'blocks', 'checklist', 'status', 'position'])]
class HandbookChapter extends Model
{
    /** @use HasFactory<HandbookChapterFactory> */
    use HasFactory, HasPosition;

    /** Rozdział z telefonem awaryjnym. Prowadzą do niego linki zapisane w telefonach klientów. */
    public const string EMERGENCY_ANCHOR = 'awaria';

    /** Te adresy mają już inne części strony. */
    private const array TAKEN_ANCHORS = ['tresc', 'menu-mobile', 'ksiega-h1', 'rozdzialy-h2', 'stopka-campers', 'stopka-terms'];

    /** @var array<string, mixed> */
    protected $attributes = ['blocks' => '[]', 'checklist' => '[]'];

    /**
     * @param  Builder<HandbookChapter>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('status', PublicationStatus::Published);
    }

    /**
     * Fragmenty z wartościami zmiennych. Fragment, w którym nie zostało żadne zdanie, znika,
     * chyba że ma numer telefonu awaryjnego.
     *
     * @return list<array{type: HandbookBlockType, title: string, text: HtmlString}>
     */
    public function filledBlocks(ContentVariables $variables): array
    {
        $blocks = array_map(fn (array $block): array => [
            'type' => HandbookBlockType::from($block['type']),
            'title' => preg_match('/[?!.:…]$/u', $block['title']) ? $block['title'] : "{$block['title']}:",
            'text' => $variables->text($block['text']),
        ], $this->blocks);

        $hasPhone = isset($variables->values['telefon_awaryjny']);

        return array_values(array_filter(
            $blocks,
            fn (array $block): bool => $block['text']->isNotEmpty() || ($hasPhone && $block['type'] === HandbookBlockType::EmergencyPhone),
        ));
    }

    /** @return list<HtmlString> */
    public function filledChecklist(ContentVariables $variables): array
    {
        return array_values(array_filter(
            array_map($variables->text(...), $this->checklist),
            fn (HtmlString $item): bool => $item->isNotEmpty(),
        ));
    }

    protected static function booted(): void
    {
        static::creating(function (HandbookChapter $chapter): void {
            $chapter->anchor ??= self::freeAnchor($chapter->short_title);
        });
    }

    private static function freeAnchor(string $title): string
    {
        $base = Str::substr(Str::slug($title), 0, 50) ?: 'rozdzial';
        $anchor = $base;

        for ($number = 2; in_array($anchor, self::TAKEN_ANCHORS, strict: true) || self::query()->where('anchor', $anchor)->exists(); $number++) {
            $anchor = "{$base}-{$number}";
        }

        return $anchor;
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'blocks' => 'array',
            'checklist' => 'array',
            'status' => PublicationStatus::class,
        ];
    }
}
