<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanOutcomeResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanOutcomeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPlanOutcomes extends ListRecords
{
    protected static string $resource = PlanOutcomeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
