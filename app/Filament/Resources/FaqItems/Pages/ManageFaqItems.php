<?php

declare(strict_types=1);

namespace App\Filament\Resources\FaqItems\Pages;

use App\Enums\FaqGroup;
use App\Filament\Resources\FaqItems\FaqItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

/**
 * Każda grupa ma swoją zakładkę, bo kolejność ustawia się w obrębie grupy.
 */
class ManageFaqItems extends ManageRecords
{
    protected static string $resource = FaqItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    /** @return array<string, Tab> */
    public function getTabs(): array
    {
        $tabs = [];

        foreach (FaqGroup::cases() as $group) {
            $tabs[$group->value] = Tab::make($group->getLabel())
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('group', $group));
        }

        return $tabs;
    }
}
