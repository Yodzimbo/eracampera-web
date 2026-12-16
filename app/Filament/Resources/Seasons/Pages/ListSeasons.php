<?php

declare(strict_types=1);

namespace App\Filament\Resources\Seasons\Pages;

use App\Data\YearPeriod;
use App\Filament\Resources\Seasons\SeasonResource;
use App\Models\Season;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSeasons extends ListRecords
{
    protected static string $resource = SeasonResource::class;

    /** Dzień bez sezonu nie ma ceny, dlatego obsługa ma to widzieć od razu. */
    public function getSubheading(): ?string
    {
        $seasons = Season::query()->get();
        $gaps = YearPeriod::gaps($seasons->flatMap(fn (Season $season): array => $season->yearPeriods())->all());

        if ($seasons->isEmpty() || $gaps === []) {
            return null;
        }

        return 'Dni bez sezonu: '.implode(', ', array_map(fn (YearPeriod $gap): string => $gap->label(), $gaps)).'.';
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
