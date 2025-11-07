<?php

namespace App\Filament\Admin\Clusters\Plan\Resources\PlanFiveYearPlanResource\Pages;

use App\Filament\Admin\Clusters\Plan\Resources\PlanFiveYearPlanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPlanFiveYearPlans extends ListRecords
{
    protected static string $resource = PlanFiveYearPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
