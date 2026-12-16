<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\BodyType;
use App\Enums\Gearbox;
use App\Enums\LicenceCategory;
use App\Enums\PublicationStatus;
use Database\Factories\CamperFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Model kampera na stronie. Dwa jednakowe auta to jeden rekord z liczbą aut. Puste pole nie pokazuje się klientowi.
 *
 * @phpstan-type Photo array{path: string, alt: string, width: int, height: int}
 *
 * @property int $id
 * @property string $brand
 * @property string $model_name
 * @property-read string $name marka i model
 * @property string $slug
 * @property string $class_key klucz klasy w Vanyard (D84)
 * @property BodyType $body_type
 * @property int $units_count
 * @property PublicationStatus $status
 * @property int $position
 * @property ?Photo $main_photo
 * @property list<Photo> $gallery
 * @property ?Photo $floor_plan
 * @property bool $photos_are_illustrative
 * @property ?int $seats
 * @property ?int $sleeps
 * @property ?int $length_cm
 * @property ?Gearbox $gearbox
 * @property ?LicenceCategory $licence_category
 * @property ?int $production_year
 * @property list<string> $best_for
 * @property ?string $beds_summary
 * @property list<string> $highlights
 * @property ?string $alternative_question
 * @property ?int $alternative_id
 * @property ?string $living_area HTML z edytora, jak pozostałe strefy wnętrza
 * @property ?string $above_living_area
 * @property ?string $above_cab
 * @property ?string $kitchen
 * @property ?string $bathroom
 * @property ?string $rear
 * @property list<string> $equipment_inside
 * @property list<string> $equipment_outside
 * @property ?string $engine
 * @property ?int $gross_weight_kg
 * @property ?string $heating
 * @property ?int $water_tank_l
 * @property ?string $windows
 * @property ?string $power_supply
 * @property ?string $storage_space
 * @property ?string $specs_note
 * @property ?string $seo_title
 * @property ?string $seo_description
 * @property-read ?Camper $alternative
 */
#[Fillable([
    'brand', 'model_name', 'slug', 'class_key', 'body_type', 'units_count', 'status', 'position',
    'main_photo', 'gallery', 'floor_plan', 'photos_are_illustrative',
    'seats', 'sleeps', 'length_cm', 'gearbox', 'licence_category', 'production_year',
    'best_for', 'beds_summary', 'highlights', 'alternative_question', 'alternative_id',
    'living_area', 'above_living_area', 'above_cab', 'kitchen', 'bathroom', 'rear',
    'equipment_inside', 'equipment_outside',
    'engine', 'gross_weight_kg', 'heating', 'water_tank_l', 'windows', 'power_supply', 'storage_space', 'specs_note',
    'seo_title', 'seo_description',
])]
class Camper extends Model
{
    /** @use HasFactory<CamperFactory> */
    use HasFactory;

    public const string PHOTO_DISK = 'public';

    public const string PHOTO_DIRECTORY = 'campers';

    /**
     * Nowy rekord ma puste listy od razu, a nie dopiero po odczycie z bazy.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'gallery' => '[]',
        'best_for' => '[]',
        'highlights' => '[]',
        'equipment_inside' => '[]',
        'equipment_outside' => '[]',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'body_type' => BodyType::class,
            'status' => PublicationStatus::class,
            'gearbox' => Gearbox::class,
            'licence_category' => LicenceCategory::class,
            'main_photo' => 'array',
            'gallery' => 'array',
            'floor_plan' => 'array',
            'best_for' => 'array',
            'highlights' => 'array',
            'equipment_inside' => 'array',
            'equipment_outside' => 'array',
        ];
    }

    protected static function booted(): void
    {
        // Nowy kamper trafia na koniec listy.
        static::creating(function (Camper $camper): void {
            $camper->position ??= (int) self::query()->max('position') + 1;
        });

        // Formularz oddaje pusty opis i rozmiar także wtedy, gdy zdjęcia nie ma.
        static::saving(function (Camper $camper): void {
            foreach (['main_photo', 'floor_plan'] as $photo) {
                if (isset($camper->{$photo}) && blank($camper->{$photo}['path'] ?? null)) {
                    $camper->{$photo} = null;
                }
            }
        });

        static::updated(fn (Camper $camper) => self::deletePhotos(array_diff(
            self::pathsOf($camper->getOriginal('main_photo'), $camper->getOriginal('floor_plan'), $camper->getOriginal('gallery')),
            $camper->photoPaths(),
        )));

        // Pytanie bez kampera, do którego prowadzi, nie ma sensu.
        static::deleting(fn (Camper $camper) => self::query()
            ->where('alternative_id', $camper->id)
            ->update(['alternative_question' => null, 'alternative_id' => null]));

        static::deleted(fn (Camper $camper) => self::deletePhotos($camper->photoPaths()));
    }

    /**
     * @return Attribute<non-falsy-string, never>
     */
    protected function name(): Attribute
    {
        return Attribute::get(fn (): string => "{$this->brand} {$this->model_name}");
    }

    /**
     * Kamper, do którego prowadzi odpowiedź na pytanie z karty, np. „Potrzebujesz 5 miejsc?”.
     *
     * @return BelongsTo<Camper, $this>
     */
    public function alternative(): BelongsTo
    {
        return $this->belongsTo(self::class);
    }

    /**
     * Pliki wszystkich zdjęć kampera na dysku PHOTO_DISK.
     *
     * @return list<string>
     */
    public function photoPaths(): array
    {
        return self::pathsOf($this->main_photo, $this->floor_plan, $this->gallery);
    }

    /**
     * @param  Builder<Camper>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('status', PublicationStatus::Published);
    }

    /**
     * Kolejność ustawiona w panelu.
     *
     * @param  Builder<Camper>  $query
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('position')->orderBy('id');
    }

    /**
     * @param  ?Photo  $mainPhoto
     * @param  ?Photo  $floorPlan
     * @param  ?list<Photo>  $gallery
     * @return list<string>
     */
    private static function pathsOf(?array $mainPhoto, ?array $floorPlan, ?array $gallery): array
    {
        return array_column(array_filter([$mainPhoto, $floorPlan, ...($gallery ?? [])]), 'path');
    }

    /**
     * Pliki znikają dopiero po zatwierdzeniu zmiany w bazie: inaczej po wycofaniu rekord wskazywałby na nic.
     *
     * @param  array<string>  $paths
     */
    private static function deletePhotos(array $paths): void
    {
        DB::afterCommit(fn () => Storage::disk(self::PHOTO_DISK)->delete($paths));
    }
}
